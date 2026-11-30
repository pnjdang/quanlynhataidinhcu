<?php
/**
 * Script khởi tạo bảng RBAC/Hệ thống (sys_config, sys_user_notif_pref, sys_notification),
 * đồng bộ toàn bộ action từ các controller, tạo 8 nhóm quyền chuẩn và tự động gán tài khoản hiện tại.
 *
 * Chạy từ thư mục gốc dự án:
 *   php scripts/rbac_migrate_and_seed.php
 */

define('YII_DEBUG', true);
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../vendor/yiisoft/yii2/Yii.php';

$web = require __DIR__ . '/../config/web.php';
$console = [
    'id' => 'rbac-migrate-cli',
    'basePath' => dirname(__DIR__),
    'components' => [
        'db' => $web['components']['db'],
        'cache' => $web['components']['cache'],
    ],
    'modules' => $web['modules'],
];

new yii\console\Application($console);

use app\modules\quanly\services\PermissionSyncService;
use app\modules\quanly\services\SysConfigService;
use hcmgis\user\models\AuthAction;
use hcmgis\user\models\AuthGroup;

echo "=== BAT DAU MIGRATION & SEED RBAC ===\n";

$sqlFile = __DIR__ . '/../migrations/rbac_admin_suite.sql';
if (!is_file($sqlFile)) {
    fwrite(STDERR, "Khong tim thay file SQL: $sqlFile\n");
    exit(1);
}

$sql = file_get_contents($sqlFile);
$db = Yii::$app->db;

// 1. Chay SQL migration trong transaction (tach tung cau lenh cho PostgreSQL PDO)
$lines = preg_split('/\r?\n/', $sql);
$cleanSql = '';
foreach ($lines as $line) {
    if (preg_match('/^\s*--/', $line)) {
        continue;
    }
    $cleanSql .= $line . "\n";
}
$statements = array_filter(array_map('trim', explode(';', $cleanSql)), function ($s) {
    $u = strtoupper($s);
    return $s !== '' && $u !== 'BEGIN' && $u !== 'COMMIT';
});

$tx = $db->beginTransaction();
try {
    foreach ($statements as $stmt) {
        $db->createCommand($stmt)->execute();
    }
    $tx->commit();
} catch (\Throwable $e) {
    $tx->rollBack();
    throw $e;
}
echo "[OK] Da tao / kiem tra 3 bang: sys_config, sys_user_notif_pref, sys_notification.\n";

// 2. Dong bo action & seed 8 nhom chuan + chuyen doi user
$result = PermissionSyncService::seedDefaultGroupsAndMigrateUsers();
SysConfigService::flushCache();

echo "[OK] Actions synced: total={$result['actions']['total']}, added={$result['actions']['added']}, reactivated={$result['actions']['reactivated']}\n";
echo "[OK] Groups created: {$result['groups_created']}\n";
echo "[OK] Users migrated into auth_assignment: {$result['users_migrated']}\n";
echo "[OK] Admin Group ID: " . var_export(SysConfigService::getAdminGroupId(), true) . "\n";

echo "\n--- Danh sach nhom quyen ---\n";
foreach (AuthGroup::find()->where(['status' => 1])->orderBy(['id' => SORT_ASC])->all() as $g) {
    $cntAct = count(PermissionSyncService::getGroupActionNames($g->id));
    $cntUsr = (int) $db->createCommand('SELECT COUNT(*) FROM auth_assignment WHERE group_id = :gid', [':gid' => $g->id])->queryScalar();
    echo "  #{$g->id} {$g->name}: {$cntAct} actions, {$cntUsr} users\n";
}

echo "\nTong auth_action active: " . AuthAction::find()->where(['status' => 1])->count() . "\n";
echo "=== HOAN TAT ===\n";
