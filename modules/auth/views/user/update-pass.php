<?php


use kartik\form\ActiveForm;
use yii\captcha\Captcha;
use yii\helpers\Html;
?>

<?php $form = ActiveForm::begin() ?>

<div class="block-content block-content-full bg-image text-center">
    <img class="img-avatar img-avatar96 img-avatar-thumb" src="<?= $model['tai-khoan']->getAvatarUrl() ?>" alt="">
    <h3 class="my-2 "><?= $model['tai-khoan']->fullname ?></h3>
</div>
<?= $form->field($model['doimatkhau'], 'newpassword')->input('password')->label('Mật khẩu mới') ?>
</div>
<?php ActiveForm::end() ?>