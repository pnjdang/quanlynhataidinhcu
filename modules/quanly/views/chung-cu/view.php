<?php

use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\ChungCu */
?>
<div class="chung-cu-view">
 
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'ten_chungcu',
            'diachi_full',
            'phuongxa.ten',
            'duan.ten',
            'donvi_quanly',
            'tongso_can',
            'sotang',
            'nam_bangiao',
            'tienich:ntext',
            'hinhanh:ntext',
            'ghichu:ntext',
        ],
    ]) ?>

</div>
