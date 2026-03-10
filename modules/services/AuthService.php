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
