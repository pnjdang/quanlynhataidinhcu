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
use app\modules\danhmuc\models\DmPhaply;
use app\modules\danhmuc\models\DmTinhtrangVatly;
use app\modules\danhmuc\models\DmTrangthaiDa;
use app\modules\danhmuc\models\DmTrangthaisudung;

class DanhmucServices
{
    public static function getDanhmuc()
    {
        $danhmuc['trangthaisudung'] = DmTrangthaisudung::find()->where(['status' => Constant::STATUS_ACTIVE])->orderBy('id')->all();
        $danhmuc['phaply'] = DmPhaply::find()->where(['status' => Constant::STATUS_ACTIVE])->orderBy('id')->all();
        $danhmuc['tinhtrangvatly'] = DmTinhtrangVatly::find()->where(['status' => Constant::STATUS_ACTIVE])->orderBy('id')->all();
        $danhmuc['trangthai_da'] = DmTrangthaiDa::find()->where(['status' => Constant::STATUS_ACTIVE])->orderBy('id')->all();
        $danhmuc['phuongxa'] = Phuongxa::find()->orderBy('ten')->all();
        return $danhmuc;
    }
}
