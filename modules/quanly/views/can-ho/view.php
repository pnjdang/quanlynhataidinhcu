<?php

use yii\widgets\DetailView;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\CanHo */
?>
<div class="can-ho-view">
 
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'ma_dinhdanh',
            [
                'attribute' => 'chungcu_id',
                'value' => $model->chungcu->ten_chungcu ?? null,
            ],
            'sohieu_can',
            'khoi',
            'tang',
            [
                'attribute' => 'dientich',
                'value' => $model->dientich ? $model->dientich . ' m²' : null,
            ],
            [
                'attribute' => 'dai',
                'value' => $model->dai ? $model->dai . ' m' : null,
            ],
            [
                'attribute' => 'rong',
                'value' => $model->rong ? $model->rong . ' m' : null,
            ],
            'sophong_ngu',
            [
                'attribute' => 'giatri',
                'format' => ['decimal', 2],
            ],
            [
                'attribute' => 'trangthaisudung_id',
                'value' => $model->trangthaisudung->ten ?? null,
            ],
            [
                'attribute' => 'tinhtrangvatly_id',
                'value' => $model->tinhtrangvatly->ten ?? null,
            ],
            [
                'attribute' => 'trangthaiphaply_id',
                'value' => $model->trangthaiphaply->ten ?? null,
            ],
            [
                'attribute' => 'nguoidan_id',
                'value' => function ($model) {
                    if ($model->nguoidan_id && $hoDan = \app\modules\quanly\models\HoDan::findOne($model->nguoidan_id)) {
                        return $hoDan->ten . ' (MHS: ' . $hoDan->ma_hs . ')';
                    }
                    return null;
                },
                'label' => 'Hộ dân được bố trí'
            ],
            'bienban_bangiao',
            'dvci',
            'quyetdinh',
            [
                'attribute' => 'ngay_tiepnhan',
                'format' => ['date', 'php:d/m/Y'],
            ],
            [
                'attribute' => 'ngay_bangiao',
                'format' => ['date', 'php:d/m/Y'],
            ],
            'ghichu:ntext',
        ],
    ]) ?>

</div>
