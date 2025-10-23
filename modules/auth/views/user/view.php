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
        'id',
        'username',
        'email:email',
        'fullname',
        [
            'attribute' => 'active',
            'format' => 'html',
            'value' => $model->active ? '<span class="fas fa-check-circle text-success"></span>' : '<span class="fas fa-times-circle text-danger"></span>',
        ],
        'confirmed'
    ],
])
?>