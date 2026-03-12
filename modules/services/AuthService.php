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

    /**
     * @return AuthUser|null
     */
    public static function getUser()
    {
        // =========================================================================
        // CẤU HÌNH TEST PHÂN QUYỀN (DEV MODE)
        // Bỏ comment dòng tương ứng để giả lập quyền hạn mong muốn
        // =========================================================================
        
        //$testRole = 'ADMIN';                // 1. Test quyền ADMIN
        //$testRole = self::ROLE_PHUONGXA;    // 2. Test quyền Phường/Xã (ID = 1)
        //$testRole = self::ROLE_DONVIQUANLY; // 3. Test quyền Đơn vị quản lý (ID = 1)
        //$testRole = self::ROLE_CHUDAUTU;    // 4. Test quyền Chủ đầu tư (ID = 1)
        $testRole = null;                   // 5. Chạy thật (Sử dụng Login)

        if ($testRole !== null) {
            $user = new \stdClass();
            $user->id = 1;
            $user->username = 'test_' . strtolower($testRole);
            $user->is_admin = ($testRole === 'ADMIN');
            
            // Giả lập dữ liệu ID liên kết (Mặc định là 1)
            $user->phuongxa_id = ($testRole === self::ROLE_PHUONGXA) ? 1 : null;
            $user->chudautu_id = ($testRole === self::ROLE_CHUDAUTU) ? 1 : null;
            $user->donvi_quanly_id = ($testRole === self::ROLE_DONVIQUANLY) ? 1 : null;
            
            // Giả lập object loaitaikhoan để truy cập ->code
            $loai = new \stdClass();
            $loai->code = $testRole;
            $user->loaitaikhoan = $loai;

            return $user;
        }
        // =========================================================================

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
}
