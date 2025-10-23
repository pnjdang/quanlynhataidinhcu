<?php


use yii\helpers\Html;
use yii\widgets\ActiveForm;


$this->title = "Cập nhật thông tin tài khoản";
$this->params['breadcrumbs'][] = $this->title;
?>

<?php $form = ActiveForm::begin() ?>
<div class="block block-themed ">
    <div class="block-header block-header-default">
        <h5 class="m-0">
            <i class="fa fa-list"></i> <?= $this->title ?>
        </h5>
    </div>
    <div class="block-content block-content-full">
        <?= $form->field($model, 'username')->textInput(['disabled' => true]) ?>
        <?= $form->field($model, 'fullname')->textInput() ?>
        <?= $form->field($model, 'email')->textInput() ?>

        <div class=" text-center mt-5">
            <?= Html::submitButton('Lưu',  ['class' => 'btn btn-primary']) ?>
        </div>
    </div>
</div>

<?php ActiveForm::end() ?>