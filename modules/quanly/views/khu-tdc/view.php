<?php

use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\KhuTdc */
?>
<div class="khu-tdc-view">
 
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'ten_khu',
            'diachi',
            'phuongxa_id',
            'duan_id',
            'donvi_quanly',
            'tongso_can',
            'sotang',
            'nam_bangiao',
            'tienich:ntext',
            'hinhanh:ntext',
            'ghichu:ntext',
            'status',
            'created_by',
            'created_at',
            'updated_at',
            'updated_by',
            'geom',
            'lat',
            'long',
            'geom_geojson:ntext',
            'diachi_full:ntext',
            'quan_cu',
        ],
    ]) ?>

</div>
