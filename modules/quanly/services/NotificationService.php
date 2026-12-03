<?php

namespace app\modules\quanly\services;

use app\modules\auth\models\AuthUser;
use app\modules\quanly\models\SysNotification;
use app\modules\quanly\models\SysUserNotifPref;
use app\modules\services\AuthService;
use Yii;
use yii\helpers\Url;

/**
 * Dịch vụ quản lý và phát thông báo trên chuông #page-header,
 * kết nối trực tiếp với phân quyền theo Chức năng và tùy chọn sys_user_notif_pref của từng tài khoản.
 */
class NotificationService
{
    /**
     * Tìm danh sách ID tài khoản đang hoạt động đủ điều kiện nhận loại thông báo $notifType
     * (đã xét quyền truy cập + tùy chọn bật/tắt trong sys_user_notif_pref).
     */
    public static function getEligibleUserIds($notifType, $excludeUserId = null)
    {
        $meta = null;
        foreach (PermissionCatalog::getNotificationTypes() as $nt) {
            if ($nt['type'] === $notifType) {
                $meta = $nt;
                break;
            }
        }
        if (!$meta) {
            return [];
        }

        $users = AuthUser::find()
            ->select(['id'])
            ->where(['status' => 1])
            ->andWhere(['or', ['active' => 1], ['active' => null]])
            ->asArray()
            ->all();

        $exclude = $excludeUserId ? (int) $excludeUserId : 0;
        $eligible = [];
        foreach ($users as $u) {
            $uid = (int) $u['id'];
            if ($uid <= 0 || ($exclude > 0 && $uid === $exclude)) {
                continue;
            }
            if (!self::userHasNotifPermission($uid, $meta)) {
                continue;
            }
            if (!SysUserNotifPref::isEnabled($uid, $notifType, true)) {
                continue;
            }
            $eligible[] = $uid;
        }
        return $eligible;
    }

    /**
     * Kiểm tra một tài khoản có đủ quyền nghiệp vụ cho loại thông báo $meta hay không.
     */
    public static function userHasNotifPermission($userId, array $meta)
    {
        $userId = (int) $userId;
        if ($userId <= 0) {
            return false;
        }
        if (SysConfigService::isAdmin($userId)) {
            return true;
        }
        $fk = $meta['feature_key'] ?? '';
        $cap = $meta['cap'] ?? 'view';
        if ($fk === '') {
            return true;
        }
        $actionMap = AuthService::getUserActionMap($userId);
        $matrix = PermissionCatalog::extractMatrixFromActions(array_keys($actionMap));
        return !empty($matrix[$fk][$cap]) || ($cap === 'view' && !empty($matrix[$fk]['view']));
    }

    /**
     * Gửi thông báo tới danh sách userIds cụ thể (lọc qua sys_user_notif_pref + chống trùng dedupe_key).
     */
    public static function notifyUsers(array $userIds, $notifType, $title, $message, $linkUrl = null, array $opts = [])
    {
        if (empty($userIds) || Yii::$app->db->getTableSchema(SysNotification::tableName()) === null) {
            return 0;
        }

        $skipPref = !empty($opts['skip_pref']);
        $dedupeKey = isset($opts['dedupe_key']) && $opts['dedupe_key'] !== '' ? (string) $opts['dedupe_key'] : null;
        $module = $opts['module'] ?? null;
        $icon = $opts['icon'] ?? self::defaultIcon($notifType);
        $refTable = $opts['ref_table'] ?? null;
        $refId = isset($opts['ref_id']) ? (int) $opts['ref_id'] : null;
        $now = date('Y-m-d H:i:s');

        $uniqueIds = array_values(array_unique(array_filter(array_map('intval', $userIds), function ($id) {
            return $id > 0;
        })));

        $inserted = 0;
        try {
            $existingDedupeUsers = [];
            if ($dedupeKey !== null && !empty($uniqueIds)) {
                $existingDedupeUsers = array_flip(array_map('intval', SysNotification::find()
                    ->select('user_id')
                    ->where(['dedupe_key' => $dedupeKey, 'user_id' => $uniqueIds])
                    ->column()));
            }

            $rows = [];
            foreach ($uniqueIds as $uid) {
                if (!$skipPref && !SysUserNotifPref::isEnabled($uid, $notifType, true)) {
                    continue;
                }
                if ($dedupeKey !== null && isset($existingDedupeUsers[$uid])) {
                    continue;
                }
                $rows[] = [
                    $uid,
                    (string) $notifType,
                    $module,
                    mb_substr((string) $title, 0, 255),
                    $message,
                    $linkUrl,
                    $icon,
                    $refTable,
                    $refId,
                    $dedupeKey,
                    false,
                    $now,
                ];
            }

            if (!empty($rows)) {
                $inserted = Yii::$app->db->createCommand()->batchInsert(
                    SysNotification::tableName(),
                    ['user_id', 'notif_type', 'module', 'title', 'message', 'link_url', 'icon', 'ref_table', 'ref_id', 'dedupe_key', 'is_read', 'created_at'],
                    $rows
                )->execute();
            }
        } catch (\Throwable $e) {
            Yii::warning('NotificationService::notifyUsers error: ' . $e->getMessage(), __METHOD__);
        }

        return (int) $inserted;
    }

    /**
     * Phát thông báo tự động tới toàn bộ tài khoản đủ quyền & đang bật loại thông báo này.
     */
    public static function notifyByType($notifType, $title, $message, $linkUrl = null, array $opts = [])
    {
        $excludeUserId = $opts['exclude_user_id'] ?? null;
        $userIds = self::getEligibleUserIds($notifType, $excludeUserId);

        // Bổ sung các tài khoản được chỉ định trong cấu hình quytrinh.approve_user_ids nếu là thông báo quy trình
        if ($notifType === 'pheduyet_quytrinh') {
            $extraIds = SysConfigService::getUserIds('quytrinh.approve_user_ids');
            foreach ($extraIds as $eid) {
                if ((int) $eid !== (int) $excludeUserId && SysUserNotifPref::isEnabled((int) $eid, $notifType, true)) {
                    $userIds[] = (int) $eid;
                }
            }
            $userIds = array_values(array_unique($userIds));
        }

        if (empty($userIds)) {
            return 0;
        }
        return self::notifyUsers($userIds, $notifType, $title, $message, $linkUrl, array_merge($opts, ['skip_pref' => true]));
    }

    /**
     * Gửi thông báo trực tiếp tới nhóm loại tài khoản theo mã (kèm tùy chọn lọc phuongxa_id) và Admin.
     */
    public static function notifyRoleCodes(array $roleCodes, $notifType, $title, $message, $linkUrl = null, array $opts = [])
    {
        if (empty($roleCodes)) {
            return 0;
        }
        $excludeUserId = isset($opts['exclude_user_id']) ? (int) $opts['exclude_user_id'] : 0;
        $phuongxaId = isset($opts['phuongxa_id']) ? (int) $opts['phuongxa_id'] : 0;

        $q = (new \yii\db\Query())
            ->select(['u.id', 'l.code AS loai_code', 'u.phuongxa_id', 'u.is_admin'])
            ->from('auth_user u')
            ->leftJoin('auth_loaitaikhoan l', 'l.id = u.loaitaikhoan_id')
            ->where(['u.status' => 1])
            ->andWhere(['or', ['u.active' => 1], ['u.active' => null]]);

        $userIds = [];
        foreach ($q->all() as $u) {
            $uid = (int) $u['id'];
            if ($uid <= 0 || ($excludeUserId > 0 && $uid === $excludeUserId)) {
                continue;
            }
            $isAdmin = !empty($u['is_admin']);
            $code = (string) ($u['loai_code'] ?? '');
            if (!$isAdmin && !in_array($code, $roleCodes, true)) {
                continue;
            }
            if (!$isAdmin && $phuongxaId > 0 && in_array($code, [AuthService::ROLE_PHUONGXA, AuthService::ROLE_PHUONGXA_NENDAT], true)) {
                if ((int) ($u['phuongxa_id'] ?? 0) !== $phuongxaId) {
                    continue;
                }
            }
            $userIds[] = $uid;
        }

        if (empty($userIds)) {
            return 0;
        }
        return self::notifyUsers($userIds, $notifType, $title, $message, $linkUrl, $opts);
    }

    /**
     * Gửi thông báo trực tiếp đến các tài khoản thuộc đúng một Phường/Xã cụ thể (không phát tán sang phường khác).
     */
    public static function notifyWardUsers($phuongxaId, $notifType, $title, $message, $linkUrl = null, array $opts = [])
    {
        $phuongxaId = (int) $phuongxaId;
        if ($phuongxaId <= 0) {
            return 0;
        }
        $excludeUserId = isset($opts['exclude_user_id']) ? (int) $opts['exclude_user_id'] : 0;
        $userIds = (new \yii\db\Query())
            ->select('u.id')
            ->from('auth_user u')
            ->where(['u.status' => 1, 'u.phuongxa_id' => $phuongxaId])
            ->andWhere(['or', ['u.active' => 1], ['u.active' => null]])
            ->column();
        $userIds = array_values(array_filter(array_map('intval', $userIds), function ($id) use ($excludeUserId) {
            return $id > 0 && ($excludeUserId <= 0 || $id !== $excludeUserId);
        }));
        if (empty($userIds)) {
            return 0;
        }
        return self::notifyUsers($userIds, $notifType, $title, $message, $linkUrl, $opts);
    }

    public static function getUnreadCount($userId)
    {
        $userId = (int) $userId;
        try {
            if ($userId <= 0 || Yii::$app->db->getTableSchema(SysNotification::tableName()) === null) {
                return 0;
            }
            return (int) SysNotification::find()
                ->where(['user_id' => $userId, 'is_read' => false])
                ->count();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    public static function getRecent($userId, $limit = 12)
    {
        $userId = (int) $userId;
        try {
            if ($userId <= 0 || Yii::$app->db->getTableSchema(SysNotification::tableName()) === null) {
                return [];
            }
            return SysNotification::find()
                ->where(['user_id' => $userId])
                ->orderBy(['is_read' => SORT_ASC, 'created_at' => SORT_DESC, 'id' => SORT_DESC])
                ->limit((int) $limit)
                ->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public static function markRead($userId, $notifId)
    {
        $userId = (int) $userId;
        $notifId = (int) $notifId;
        if ($userId <= 0 || $notifId <= 0) {
            return false;
        }
        return SysNotification::updateAll(
            ['is_read' => true, 'read_at' => date('Y-m-d H:i:s')],
            ['id' => $notifId, 'user_id' => $userId, 'is_read' => false]
        ) > 0;
    }

    public static function markAllRead($userId)
    {
        $userId = (int) $userId;
        if ($userId <= 0) {
            return 0;
        }
        return SysNotification::updateAll(
            ['is_read' => true, 'read_at' => date('Y-m-d H:i:s')],
            ['user_id' => $userId, 'is_read' => false]
        );
    }

    /**
     * Quét nhắc hạn bố trí / tạm cư căn hộ (tối đa 1 lần / 10 phút / user) và tạo 1 thông báo/ngày/căn hộ.
     */
    public static function syncRemindersForUser($userId)
    {
        $userId = (int) $userId;
        try {
            if ($userId <= 0 || Yii::$app->db->getTableSchema(SysNotification::tableName()) === null) {
                return;
            }
        } catch (\Throwable $e) {
            return;
        }

        $today = date('Y-m-d');
        $cache = Yii::$app->has('cache', true) ? Yii::$app->cache : null;
        $throttleKey = "notif_sync_rem_{$userId}_{$today}";
        if ($cache && $cache->get($throttleKey)) {
            return;
        }
        if ($cache) {
            $cache->set($throttleKey, 1, 600);
        }

        try {
            $meta = ['feature_key' => 'can_ho', 'cap' => 'view'];
            if (!self::userHasNotifPermission($userId, $meta) || !SysUserNotifPref::isEnabled($userId, 'canho_hethan_botri', true)) {
                return;
            }
            if (Yii::$app->db->getTableSchema('can_ho') === null) {
                return;
            }

            $days = max(1, min(365, SysConfigService::getInt('notif.expiry_warning_days', 30)));
            $rows = Yii::$app->db->createCommand("
                SELECT ch.id, ch.sohieu_can, ch.ch_madinhdanh, ch.ngay_hethan_botri, cc.ten_chungcu
                FROM can_ho ch
                LEFT JOIN chung_cu cc ON cc.id = ch.chungcu_id
                WHERE ch.status = 1
                  AND COALESCE(ch.tiendo_id, 0) <> 2
                  AND ch.ngay_hethan_botri IS NOT NULL
                  AND ch.ngay_hethan_botri::text ~ '^\\d{4}-\\d{2}-\\d{2}'
                  AND SUBSTRING(ch.ngay_hethan_botri::text, 1, 10)::date <= CURRENT_DATE + (:days || ' days')::interval
                ORDER BY SUBSTRING(ch.ngay_hethan_botri::text, 1, 10)::date ASC
                LIMIT 10
            ", [':days' => $days])->queryAll();

            foreach ($rows as $r) {
                $chId = (int) $r['id'];
                $hanRaw = substr((string) $r['ngay_hethan_botri'], 0, 10);
                $hanTs = strtotime($hanRaw);
                if (!$hanTs) {
                    continue;
                }
                $isOverdue = $hanTs < strtotime($today);
                $hanText = date('d/m/Y', $hanTs);
                $labelCan = $r['ch_madinhdanh'] ?: ($r['sohieu_can'] ?: ('Căn hộ #' . $chId));
                $ccTen = $r['ten_chungcu'] ? (' (' . $r['ten_chungcu'] . ')') : '';

                $title = $isOverdue
                    ? "Quá hạn bố trí: {$labelCan}"
                    : "Sắp hết hạn bố trí: {$labelCan}";
                $msg = "Căn hộ {$labelCan}{$ccTen} có hạn bố trí ngày {$hanText}, hiện chưa hoàn tất bàn giao.";

                self::notifyUsers(
                    [$userId],
                    'canho_hethan_botri',
                    $title,
                    $msg,
                    Url::to(['/quanly/can-ho/view', 'id' => $chId]),
                    [
                        'module' => 'can_ho',
                        'icon' => $isOverdue ? 'fa fa-exclamation-triangle text-danger' : 'fa fa-clock text-warning',
                        'ref_table' => 'can_ho',
                        'ref_id' => $chId,
                        'dedupe_key' => "canho_hethan:{$chId}:{$today}",
                    ]
                );
            }
        } catch (\Throwable $e) {
            Yii::warning('NotificationService::syncRemindersForUser error: ' . $e->getMessage(), __METHOD__);
        }
    }

    private static function defaultIcon($notifType)
    {
        $icons = [
            'dot_dangky_moi' => 'fa fa-clipboard-list text-primary',
            'pheduyet_quytrinh' => 'fa fa-check-circle text-success',
            'hopdong_bangiao' => 'fa fa-file-contract text-info',
            'canho_hethan_botri' => 'fa fa-clock text-warning',
            'duan_dtc_moi' => 'fa fa-city text-primary',
            'huy_qd_botri' => 'fa fa-undo text-danger',
            'quyche_quahan' => 'fa fa-hourglass-end text-warning',
        ];
        return $icons[$notifType] ?? 'fa fa-bell text-primary';
    }
}
