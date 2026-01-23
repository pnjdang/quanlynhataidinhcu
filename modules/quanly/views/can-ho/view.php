<?php

use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\CanHo */
?>
<div class="can-ho-view">
 
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'chungcu_id',
            'sohieu_can',
            'tang',
            'dientich',
            'sophong_ngu',
            'trangthaisudung_id',
            'trangthaiphaply_id',
            'bienban_bangiao',
            'giatri',
            'nguoidan_id',
            'hinhanh:ntext',
            'ghichu:ntext',
            'status',
            'created_by',
            'created_at',
            'updated_at',
            'updated_by',
            'tinhtrangvatly_id',
        ],
    ]) ?>

</div>
