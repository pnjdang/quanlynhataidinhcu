<?php

use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\web\View;
use yii\widgets\ActiveForm;

/* @var $this View */
/* @var $model app\modules\quanly\models\PgVungnuoi */

$this->title = (isset($const['title'])) ? $const['title'] : 'Thêm mới';
$this->params['breadcrumbs'][] = ['label' => 'Tài khoàn người dùng', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="auth-user-create">
    <?php $form = ActiveForm::begin(); ?>
    <div class="row">
        <div class="col-lg-12">
            <?= $form->field($model, 'username')->textInput(['maxlength' => true]) ?>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <?= $form->field($model, 'password')->passwordInput(['maxlength' => true]) ?>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <?= $form->field($model, 'loaitaikhoan_id')->dropDownList(ArrayHelper::map($loaitaikhoan,'id','ten'))->label('Loại tài khoản') ?>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <?= $form->field($model, 'email')->input('email') ?>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <?= $form->field($model, 'fullname')->textInput(['maxlength' => true]) ?>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="mb-4">
                <label class="form-label">Quyền truy cập</label>
                <div class="space-y-2">
                    <?php foreach ($groups as $role) : ?>
                        <div class="form-check ">
                            
                            <label class="form-check-label"> <input class="form-check-input" type="checkbox" value="<?= $role['id'] ?>" name="roles[]" <?= in_array($role['id'], $userGroups) ? 'checked' : '' ?>> <?= $role['description'] ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>