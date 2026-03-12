<?php

use cebe\gravatar\Gravatar;
use yii\helpers\Html;

$this->title = (isset($const['title'])) ? $const['title'] : 'Thông tin tài khoản';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="block block-themed ">
    <div class="block-header block-header-default">
        <h5 class="m-0">
            <i class="fa fa-list"></i> <?= $this->title ?>
        </h5>
    </div>
    <div class="block-content block-content-full bg-image text-center">
        <?php if ($model->email): ?>
            <?= Gravatar::widget([
                'email' => $model->email,
                'options' => [
                    'alt' => $model->fullname,
                    'class' => 'border rounded-circle'
                ],
            ]) ?>
        <?php else: ?>
            <div class="border rounded-circle d-inline-block bg-light" style="width: 80px; height: 80px; line-height: 80px;">
                <i class="fa fa-user fa-3x text-muted"></i>
            </div>
        <?php endif; ?>
        <h3 class="my-2 "><?= $model->fullname ?></h3>
    </div>
    <div class="block-content block-content-full">
        <div class="row mb-3">
            <label class="col-md-4 text-muted">Họ và tên:</label>
            <div class="col-md-8">
                <span class="font-weight-bold"><?= $model->fullname ?></span>
            </div>
        </div>
        <div class="row mb-3">
            <label class="col-md-4 text-muted">Tên đăng nhập:</label>
            <div class="col-md-8">
                <span class="font-weight-bold"><?= $model->username ?></span>
            </div>
        </div>

        <div class="row mb-3">
            <label class="col-md-4 text-muted">Email:</label>
            <div class="col-md-8">
                <span class="font-weight-bold"><?= $model->email ?></span>
            </div>
        </div>


        <div class=" text-center mt-5">
            <?= Html::a('Cập nhật', ['edit-profile'], ['class' => 'btn btn-primary']) ?>
        </div>
    </div>
</div>