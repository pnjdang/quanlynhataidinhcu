<?php

use yii\helpers\Html;
use yii\web\View;
use yii\widgets\ActiveForm;
use yii\helpers\Url;

?>

<div class="auth-user-update">
    <?php $form = ActiveForm::begin(); ?>
    <div class="row">
        <div class="col-lg-12">
            <?= $form->field($model, 'username')->textInput(['maxlength' => true]) ?>
        </div>

    </div>
    <div class="row">
        <div class="col-lg-12">
            <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>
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
                            <input class="form-check-input" type="checkbox" value="<?= $role['id'] ?>" name="roles[]" <?= in_array($role['id'], $userGroups) ? 'checked' : '' ?>>
                            <label class="form-check-label"> <?= $role['name'] ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>