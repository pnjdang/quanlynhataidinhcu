<?php

namespace app\modules\services;

use Yii;
use app\modules\auth\models\AuthUser;
use app\modules\quanly\services\PermissionCatalog;
use app\modules\quanly\services\SysConfigService;
use hcmgis\user\models\AuthAssignment;
use hcmgis\user\models\AuthGroup;

/**
 * AuthService hợp nhất:
 * - Tầng 1 (RBAC): can(), canRoute(), getUserActionMap(), hasGroup(), assign(), invalidatePermissionCache().
 * - Tầng 2 (Data Scope & Legacy helpers): giữ nguyên toàn bộ hàm isSoxaydung, isPhuongxa, getPhuongxaId, getChudautuId, getDonviquanlyId...
 */
class AuthService
{
    const ROLE_SOXAYDUNG = 'SOXAYDUNG';
    const ROLE_CHUDAUTU = 'CHUDAUTU';
    const ROLE_PHUONGXA = 'PHUONGXA';
    const ROLE_DONVIQUANLY = 'DONVIQUANLY';

    // Nhóm quyền riêng biệt liên quan Quản lý nền đất & Quản lý căn hộ
    const ROLE_PHUONGXA_NENDAT = 'PHUONGXA_NENDAT';
    const ROLE_QUANLY_NENDAT = 'QUANLY_NENDAT';
    const ROLE_QUANLY_CANHO = 'QUANLY_CANHO';

    // Nhóm Khách
    const ROLE_KHACH = 'KHACH';

    const RBAC_VER_KEY = 'auth_rbac_cache_ver_v1';

    /** @var array Cache trong vòng đời 1 request [userId => [actionName => true]] */
    private static $_userActionsCache = [];

    /** @var array Cache danh sách tên auth_group theo userId [userId => [groupName => true]] */
    private static $_userGroupNamesCache = [];

    /** @var bool|null Cache kiểm tra xem DB đã có bản ghi auth_group active hay chưa */
    private static $_hasRbacGroupsCache = null;

    /** @var array Cache danh sách ID đợt đăng ký theo phường/xã */
    private static $_wardDotIdsCache = [];

    /** @var array Cache map [canho_id => true] thuộc đợt đăng ký của phường/xã */
    private static $_wardCanHoMapCache = [];

    /** @var array Cache map [nendat_id => true] thuộc đợt đăng ký của phường/xã */
    private static $_wardNenDatMapCache = [];

    /**
     * Biến static dùng để gán user giả lập khi test.
     * Đặt giá trị này từ BaseController hoặc file test.
     */
    public static $overrideUser = null;

    /**
     * @return AuthUser|null
     */
    public static function getUser()
    {
        if (self::$overrideUser !== null) {
            return self::$overrideUser;
        }

        if (!Yii::$app->has('user', true) || Yii::$app->user->isGuest) {
            return null;
        }
        return Yii::$app->user->identity;
    }

    /**
     * Xóa cache phân quyền (gọi sau khi thay đổi nhóm quyền, role hoặc gán nhóm cho user).
     */
    public static function invalidatePermissionCache()
    {
        self::$_userActionsCache = [];
        self::$_userGroupNamesCache = [];
        self::$_hasRbacGroupsCache = null;
        self::$_wardDotIdsCache = [];
        self::$_wardCanHoMapCache = [];
        self::$_wardNenDatMapCache = [];
        if (Yii::$app->has('cache', true) && Yii::$app->cache) {
            Yii::$app->cache->set(self::RBAC_VER_KEY, (string) microtime(true), 86400);
        }
    }

    /**
     * Kiểm tra tài khoản có thuộc nhóm quyền theo tên (trong auth_assignment + auth_group) hay không.
     */
    public static function hasGroupName($userId, $groupName)
    {
        $userId = (int) $userId;
        $groupName = trim((string) $groupName);
        if ($userId <= 0 || $groupName === '') {
            return false;
        }
        if (!isset(self::$_userGroupNamesCache[$userId])) {
            try {
                if (!Yii::$app->has('db', true) || Yii::$app->db->getTableSchema('auth_group') === null) {
                    self::$_userGroupNamesCache[$userId] = [];
                } else {
                    $names = Yii::$app->db->createCommand("
                        SELECT g.name
                        FROM auth_assignment aa
                        INNER JOIN auth_group g ON g.id = aa.group_id AND g.status = 1
                        WHERE aa.user_id = :uid
                    ", [':uid' => $userId])->queryColumn();
                    self::$_userGroupNamesCache[$userId] = array_fill_keys(array_map('strval', $names), true);
                }
            } catch (\Throwable $e) {
                self::$_userGroupNamesCache[$userId] = [];
            }
        }
        return isset(self::$_userGroupNamesCache[$userId][$groupName]);
    }

    /**
     * Kiểm tra hệ thống đã khởi tạo dữ liệu RBAC (có ít nhất 1 auth_group active) hay chưa.
     */
    private static function hasConfiguredRbacGroups()
    {
        if (self::$_hasRbacGroupsCache !== null) {
            return self::$_hasRbacGroupsCache;
        }
        try {
            if (!Yii::$app->has('db', true) || Yii::$app->db->getTableSchema('auth_group') === null) {
                return self::$_hasRbacGroupsCache = false;
            }
            $cnt = (int) Yii::$app->db->createCommand('SELECT COUNT(*) FROM auth_group WHERE status = 1')->queryScalar();
            return self::$_hasRbacGroupsCache = ($cnt > 0);
        } catch (\Throwable $e) {
            return self::$_hasRbacGroupsCache = false;
        }
    }

    /**
     * Lấy map [action_name => true] của một tài khoản (1 truy vấn + cache theo phiên bản RBAC).
     */
    public static function getUserActionMap($userId)
    {
        $userId = (int) $userId;
        if ($userId <= 0) {
            return [];
        }
        if (isset(self::$_userActionsCache[$userId])) {
            return self::$_userActionsCache[$userId];
        }

        $cache = Yii::$app->has('cache', true) ? Yii::$app->cache : null;
        $ver = $cache ? ($cache->get(self::RBAC_VER_KEY) ?: 'init') : 'nocache';
        $cacheKey = 'auth_user_actions_' . $userId . '_' . $ver;

        $loader = function () use ($userId) {
            try {
                if (!Yii::$app->has('db', true) || Yii::$app->db->getTableSchema('auth_group') === null) {
                    return [];
                }
                $names = Yii::$app->db->createCommand("
                    SELECT DISTINCT a.name
                    FROM auth_assignment aa
                    INNER JOIN auth_group g ON g.id = aa.group_id AND g.status = 1
                    INNER JOIN auth_group_role gr ON gr.group_id = g.id
                    INNER JOIN auth_role r ON r.id = gr.role_id AND r.status = 1
                    INNER JOIN auth_role_action ra ON ra.role_id = r.id
                    INNER JOIN auth_action a ON a.id = ra.action_id AND a.status = 1
                    WHERE aa.user_id = :uid
                ", [':uid' => $userId])->queryColumn();

                $map = [];
                foreach ($names as $n) {
                    $map[$n] = true;
                }
                return $map;
            } catch (\Throwable $e) {
                return [];
            }
        };

        $map = $cache ? $cache->getOrSet($cacheKey, $loader, 1800) : $loader();
        self::$_userActionsCache[$userId] = $map;
        return $map;
    }

    /**
     * Kiểm tra quyền thực hiện một action kỹ thuật (vd: quanly.can-ho.update).
     */
    public static function can($userId, $actionKey)
    {
        $userId = (int) $userId;
        $override = self::$overrideUser;

        if ($userId <= 0 && !$override) {
            return false;
        }
        if ($override && ($userId <= 0 || $userId === (int) ($override->id ?? 0))) {
            if (!empty($override->is_admin)) {
                return true;
            }
            if (PermissionCatalog::isCommonAction($actionKey)) {
                return true;
            }
            if ($override->loaitaikhoan && !empty($override->loaitaikhoan->code)) {
                $presetMap = PermissionCatalog::getPresetActionsByLoaiCode($override->loaitaikhoan->code);
                return isset($presetMap[$actionKey]);
            }
        }

        if (SysConfigService::isAdmin($userId)) {
            return true;
        }
        if (PermissionCatalog::isCommonAction($actionKey)) {
            return true;
        }

        $map = self::getUserActionMap($userId);
        if (!empty($map)) {
            return isset($map[$actionKey]);
        }

        // Fallback an toàn CHỈ khi bảng auth_group đang trống hoàn toàn (chưa chạy seed)
        if (!self::hasConfiguredRbacGroups()) {
            $user = AuthUser::find()->with('loaitaikhoan')->where(['id' => $userId])->one();
            if ($user && $user->loaitaikhoan && !empty($user->loaitaikhoan->code)) {
                $presetMap = PermissionCatalog::getPresetActionsByLoaiCode($user->loaitaikhoan->code);
                return isset($presetMap[$actionKey]);
            }
        }

        return false;
    }

    /**
     * Kiểm tra quyền của tài khoản đang đăng nhập theo actionKey.
     */
    public static function canCurrent($actionKey)
    {
        $user = self::getUser();
        if (!$user) {
            return false;
        }
        return self::can((int) ($user->id ?? 0), $actionKey);
    }

    /**
     * Kiểm tra quyền truy cập một route (dùng cho ẩn/hiện Menu, Sidebar & nút thao tác trong View).
     * Hỗ trợ dạng: '/quanly/can-ho/create', '/quanly/can-ho', 'update', v.v.
     */
    public static function canRoute($route, $userId = null)
    {
        $userObj = null;
        if ($userId === null) {
            $userObj = self::getUser();
            if (!$userObj) {
                return false;
            }
            $userId = (int) ($userObj->id ?? 0);
        } else {
            $userId = (int) $userId;
            if (self::$overrideUser && (int) (self::$overrideUser->id ?? 0) === $userId) {
                $userObj = self::$overrideUser;
            }
        }
        if ($userId <= 0 && !self::$overrideUser) {
            return false;
        }
        if (SysConfigService::isAdmin($userObj ?: $userId)) {
            return true;
        }

        $clean = trim((string) $route, '/');
        if ($clean === '' || $clean === 'site/index' || $clean === 'site' || $clean === 'bando') {
            return true;
        }

        // Nếu truyền tên action ngắn gọn (vd: 'create', 'update', 'delete') -> suy từ controller hiện tại
        if (strpos($clean, '/') === false && Yii::$app->controller) {
            $ctrl = Yii::$app->controller;
            $modId = ($ctrl->module && $ctrl->module->id !== Yii::$app->id) ? $ctrl->module->id : '';
            $actionKey = ($modId !== '' ? $modId . '.' : '') . $ctrl->id . '.' . $clean;
            return self::can($userId, $actionKey);
        }

        $parts = explode('/', $clean);
        if (count($parts) === 2) {
            $parts[] = 'index';
        }
        if (count($parts) < 3) {
            return true;
        }
        $actionKey = $parts[0] . '.' . $parts[1] . '.' . $parts[2];
        return self::can($userId, $actionKey);
    }

    /**
     * Kiểm tra user có thuộc nhóm quyền $groupId hay không.
     */
    public static function hasGroup($userId, $groupId)
    {
        $userId = (int) $userId;
        $groupId = (int) $groupId;
        if ($userId <= 0 || $groupId <= 0) {
            return false;
        }
        try {
            return AuthAssignment::find()
                ->joinWith(['group'], false)
                ->where(['auth_group.id' => $groupId, 'auth_group.status' => 1, 'auth_assignment.user_id' => $userId])
                ->exists();
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Gán danh sách nhóm quyền cho 1 tài khoản (và xóa cache phân quyền).
     */
    public static function assign($userId, $groupIds)
    {
        $userId = (int) $userId;
        $result = true;

        AuthAssignment::deleteAll(['user_id' => $userId]);
        $now = date('Y-m-d H:i:s');

        foreach (array_unique(array_filter(array_map('intval', (array) $groupIds))) as $groupId) {
            $model = new AuthAssignment();
            $model->group_id = $groupId;
            $model->user_id = $userId;
            $model->created_at = $now;
            $result = $result && $model->save(false);
        }

        self::invalidatePermissionCache();
        return $result;
    }

    public static function getAllGroups()
    {
        return AuthGroup::find()->where(['status' => 1])->orderBy(['id' => SORT_ASC])->asArray()->all();
    }

    public static function getGroupsByUserId($userId)
    {
        return AuthGroup::find()
            ->joinWith('assignments', false)
            ->where(['auth_group.status' => 1, 'user_id' => (int) $userId])
            ->asArray()
            ->all();
    }

    // =========================================================================
    // LEGACY ROLE & DATA SCOPE HELPERS (Giữ nguyên tương thích 100% mã nguồn cũ)
    // =========================================================================

    public static function isAdmin($user = null)
    {
        if ($user !== null) {
            return SysConfigService::isAdmin($user);
        }
        $u = self::getUser();
        if (!$u) {
            return false;
        }
        return SysConfigService::isAdmin($u);
    }

    public static function isSoxaydung()
    {
        if (self::isAdmin()) return true;
        $user = self::getUser();
        if (!$user || !$user->loaitaikhoan) return false;
        return $user->loaitaikhoan->code === self::ROLE_SOXAYDUNG;
    }

    public static function isChudautu()
    {
        if (self::isAdmin()) return true;
        $user = self::getUser();
        if (!$user) return false;
        if ($user->loaitaikhoan && $user->loaitaikhoan->code === self::ROLE_CHUDAUTU) {
            return true;
        }
        return self::hasGroupName($user->id, 'Chủ đầu tư');
    }

    public static function isPhuongxa()
    {
        if (self::isAdmin()) return true;
        $user = self::getUser();
        if (!$user || !$user->loaitaikhoan) return false;
        return $user->loaitaikhoan->code === self::ROLE_PHUONGXA;
    }

    public static function isDonviquanly()
    {
        if (self::isAdmin()) return true;
        $user = self::getUser();
        if (!$user || !$user->loaitaikhoan) return false;
        return $user->loaitaikhoan->code === self::ROLE_DONVIQUANLY;
    }

    public static function getPhuongxaId()
    {
        $user = self::getUser();
        return $user ? $user->phuongxa_id : null;
    }

    public static function getChudautuId()
    {
        $user = self::getUser();
        return $user ? $user->chudautu_id : null;
    }

    public static function getDonviquanlyId()
    {
        $user = self::getUser();
        return $user ? $user->donvi_quanly_id : null;
    }

    /**
     * Nhóm quyền: Phường xã và Quản lý nền đất (PHUONGXA_NENDAT)
     */
    public static function isPhuongxaNendat()
    {
        if (self::isAdmin()) return true;
        $user = self::getUser();
        if (!$user || !$user->loaitaikhoan) return false;
        return $user->loaitaikhoan->code === self::ROLE_PHUONGXA_NENDAT;
    }

    /**
     * Nhóm quyền: Quản lý nền đất (QUANLY_NENDAT)
     */
    public static function isQuanlyNendat()
    {
        if (self::isAdmin()) return true;
        $user = self::getUser();
        if (!$user) return false;
        if ($user->loaitaikhoan && $user->loaitaikhoan->code === self::ROLE_QUANLY_NENDAT) {
            return true;
        }
        return self::hasGroupName($user->id, 'Quản lý nền đất');
    }

    /**
     * Nhóm quyền: Quản lý căn hộ (QUANLY_CANHO - Chức năng 3)
     */
    public static function isQuanlyCanho()
    {
        if (self::isAdmin()) return true;
        $user = self::getUser();
        if (!$user) return false;
        if ($user->loaitaikhoan && $user->loaitaikhoan->code === self::ROLE_QUANLY_CANHO) {
            return true;
        }
        return self::hasGroupName($user->id, 'Quản lý căn hộ');
    }

    /**
     * Nhóm quyền: Khách (KHACH)
     */
    public static function isKhach()
    {
        $user = self::getUser();
        if (!$user || !$user->loaitaikhoan) return false;
        return $user->loaitaikhoan->code === self::ROLE_KHACH;
    }

    /**
     * Kiểm tra người dùng có quyền cập nhật / chỉnh sửa / xóa dữ liệu hay không.
     */
    public static function canModify()
    {
        if (self::isKhach()) {
            return false;
        }
        return self::isAdmin() || self::isSoxaydung() || self::isDonviquanly() || self::isQuanlyCanho() || self::isPhuongxa() || self::isPhuongxaNendat() || self::isQuanlyNendat();
    }

    // =========================================================================
    // MỤC 1 & MỤC 3: PHÂN QUYỀN NHẬP LIỆU THEO PHÂN KHU & ĐỊA BÀN
    // =========================================================================

    /**
     * Chung cư: Chỉ Admin, Sở XD hoặc TT QLN&GĐXD (DONVIQUANLY / QUANLY_CANHO) được phép thêm/sửa/xóa.
     */
    public static function canEditChungCu($model = null)
    {
        return self::isAdmin() || self::isSoxaydung() || self::isDonviquanly() || self::isQuanlyCanho();
    }

    /**
     * Khu TĐC / Hạ tầng kỹ thuật: Admin, Sở XD, Quản lý nền đất hoặc UBND P-X đúng địa bàn.
     */
    public static function canEditKhuTdc($model = null)
    {
        if (self::isAdmin() || self::isSoxaydung() || self::isQuanlyNendat()) {
            return true;
        }
        if (self::isPhuongxa() || self::isPhuongxaNendat()) {
            if ($model === null) {
                return true;
            }
            $pxId = (int) self::getPhuongxaId();
            return $pxId <= 0 || (int) $model->phuongxa_id === $pxId;
        }
        return false;
    }

    /**
     * Căn hộ — Thông tin cơ bản, tiếp nhận, tiến độ, hợp đồng: Admin, Sở XD hoặc TT QLN&GĐXD (DONVIQUANLY).
     */
    public static function canEditCanHoCore($model = null)
    {
        return self::isAdmin() || self::isSoxaydung() || self::isDonviquanly() || self::isQuanlyCanho();
    }

    /**
     * Lấy danh sách ID Đợt đăng ký thuộc phạm vi quản lý của Phường/Xã
     * (thuộc dự án gắn với Phường/Xã trong duantdc_px HOẶC do tài khoản thuộc Phường/Xã tạo).
     * @return int[]
     */
    public static function getWardDotIds($phuongxaId = null)
    {
        $pxId = $phuongxaId !== null ? (int) $phuongxaId : (int) self::getPhuongxaId();
        if ($pxId <= 0) {
            return [];
        }
        if (isset(self::$_wardDotIdsCache[$pxId])) {
            return self::$_wardDotIdsCache[$pxId];
        }
        try {
            $ids = Yii::$app->db->createCommand("
                SELECT d.id
                FROM dot_dangky d
                INNER JOIN duan_dtc da ON da.id = d.duan_id AND da.status = 1
                WHERE d.status = 1
                  AND (
                      EXISTS (
                          SELECT 1 FROM duantdc_px p
                          WHERE p.duan_id = d.duan_id AND p.phuongxa_id = :px AND p.status = 1
                      )
                      OR EXISTS (
                          SELECT 1 FROM auth_user u
                          WHERE u.id = d.created_by AND u.phuongxa_id = :px
                      )
                  )
            ", [':px' => $pxId])->queryColumn();
            return self::$_wardDotIdsCache[$pxId] = array_values(array_map('intval', $ids));
        } catch (\Throwable $e) {
            return self::$_wardDotIdsCache[$pxId] = [];
        }
    }

    /**
     * Map [canho_id => true] các Căn hộ được phân công trong Đợt đăng ký của Phường/Xã.
     */
    public static function getWardAssignedCanHoMap($phuongxaId = null)
    {
        $pxId = $phuongxaId !== null ? (int) $phuongxaId : (int) self::getPhuongxaId();
        if ($pxId <= 0) {
            return [];
        }
        if (isset(self::$_wardCanHoMapCache[$pxId])) {
            return self::$_wardCanHoMapCache[$pxId];
        }
        $dotIds = self::getWardDotIds($pxId);
        if (empty($dotIds)) {
            return self::$_wardCanHoMapCache[$pxId] = [];
        }
        try {
            $ids = (new \yii\db\Query())
                ->select('canho_id')
                ->distinct()
                ->from('dot_canho')
                ->where(['status' => 1, 'dot_id' => $dotIds])
                ->column();
            return self::$_wardCanHoMapCache[$pxId] = array_flip(array_map('intval', $ids));
        } catch (\Throwable $e) {
            return self::$_wardCanHoMapCache[$pxId] = [];
        }
    }

    /**
     * Map [nendat_id => true] các Nền đất được phân công trong Đợt đăng ký của Phường/Xã.
     */
    public static function getWardAssignedNenDatMap($phuongxaId = null)
    {
        $pxId = $phuongxaId !== null ? (int) $phuongxaId : (int) self::getPhuongxaId();
        if ($pxId <= 0) {
            return [];
        }
        if (isset(self::$_wardNenDatMapCache[$pxId])) {
            return self::$_wardNenDatMapCache[$pxId];
        }
        $dotIds = self::getWardDotIds($pxId);
        if (empty($dotIds)) {
            return self::$_wardNenDatMapCache[$pxId] = [];
        }
        try {
            $ids = (new \yii\db\Query())
                ->select('nendat_id')
                ->distinct()
                ->from('dot_nendat')
                ->where(['status' => 1, 'dot_id' => $dotIds])
                ->column();
            return self::$_wardNenDatMapCache[$pxId] = array_flip(array_map('intval', $ids));
        } catch (\Throwable $e) {
            return self::$_wardNenDatMapCache[$pxId] = [];
        }
    }

    /**
     * Kiểm tra Căn hộ có tọa lạc trên địa bàn Phường/Xã hay không (qua chung_cu.phuongxa_id).
     */
    public static function isOwnWardCanHo($model, $phuongxaId = null)
    {
        if ($model === null) {
            return true;
        }
        $pxId = $phuongxaId !== null ? (int) $phuongxaId : (int) self::getPhuongxaId();
        if ($pxId <= 0) {
            return true;
        }
        $chPx = (int) ($model->chungcu ? $model->chungcu->phuongxa_id : 0);
        return $chPx === $pxId;
    }

    /**
     * Kiểm tra Căn hộ có được phân công trong Đợt đăng ký của Phường/Xã hay không.
     */
    public static function isCanHoAssignedToWard($model, $phuongxaId = null)
    {
        if ($model === null || empty($model->id)) {
            return false;
        }
        $map = self::getWardAssignedCanHoMap($phuongxaId);
        return isset($map[(int) $model->id]);
    }

    /**
     * Phạm vi quản lý Căn hộ của Phường/Xã = thuộc địa bàn Phường/Xã HOẶC thuộc Đợt đăng ký của Phường/Xã.
     */
    public static function isCanHoInWardScope($model, $phuongxaId = null)
    {
        return self::isOwnWardCanHo($model, $phuongxaId) || self::isCanHoAssignedToWard($model, $phuongxaId);
    }

    /**
     * Căn hộ — Mục 3 "Quyết định bố trí": Admin, Sở XD hoặc UBND Phường/Xã (thuộc địa bàn hoặc thuộc đợt ĐK của phường).
     */
    public static function canEditCanHoQdBotri($model = null)
    {
        if (self::isAdmin() || self::isSoxaydung()) {
            return true;
        }
        if (self::isPhuongxa() || self::isPhuongxaNendat()) {
            if ($model === null) {
                return true;
            }
            return self::isCanHoInWardScope($model);
        }
        return false;
    }

    /**
     * Kiểm tra Nền đất có thuộc địa bàn Phường/Xã hay không.
     */
    public static function isOwnWardNenDat($model, $phuongxaId = null)
    {
        if ($model === null) {
            return true;
        }
        $pxId = $phuongxaId !== null ? (int) $phuongxaId : (int) self::getPhuongxaId();
        if ($pxId <= 0) {
            return true;
        }
        $ndPx = (int) ($model->phuongxa_id ?: ($model->khuTdc ? $model->khuTdc->phuongxa_id : 0));
        return $ndPx === $pxId;
    }

    /**
     * Kiểm tra Nền đất có được phân công trong Đợt đăng ký của Phường/Xã hay không.
     */
    public static function isNenDatAssignedToWard($model, $phuongxaId = null)
    {
        if ($model === null || empty($model->id)) {
            return false;
        }
        $map = self::getWardAssignedNenDatMap($phuongxaId);
        return isset($map[(int) $model->id]);
    }

    /**
     * Phạm vi quản lý Nền đất của Phường/Xã = thuộc địa bàn Phường/Xã HOẶC thuộc Đợt đăng ký của Phường/Xã.
     */
    public static function isNenDatInWardScope($model, $phuongxaId = null)
    {
        return self::isOwnWardNenDat($model, $phuongxaId) || self::isNenDatAssignedToWard($model, $phuongxaId);
    }

    /**
     * Nền đất — Thông tin cơ bản, tiếp nhận, tiến độ, hợp đồng:
     * Admin, Sở XD, Quản lý nền đất hoặc UBND P-X đúng địa bàn nền đất.
     */
    public static function canEditNenDatCore($model = null)
    {
        if (self::isAdmin() || self::isSoxaydung() || self::isQuanlyNendat()) {
            return true;
        }
        if (self::isPhuongxa() || self::isPhuongxaNendat()) {
            return self::isOwnWardNenDat($model);
        }
        return false;
    }

    /**
     * Nền đất — Mục "Quyết định bố trí": Admin, Sở XD hoặc UBND P-X (thuộc địa bàn hoặc thuộc đợt ĐK của phường).
     */
    public static function canEditNenDatQdBotri($model = null)
    {
        if (self::isAdmin() || self::isSoxaydung()) {
            return true;
        }
        if (self::isPhuongxa() || self::isPhuongxaNendat()) {
            if ($model === null) {
                return true;
            }
            return self::isNenDatInWardScope($model);
        }
        return false;
    }

    /**
     * Mục 3 — Đánh dấu "Đã có QĐ bố trí TĐC nhưng không sử dụng nữa":
     * - Chỉ áp dụng khi căn/nền đang ở tiến độ "Đã có QĐ bố trí TĐC" (tiendo_id = 3).
     * - Chỉ đúng Phường/Xã đã ban hành QĐ (qd_banhanh_px_id) mới được bấm trả về (Admin/Sở XD giữ quyền quản trị;
     *   dữ liệu cũ chưa có qd_banhanh_px_id thì fallback kiểm tra theo phạm vi Đợt ĐK / địa bàn của Phường).
     */
    public static function canMarkQdKhongSuDung($model = null)
    {
        if ($model !== null && (int) ($model->tiendo_id ?? 0) !== 3) {
            return false;
        }
        if (self::isAdmin() || self::isSoxaydung()) {
            return true;
        }
        if (self::isPhuongxa() || self::isPhuongxaNendat()) {
            if ($model === null) {
                return true;
            }
            $userPxId = (int) self::getPhuongxaId();
            if ($userPxId <= 0) {
                return false;
            }
            $issuerPxId = (int) ($model->qd_banhanh_px_id ?? 0);
            if ($issuerPxId > 0) {
                return $issuerPxId === $userPxId;
            }
            if ($model instanceof \app\modules\quanly\models\CanHo) {
                return self::isCanHoInWardScope($model, $userPxId);
            }
            if ($model instanceof \app\modules\quanly\models\NenDat) {
                return self::isNenDatInWardScope($model, $userPxId);
            }
            return true;
        }
        return false;
    }

    /**
     * Quyền xem/thao tác bảng Hợp đồng & Bàn giao — Căn hộ (chỉ TT QLN&GĐXD, Sở XD, Admin hoặc nhóm có quyền hop_dong_canho).
     */
    public static function canViewHopDongCanHo()
    {
        if (self::isAdmin() || self::isSoxaydung() || self::isDonviquanly() || self::isQuanlyCanho()) {
            return true;
        }
        $u = self::getUser();
        return $u ? self::can($u->id, 'quanlynha.hop-dong.canho') : false;
    }

    public static function canEditHopDongCanHo()
    {
        if (self::isAdmin() || self::isSoxaydung() || self::isDonviquanly() || self::isQuanlyCanho()) {
            return true;
        }
        $u = self::getUser();
        return $u ? self::can($u->id, 'quanlynha.hop-dong.update-canho') : false;
    }

    /**
     * Quyền xem/thao tác bảng Hợp đồng & Bàn giao — Nền đất (UBND P-X đúng địa bàn nền đất, Quản lý nền đất, Sở XD, Admin).
     */
    public static function canViewHopDongNenDat()
    {
        if (self::isAdmin() || self::isSoxaydung() || self::isPhuongxa() || self::isPhuongxaNendat() || self::isQuanlyNendat()) {
            return true;
        }
        $u = self::getUser();
        return $u ? self::can($u->id, 'quanlynha.hop-dong.nendat') : false;
    }

    public static function canEditHopDongNenDat($model = null)
    {
        if (self::isAdmin() || self::isSoxaydung() || self::isQuanlyNendat()) {
            return true;
        }
        if (self::isPhuongxa() || self::isPhuongxaNendat()) {
            return $model === null ? true : self::isOwnWardNenDat($model);
        }
        $u = self::getUser();
        return $u ? self::can($u->id, 'quanlynha.hop-dong.update-nendat') : false;
    }

    /**
     * Mục 3 — Xác nhận chuyển từ "Không sử dụng QĐ" về "Chưa bố trí":
     * - Căn hộ: TT QLN&GĐXD, Sở XD, Admin.
     * - Nền đất: UBND P-X địa bàn, Quản lý nền đất, Sở XD, Admin.
     */
    public static function canResetChuaBoTri($model)
    {
        if ($model instanceof \app\modules\quanly\models\CanHo) {
            return self::isAdmin() || self::isSoxaydung() || self::isDonviquanly() || self::isQuanlyCanho();
        }
        if ($model instanceof \app\modules\quanly\models\NenDat) {
            if (self::isAdmin() || self::isSoxaydung() || self::isQuanlyNendat()) {
                return true;
            }
            if (self::isPhuongxa() || self::isPhuongxaNendat()) {
                return self::isOwnWardNenDat($model);
            }
        }
        return false;
    }
}
