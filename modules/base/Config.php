<?php

namespace app\modules\base;

use app\components\DynamicParams;
use app\modules\danhmuc\models\Setting;

class Config
{
    private const CACHE_TIME = 30 * 24 * 3600;

    public static function getSettingPhamvi()
    {
        $settingPhamvi = \Yii::$app->cache->getOrSet(Constant::KEY_PHAMVI, function () {
            $setting = Setting::findOne(['key' => Constant::KEY_PHAMVI]);
            if ($setting == null) return null;
            return $setting->value;
        }, self::CACHE_TIME);
        return $settingPhamvi;
    }

    public static function isDulieuTinh()
    {
        return \Yii::$app->cache->getOrSet(Constant::KEY_DULIEU_TINH, function () {
            $setting = Setting::findOne(['key' => Constant::KEY_DULIEU_TINH]);
            if ($setting == null) return false;
            return $setting->value == 'true';
        }, self::CACHE_TIME);
    }

    public static function getMaquan()
    {
        $settingPhamvi = self::getSettingPhamvi();
        $maquan = json_decode($settingPhamvi)->maquan;
        return $maquan;
    }

    public static function getCapHanhchinh()
    {
        return self::getMaquan() == null ? 'Quận huyện' : 'Phường xã';
    }

    public static function clearAllCache()
    {
        \Yii::$app->cache->flush();
    }

    public static function getFilePath($filename)
    {
        $folder = DynamicParams::getFolder(static::getMaquan());
        return \Yii::getAlias("@webroot/data/{$folder}/{$filename}");
    }
}
