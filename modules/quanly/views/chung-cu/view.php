<?php

use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\ChungCu */
?>
<div class="chung-cu-view">
 
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'ten_chungcu',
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
        ],
    ]) ?>

</div>
