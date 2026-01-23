<?php

use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\NenDat */
?>
<div class="nen-dat-view">
 
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'duan_id',
            'diachi',
            'phuongxa_id',
            'soto_bando',
            'sothua',
            'dientich',
            'hientrang:ntext',
            'trangthaisudung_id',
            'trangthaiphaply_id',
            'giatri',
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
