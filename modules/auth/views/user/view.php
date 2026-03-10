<?php

use kartik\dialog\Dialog;
use yii\helpers\Html;
use yii\widgets\DetailView;

?>
<?php if(isset($message)):?>
<div class="alert alert-success alert-dismissible" role="alert">
    <p class="mb-0"><?= $message?></p>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif?>
<?=
DetailView::widget([
    'model' => $model,
    'attributes' => [
        'fullname',
        'username',
        [
            'attribute' => 'loaitaikhoan_id',
            'value' => $model->loaitaikhoan ? $model->loaitaikhoan->ten : null,
        ],
        [
            'attribute' => 'phuongxa_id',
            'value' => $model->phuongxa ? $model->phuongxa->ten : null,
            'visible' => $model->phuongxa_id !== null,
        ],
        [
            'attribute' => 'chudautu_id',
            'value' => $model->chudautu ? $model->chudautu->ten : null,
            'visible' => $model->chudautu_id !== null,
        ],
        [
            'attribute' => 'donvi_quanly_id',
            'value' => $model->donviQuanly ? $model->donviQuanly->ten : null,
            'visible' => $model->donvi_quanly_id !== null,
        ],
        [
            'attribute' => 'active',
            'format' => 'html',
            'value' => $model->active ? '<span class="fas fa-check-circle text-success"></span>' : '<span class="fas fa-times-circle text-danger"></span>',
        ],
        'confirmed'
    ],
])
?>