<?php

namespace app\modules\services;

use Yii;
use app\modules\auth\models\AuthUser;

class AuthService
{
    const ROLE_SOXAYDUNG = 'SOXAYDUNG';
    const ROLE_CHUDAUTU = 'CHUDAUTU';
    const ROLE_PHUONGXA = 'PHUONGXA';
    const ROLE_DONVIQUANLY = 'DONVIQUANLY';

    // Nhóm quyền riêng biệt liên quan Quản lý nền đất
    const ROLE_PHUONGXA_NENDAT = 'PHUONGXA_NENDAT';
    const ROLE_QUANLY_NENDAT   = 'QUANLY_NENDAT';
    
    // Nhóm Khách
    const ROLE_KHACH   = 'KHACH';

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
        // ============================================================
        // [TEST MODE] Cấu hình test user giả lập (Global)
        // Đặt ở đây để chạy trên mọi Controller (kể cả SiteController)
        // ============================================================
        
        // CÁCH 1: Bật user giả lập (Mock User) để bypass phân quyền bên trong AuthService
        // if (self::$overrideUser === null) self::$overrideUser = TestMockDataService::createMockUser('ADMIN');
        
        // ============================================================

        // Nếu có user giả lập được set, trả về ngay
        if (self::$overrideUser !== null) {
            return self::$overrideUser;
        }

        // CÁCH 2: Tự động đăng nhập thực sự vào session của Yii2 bằng tài khoản admin
        if (Yii::$app->user->isGuest) {
            $adminUser = AuthUser::findOne(['username' => 'admin']); // Sửa 'admin' thành tên đăng nhập thật của tài khoản admin nếu khác
            if ($adminUser) {
                Yii::$app->user->login($adminUser, 3600 * 24 * 30); // Tự động ghi nhớ đăng nhập trong 30 ngày
            }
        }

        if (Yii::$app->user->isGuest) {
            return null;
        }
        return Yii::$app->user->identity;
    }

    public static function isAdmin()
    {
        $user = self::getUser();
        if (!$user) return false;
        return $user->is_admin;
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
        if (!$user || !$user->loaitaikhoan) return false;
        return $user->loaitaikhoan->code === self::ROLE_CHUDAUTU;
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
     * Tài khoản độc lập, không kế thừa từ PHUONGXA hay DONVIQUANLY.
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
     * Tài khoản độc lập, không kế thừa từ DONVIQUANLY.
     */
    public static function isQuanlyNendat()
    {
        if (self::isAdmin()) return true;
        $user = self::getUser();
        if (!$user || !$user->loaitaikhoan) return false;
        return $user->loaitaikhoan->code === self::ROLE_QUANLY_NENDAT;
    }

    /**
     * Nhóm quyền: Khách (KHACH)
     * Tài khoản dùng để xem (Guest) với các quyền bị giới hạn (sẽ setup sau)
     */
    public static function isKhach()
    {
        if (self::isAdmin()) return true;
        $user = self::getUser();
        if (!$user || !$user->loaitaikhoan) return false;
        return $user->loaitaikhoan->code === self::ROLE_KHACH;
    }
}
