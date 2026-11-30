<?php
/**
 * Script migration dữ liệu cho 5 yêu cầu khách hàng + Quy chế:
 * 1. Thêm cột mới cho can_ho & nen_dat + tạo bảng qd_botri_dieuchinh.
 * 2. Backfill da_tiepnhan = TRUE khi đã có ngay_tiepnhan hoặc tiendo_id = 2.
 * 3. Chuyển dữ liệu Quyết định bố trí điều chỉnh hiện có sang bảng qd_botri_dieuchinh.
 * 4. Đồng bộ action mới & cập nhật quyền cho các Nhóm quyền mẫu theo Mục 1.
 *
 * Chạy: php scripts/migrate_customer_reqs_v2.php
 */

define('YII_DEBUG', true);
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../vendor/yiisoft/yii2/Yii.php';

$web = require __DIR__ . '/../config/web.php';
$console = [
    'id' => 'customer-reqs-v2-migrate',
    'basePath' => dirname(__DIR__),
    'components' => [
        'db' => $web['components']['db'],
        'cache' => $web['components']['cache'],
    ],
    'modules' => $web['modules'],
];

new yii\console\Application($console);

use app\modules\quanly\models\QdBotriDieuchinh;
use app\modules\quanly\services\PermissionCatalog;
use app\modules\quanly\services\PermissionSyncService;
use app\modules\services\AuthService;
use hcmgis\user\models\AuthGroup;
use hcmgis\user\models\AuthRole;

$db = Yii::$app->db;
echo "=== BAT DAU MIGRATION YEU CAU KHACH HANG V2 ===\n";

$sqlFile = __DIR__ . '/../migrations/customer_reqs_v2.sql';
if (!is_file($sqlFile)) {
    fwrite(STDERR, "Khong tim thay file SQL: $sqlFile\n");
    exit(1);
}

$sql = file_get_contents($sqlFile);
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

    // 1. Backfill da_tiepnhan
    $chBackfill = $db->createCommand("
        UPDATE can_ho
        SET da_tiepnhan = TRUE
        WHERE da_tiepnhan = FALSE
          AND (ngay_tiepnhan IS NOT NULL OR tiendo_id = 2)
    ")->execute();

    $ndBackfill = $db->createCommand("
        UPDATE nen_dat
        SET da_tiepnhan = TRUE
        WHERE da_tiepnhan = FALSE
          AND (ngay_tiepnhan IS NOT NULL OR tiendo_id = 2)
    ")->execute();

    // 2. Backfill qd_botri_dieuchinh tu can_ho va nen_dat (idempotent)
    $migratedCanHo = 0;
    $canHoRows = $db->createCommand("
        SELECT id, soqd_botri_dieuchinh, ngayqd_botri_dieuchinh, noiqd_botri_dieuchinh, created_by, created_at
        FROM can_ho
        WHERE COALESCE(TRIM(soqd_botri_dieuchinh), '') <> ''
    ")->queryAll();

    foreach ($canHoRows as $r) {
        $exists = (int) $db->createCommand(
            'SELECT COUNT(*) FROM qd_botri_dieuchinh WHERE object_type = :t AND object_id = :id AND status = 1',
            [':t' => QdBotriDieuchinh::TYPE_CAN_HO, ':id' => (int) $r['id']]
        )->queryScalar();
        if ($exists > 0) {
            continue;
        }
        $db->createCommand()->insert('qd_botri_dieuchinh', [
            'object_type' => QdBotriDieuchinh::TYPE_CAN_HO,
            'object_id' => (int) $r['id'],
            'so_qd' => trim($r['soqd_botri_dieuchinh']),
            'ngay_qd' => QdBotriDieuchinh::normalizeDate($r['ngayqd_botri_dieuchinh']),
            'noi_ban_hanh' => !empty($r['noiqd_botri_dieuchinh']) ? trim($r['noiqd_botri_dieuchinh']) : null,
            'status' => 1,
            'created_by' => $r['created_by'] ? (int) $r['created_by'] : null,
            'created_at' => $r['created_at'] ?: date('Y-m-d H:i:s'),
        ])->execute();
        $migratedCanHo++;
    }

    $migratedNenDat = 0;
    $nenDatRows = $db->createCommand("
        SELECT id, soqd_botri_dieuchinh, ngayqd_botri_dieuchinh, noiqd_botri_dieuchinh, created_by, created_at
        FROM nen_dat
        WHERE COALESCE(TRIM(soqd_botri_dieuchinh), '') <> ''
    ")->queryAll();

    foreach ($nenDatRows as $r) {
        $exists = (int) $db->createCommand(
            'SELECT COUNT(*) FROM qd_botri_dieuchinh WHERE object_type = :t AND object_id = :id AND status = 1',
            [':t' => QdBotriDieuchinh::TYPE_NEN_DAT, ':id' => (int) $r['id']]
        )->queryScalar();
        if ($exists > 0) {
            continue;
        }
        $db->createCommand()->insert('qd_botri_dieuchinh', [
            'object_type' => QdBotriDieuchinh::TYPE_NEN_DAT,
            'object_id' => (int) $r['id'],
            'so_qd' => trim($r['soqd_botri_dieuchinh']),
            'ngay_qd' => QdBotriDieuchinh::normalizeDate($r['ngayqd_botri_dieuchinh']),
            'noi_ban_hanh' => !empty($r['noiqd_botri_dieuchinh']) ? trim($r['noiqd_botri_dieuchinh']) : null,
            'status' => 1,
            'created_by' => $r['created_by'] ? (int) $r['created_by'] : null,
            'created_at' => $r['created_at'] ?: date('Y-m-d H:i:s'),
        ])->execute();
        $migratedNenDat++;
    }

    $tx->commit();
    echo "[OK] Backfill da_tiepnhan: can_ho={$chBackfill}, nen_dat={$ndBackfill}\n";
    echo "[OK] Migrate qd_botri_dieuchinh moi: can_ho={$migratedCanHo}, nen_dat={$migratedNenDat}\n";
} catch (\Throwable $e) {
    $tx->rollBack();
    throw $e;
}

// 3. Dong bo auth_action va cap nhat cac nhom quyen mau theo Muc 1
PermissionCatalog::clearCache();
$syncStats = PermissionSyncService::ensureActionsSynced(true);
echo "[OK] Synced auth_action: total={$syncStats['total']}, added={$syncStats['added']}, reactivated={$syncStats['reactivated']}\n";

$presets = PermissionCatalog::getPresets();
$groupsUpdated = 0;
foreach ($presets as $preset) {
    $g = AuthGroup::findOne(['name' => $preset['name'], 'status' => 1]);
    if (!$g && $preset['loai_code'] === null) {
        $g = AuthGroup::find()->where(['status' => 1])->andWhere(['ilike', 'name', '%Quản trị%'])->orderBy(['id' => SORT_ASC])->one();
    }
    if (!$g) {
        continue;
    }
    PermissionSyncService::saveGroupPermissions($g->id, $preset['matrix']);
    $groupsUpdated++;
    echo "  -> Cap nhat nhom #{$g->id} ({$g->name})\n";
}

AuthService::invalidatePermissionCache();
echo "[OK] Da cap nhat {$groupsUpdated} nhom quyen theo chuan Muc 1 & xoa cache.\n";
echo "=== HOAN TAT ===\n";
