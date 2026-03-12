<?php

use cebe\gravatar\Gravatar;
use kartik\form\ActiveForm;
use yii\captcha\Captcha;
use yii\helpers\Html;

$this->title = (isset($const['title'])) ? $const['title'] : 'Thay đổi mật khẩu';
$this->params['breadcrumbs'][] = $this->title;
?>
<?php $form = ActiveForm::begin() ?>

<?php $successpass = Yii::$app->session->getFlash('updatedpass') ?>
<?php if (isset($successpass)) : ?>
    <div class="alert alert-success d-flex align-items-center" role="alert">
        <div class="flex-00-auto">
            <i class="fa fa-fw fa-check"></i>
        </div>
        <div class="flex-fill ml-3">
            <p class="mb-0">Cập nhật mật khẩu thành công!</p>
        </div>
    </div>
<?php endif; ?>
<?php $error = Yii::$app->session->getFlash('error_password') ?>
<?php if (isset($error)) : ?>
    <div class="alert alert-danger d-flex align-items-center" role="alert">
        <div class="flex-00-auto">
            <i class="fa fa-fw fa-warning"></i>
        </div>
        <div class="flex-fill ml-3">
            <p class="mb-0">Mật khẩu cũ không đúng!</p>
        </div>
    </div>
<?php endif; ?>

<div class="block block-themed ">
    <div class="block-header block-header-default">
        <h5 class="m-0">
            <i class="fa fa-list"></i> Thay đổi mật khẩu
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
        <?= $form->field($authChangePass, 'password')->input('password') ?>
        <?= $form->field($authChangePass, 'newpassword')->input('password') ?>
        <?= $form->field($authChangePass, 'confirm')->input('password') ?>

        <div class=" text-center">
            <?= Html::submitButton('Đổi mật khẩu', ['class' => 'btn btn-primary']) ?>
        </div>
    </div>
</div>




<?php ActiveForm::end() ?>