<?php

use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\DotDangky */
?>
<div class="dot-dangky-view">
 
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'ten',
            'thoihan',
            'duan_id',
            'ghichu:ntext',
            'status',
            'created_by',
            'created_at',
            'updated_at',
            'updated_by',
        ],
    ]) ?>

</div>
