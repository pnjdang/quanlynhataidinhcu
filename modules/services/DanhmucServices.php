<?php

/**
 * Created by PhpStorm.
 * User: Duc
 * Date: 8/6/2021
 * Time: 6:48 AM
 */

namespace app\modules\services;


use app\modules\base\Constant;
use app\modules\commons\models\Phuongxa;
use app\modules\danhmuc\models\DmDuanDacbiet;
use app\modules\danhmuc\models\DmHinhthucbotri;
use app\modules\danhmuc\models\DmNguonvon;
use app\modules\danhmuc\models\DmPhaply;
use app\modules\danhmuc\models\DmTiendobotri;
use app\modules\danhmuc\models\DmTiendoDtc;
use app\modules\danhmuc\models\DmTinhtrangVatly;
use app\modules\danhmuc\models\DmTrangthaiDa;
use app\modules\danhmuc\models\DmTrangthaisudung;
use app\modules\danhmuc\models\DmLoaigiaitoa;
use app\modules\danhmuc\models\DmVitridat;
use app\modules\danhmuc\models\DmLoaihoso;
use Yii;

class DanhmucServices
{
    public static function getDanhmuc()
    {
        return Yii::$app->cache->getOrSet('danhmuc_all', function () {
            $danhmuc['trangthaisudung'] = DmTrangthaisudung::find()->where(['status' => Constant::STATUS_ACTIVE])->orderBy('id')->all();
            $danhmuc['phaply'] = DmPhaply::find()->where(['status' => Constant::STATUS_ACTIVE])->orderBy('id')->all();
            $danhmuc['tinhtrangvatly'] = DmTinhtrangVatly::find()->where(['status' => Constant::STATUS_ACTIVE])->orderBy('id')->all();
            $danhmuc['trangthai_da'] = DmTrangthaiDa::find()->where(['status' => Constant::STATUS_ACTIVE])->orderBy('id')->all();
            $danhmuc['tiendo_dtc'] = DmTiendoDtc::find()->where(['status' => Constant::STATUS_ACTIVE])->orderBy('id')->all();
            $danhmuc['tiendo_botri'] = DmTiendobotri::find()->where(['status' => Constant::STATUS_ACTIVE])->orderBy('id')->all();
            $danhmuc['nguonvon'] = DmNguonvon::find()->where(['status' => Constant::STATUS_ACTIVE])->orderBy('id')->all();
            $danhmuc['duan_dacbiet'] = DmDuanDacbiet::find()->where(['status' => Constant::STATUS_ACTIVE])->orderBy('id')->all();
            $danhmuc['phuongxa'] = Phuongxa::find()->select(['id', 'ten'])->orderBy('ten')->all();
            $danhmuc['loaigiaitoa'] = DmLoaigiaitoa::find()->where(['status' => Constant::STATUS_ACTIVE])->orderBy('id')->all();
            $danhmuc['vitridat'] = DmVitridat::find()->where(['status' => Constant::STATUS_ACTIVE])->orderBy('id')->all();
            $danhmuc['loaihoso'] = DmLoaihoso::find()->where(['status' => Constant::STATUS_ACTIVE])->orderBy('id')->all();
            $danhmuc['hinhthuc_botri'] = DmHinhthucbotri::find()->where(['status' => Constant::STATUS_ACTIVE])->orderBy('id')->all();
            return $danhmuc;
        }, 3600);
    }
}
