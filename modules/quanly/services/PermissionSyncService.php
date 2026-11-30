<?php

namespace app\modules\quanly\services;

use app\modules\auth\models\AuthUser;
use app\modules\services\AuthService;
use hcmgis\user\models\AuthAction;
use hcmgis\user\models\AuthAssignment;
use hcmgis\user\models\AuthGroup;
use hcmgis\user\models\AuthGroupRole;
use hcmgis\user\models\AuthRole;
use hcmgis\user\models\AuthRoleAction;
use Yii;

/**
 * Dịch vụ đồng bộ tự động auth_action từ mã nguồn controller, biên dịch quyền từ Ma trận Chức năng xuống auth_role / auth_role_action,
 * và khởi tạo 7+1 nhóm quyền chuẩn khớp với auth_loaitaikhoan.
 */
class PermissionSyncService
{
    const FINGERPRINT_CACHE_KEY = 'rbac_controller_fingerprint_v1';

    /**
     * Tự động quét controller trong các module nghiệp vụ để nạp action mới vào auth_action.
     */
    public static function ensureActionsSynced($force = false)
    {
        $scanModules = ['quanly', 'phuongxa', 'chudautu', 'quanlynha', 'danhmuc', 'auth', 'nguoidan'];
        $fingerprint = self::computeFingerprint($scanModules);
        $cache = Yii::$app->has('cache', true) ? Yii::$app->cache : null;

        if (!$force && $cache && $cache->get(self::FINGERPRINT_CACHE_KEY) === $fingerprint) {
            return ['total' => 0, 'added' => 0, 'reactivated' => 0, 'synced' => false];
        }

        $discovered = [];
        foreach ($scanModules as $modId) {
            foreach (self::scanModuleActions($modId) as $actionName) {
                $discovered[$actionName] = true;
            }
        }
        foreach (PermissionCatalog::getAllCatalogedActions() as $catAct) {
            $discovered[$catAct] = true;
        }

        $existing = AuthAction::find()->select(['id', 'name', 'status'])->asArray()->all();
        $byName = [];
        foreach ($existing as $row) {
            $byName[$row['name']] = $row;
        }

        $now = date('Y-m-d H:i:s');
        $added = 0;
        $reactivated = 0;
        $toInsert = [];
        $toReactivateIds = [];

        foreach (array_keys($discovered) as $name) {
            if (!isset($byName[$name])) {
                $toInsert[] = [$name, 1, $now];
            } elseif ((int) $byName[$name]['status'] !== 1) {
                $toReactivateIds[] = (int) $byName[$name]['id'];
            }
        }

        $db = Yii::$app->db;
        $tx = $db->beginTransaction();
        try {
            if (!empty($toInsert)) {
                $db->createCommand()->batchInsert('auth_action', ['name', 'status', 'created_at'], $toInsert)->execute();
                $added = count($toInsert);
            }
            if (!empty($toReactivateIds)) {
                $reactivated = AuthAction::updateAll(['status' => 1, 'updated_at' => $now], ['id' => $toReactivateIds]);
            }
            $tx->commit();
        } catch (\Throwable $e) {
            $tx->rollBack();
            throw $e;
        }

        if ($cache) {
            $cache->set(self::FINGERPRINT_CACHE_KEY, $fingerprint, 3600);
        }

        return [
            'total' => count($discovered),
            'added' => $added,
            'reactivated' => $reactivated,
            'synced' => true,
        ];
    }

    /**
     * Quét tất cả public action*() của controller trong 1 module.
     */
    public static function scanModuleActions($moduleId)
    {
        $module = Yii::$app->getModule($moduleId);
        if (!$module) {
            return [];
        }
        $ns = trim($module->controllerNamespace, '\\') . '\\';
        $dir = Yii::getAlias('@' . str_replace('\\', '/', $ns), false);
        if (!$dir || !is_dir($dir)) {
            return [];
        }

        $result = [];
        foreach (scandir($dir) as $file) {
            if ($file === '.' || $file === '..' || substr($file, -14) !== 'Controller.php') {
                continue;
            }
            $base = substr($file, 0, -14);
            if (in_array($base, ['Base', 'BaseDanhmuc'], true)) {
                continue;
            }
            $className = $ns . $base . 'Controller';
            if (!class_exists($className) || !is_subclass_of($className, 'yii\base\Controller')) {
                continue;
            }
            $cid = ltrim(strtolower(preg_replace('/(?<![A-Z])[A-Z]/', '-$0', $base)), '-');
            try {
                $ref = new \ReflectionClass($className);
                foreach ($ref->getMethods(\ReflectionMethod::IS_PUBLIC) as $method) {
                    $mName = $method->getName();
                    if ($mName !== 'actions' && strpos($mName, 'action') === 0) {
                        $act = ltrim(strtolower(preg_replace('/(?<![A-Z])[A-Z]/', '-$0', substr($mName, 6))), '-');
                        if ($act !== '') {
                            $result[] = $moduleId . '.' . $cid . '.' . $act;
                        }
                    }
                }
            } catch (\Throwable $e) {
                Yii::warning('Không thể reflection controller ' . $className . ': ' . $e->getMessage(), __METHOD__);
            }
        }
        return array_values(array_unique($result));
    }

    private static function computeFingerprint(array $modules)
    {
        $parts = [];
        foreach ($modules as $modId) {
            $module = Yii::$app->getModule($modId);
            if (!$module) {
                continue;
            }
            $dir = Yii::getAlias('@' . str_replace('\\', '/', trim($module->controllerNamespace, '\\')), false);
            if (!$dir || !is_dir($dir)) {
                continue;
            }
            $files = glob($dir . '/*Controller.php') ?: [];
            $maxMtime = 0;
            foreach ($files as $f) {
                $mt = @filemtime($f) ?: 0;
                if ($mt > $maxMtime) {
                    $maxMtime = $mt;
                }
            }
            $parts[] = $modId . ':' . count($files) . ':' . $maxMtime;
        }
        return md5(implode('|', $parts));
    }

    /**
     * Lấy toàn bộ action_name đang hiệu lực của một nhóm quyền (auth_group).
     */
    public static function getGroupActionNames($groupId)
    {
        $groupId = (int) $groupId;
        if ($groupId <= 0) {
            return [];
        }
        return Yii::$app->db->createCommand("
            SELECT DISTINCT a.name
            FROM auth_group_role gr
            INNER JOIN auth_role r ON r.id = gr.role_id AND r.status = 1
            INNER JOIN auth_role_action ra ON ra.role_id = r.id
            INNER JOIN auth_action a ON a.id = ra.action_id AND a.status = 1
            WHERE gr.group_id = :gid
            ORDER BY a.name
        ", [':gid' => $groupId])->queryColumn();
    }

    /**
     * Lưu quyền của 1 nhóm từ Ma trận Chức năng + danh sách action bổ sung.
     * Đảm bảo tách AuthRole riêng cho từng nhóm, tuyệt đối không ghi đè role dùng chung.
     */
    public static function saveGroupPermissions($groupId, array $matrix, array $extraActions = [])
    {
        $groupId = (int) $groupId;
        $group = AuthGroup::findOne($groupId);
        if (!$group) {
            throw new \InvalidArgumentException('Không tìm thấy nhóm quyền #' . $groupId);
        }

        self::ensureActionsSynced();

        $targetNames = PermissionCatalog::expandMatrixToActions($matrix);
        foreach ($extraActions as $ea) {
            $ea = trim((string) $ea);
            if ($ea !== '') {
                $targetNames[] = $ea;
            }
        }
        $targetNames = array_values(array_unique($targetNames));

        $db = Yii::$app->db;
        $tx = $db->beginTransaction();
        try {
            $existingIds = AuthAction::find()
                ->select(['id', 'name'])
                ->where(['name' => $targetNames])
                ->indexBy('name')
                ->asArray()
                ->all();

            $now = date('Y-m-d H:i:s');
            foreach ($targetNames as $name) {
                if (!isset($existingIds[$name])) {
                    $act = new AuthAction(['name' => $name, 'status' => 1, 'created_at' => $now]);
                    $act->save(false);
                    $existingIds[$name] = ['id' => $act->id, 'name' => $name];
                }
            }

            $actionIds = [];
            foreach ($targetNames as $name) {
                $actionIds[] = (int) $existingIds[$name]['id'];
            }
            $actionIds = array_values(array_unique(array_filter($actionIds)));

            $linkedRoles = AuthGroupRole::find()
                ->alias('gr')
                ->innerJoin('auth_role r', 'r.id = gr.role_id AND r.status = 1')
                ->where(['gr.group_id' => $groupId])
                ->all();

            $targetRole = null;
            if (count($linkedRoles) === 1) {
                $candidateRoleId = (int) $linkedRoles[0]->role_id;
                $sharedWithOther = AuthGroupRole::find()
                    ->alias('gr')
                    ->innerJoin('auth_group g', 'g.id = gr.group_id AND g.status = 1')
                    ->where(['gr.role_id' => $candidateRoleId])
                    ->andWhere(['<>', 'gr.group_id', $groupId])
                    ->exists();
                if (!$sharedWithOther) {
                    $targetRole = AuthRole::findOne($candidateRoleId);
                }
            }

            if (!$targetRole) {
                $targetRole = new AuthRole();
                $targetRole->name = 'Quyền nhóm: ' . $group->name;
                $targetRole->description = 'Quản lý tự động theo ma trận chức năng của nhóm #' . $groupId;
                $targetRole->status = 1;
                $targetRole->created_at = $now;
                $targetRole->updated_at = $now;
                $targetRole->save(false);

                AuthGroupRole::deleteAll(['group_id' => $groupId]);
                $gr = new AuthGroupRole(['group_id' => $groupId, 'role_id' => $targetRole->id]);
                $gr->save(false);
            } else {
                $targetRole->name = 'Quyền nhóm: ' . $group->name;
                $targetRole->description = $targetRole->description ?: ('Quản lý tự động theo ma trận chức năng của nhóm #' . $groupId);
                $targetRole->updated_at = $now;
                $targetRole->save(false);
            }

            AuthRoleAction::deleteAll(['role_id' => $targetRole->id]);
            if (!empty($actionIds)) {
                $rows = [];
                foreach ($actionIds as $aid) {
                    $rows[] = [$targetRole->id, $aid];
                }
                $db->createCommand()->batchInsert('auth_role_action', ['role_id', 'action_id'], $rows)->execute();
            }

            $tx->commit();
        } catch (\Throwable $e) {
            $tx->rollBack();
            throw $e;
        }

        AuthService::invalidatePermissionCache();
        return count($actionIds);
    }

    /**
     * Khởi tạo idempotent 8 nhóm quyền chuẩn (Quản trị hệ thống + 7 loại tài khoản)
     * và tự động gán toàn bộ người dùng hiện tại chưa có auth_assignment vào đúng nhóm.
     */
    public static function seedDefaultGroupsAndMigrateUsers()
    {
        $syncStat = self::ensureActionsSynced(true);
        $presets = PermissionCatalog::getPresets();

        $groupPlan = [
            'ADMIN' => [
                'name' => SysConfigService::ADMIN_GROUP_DEFAULT_NAME,
                'description' => 'Nhóm quản trị viên toàn hệ thống, quản lý phân quyền, cấu hình và danh mục.',
                'preset' => 'ADMIN_FULL',
                'is_admin_group' => true,
            ],
            'SOXAYDUNG' => [
                'name' => 'Sở Xây dựng',
                'description' => $presets['SOXAYDUNG']['description'],
                'preset' => 'SOXAYDUNG',
            ],
            'CHUDAUTU' => [
                'name' => 'Chủ đầu tư',
                'description' => $presets['CHUDAUTU']['description'],
                'preset' => 'CHUDAUTU',
            ],
            'PHUONGXA' => [
                'name' => 'Phường, Xã',
                'description' => $presets['PHUONGXA']['description'],
                'preset' => 'PHUONGXA',
            ],
            'DONVIQUANLY' => [
                'name' => 'Đơn vị quản lý vận hành',
                'description' => $presets['DONVIQUANLY']['description'],
                'preset' => 'DONVIQUANLY',
            ],
            'QUANLY_CANHO' => [
                'name' => 'Quản lý căn hộ',
                'description' => $presets['QUANLY_CANHO']['description'],
                'preset' => 'QUANLY_CANHO',
            ],
            'PHUONGXA_NENDAT' => [
                'name' => 'Phường xã và Quản lý nền đất',
                'description' => $presets['PHUONGXA_NENDAT']['description'],
                'preset' => 'PHUONGXA_NENDAT',
            ],
            'QUANLY_NENDAT' => [
                'name' => 'Quản lý nền đất',
                'description' => $presets['QUANLY_NENDAT']['description'],
                'preset' => 'QUANLY_NENDAT',
            ],
            'KHACH' => [
                'name' => 'Khách / Tra cứu',
                'description' => $presets['KHACH']['description'],
                'preset' => 'KHACH',
            ],
        ];

        $now = date('Y-m-d H:i:s');
        $groupIdByKey = [];
        $groupsCreated = 0;

        foreach ($groupPlan as $key => $cfg) {
            $group = AuthGroup::find()->where(['name' => $cfg['name'], 'status' => 1])->one();
            $createdNow = false;
            if (!$group) {
                $group = new AuthGroup();
                $group->name = $cfg['name'];
                $group->description = $cfg['description'] ?: $cfg['name'];
                $group->status = 1;
                $group->created_at = $now;
                $group->updated_at = $now;
                if (!$group->save(false)) {
                    throw new \RuntimeException('Không thể tạo nhóm quyền: ' . $cfg['name']);
                }
                $createdNow = true;
                $groupsCreated++;
            }

            $existingActs = self::getGroupActionNames($group->id);
            if ($createdNow || empty($existingActs)) {
                $presetMatrix = $presets[$cfg['preset']]['matrix'] ?? [];
                self::saveGroupPermissions($group->id, $presetMatrix);
            }

            $groupIdByKey[$key] = (int) $group->id;
            if (!empty($cfg['is_admin_group'])) {
                SysConfigService::setSystemValue('rbac.admin_group_id', (string) $group->id);
            }
        }

        // Gán người dùng hiện tại chưa có auth_assignment vào đúng nhóm
        $users = AuthUser::find()
            ->with('loaitaikhoan')
            ->where(['status' => 1])
            ->all();

        $usersMigrated = 0;
        foreach ($users as $user) {
            $hasAny = AuthAssignment::find()->where(['user_id' => $user->id])->exists();
            if ($hasAny) {
                continue;
            }
            $targetGroupId = null;
            if (!empty($user->is_admin) || strtolower((string) $user->username) === 'admin') {
                $targetGroupId = $groupIdByKey['ADMIN'] ?? null;
            } elseif ($user->loaitaikhoan && isset($groupIdByKey[$user->loaitaikhoan->code])) {
                $targetGroupId = $groupIdByKey[$user->loaitaikhoan->code];
            } else {
                $targetGroupId = $groupIdByKey['KHACH'] ?? null;
            }

            if ($targetGroupId) {
                $assign = new AuthAssignment([
                    'user_id' => $user->id,
                    'group_id' => $targetGroupId,
                    'created_at' => $now,
                ]);
                if ($assign->save(false)) {
                    $usersMigrated++;
                }
            }
        }

        AuthService::invalidatePermissionCache();

        return [
            'actions' => $syncStat,
            'groups_created' => $groupsCreated,
            'groups_map' => $groupIdByKey,
            'users_migrated' => $usersMigrated,
        ];
    }
}
