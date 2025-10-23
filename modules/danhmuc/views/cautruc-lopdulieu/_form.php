<?php

use yii\helpers\ArrayHelper;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\danhmuc\models\CautrucLopdulieu */
/* @var $form yii\widgets\ActiveForm */

$requestedAction = Yii::$app->requestedAction;
$this->title = implode(' ', [$const['label'][$requestedAction->id], $const['title']]);
$this->params['breadcrumbs'][] = ['label' => implode(' ', [$const['label']['index'], $const['title']]), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="block block-themed">
    <div class="block-header">
        <h3 class="block-title"><?= $this->title ?></h3>
    </div>
    <div class="block-content">
        <?php $form = ActiveForm::begin(); ?>
        <div class="row">
            <div class="col-lg-4">
                <?= $form->field($model, 'name')->textInput(['maxlength' => 255]) ?>
            </div>
            <div class="col-lg-4">
                <?= $form->field($model, 'type_id')->widget(Select2::class, [
                    'data' => ArrayHelper::map($type, 'id', 'name'),
                    'options' => ['prompt' => 'Chọn kiểu'],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ]) ?>
            </div>
            <div class="col-lg-4">
                <?= $form->field($model, 'lop_du_lieu')->textInput(['maxlength' => 255]) ?>
            </div>
            <div class="col-lg-12">
                <?= $form->field($model, 'description')->textarea(['rows' => 4, 'maxlength' => 255]) ?>
            </div>
            <div class="col-lg-12 mt-3">
                <div class="form-check ">
                    <input class="form-check-input" type="checkbox" value="1" name="roles[]" checked="">
                    <label class="form-check-label"> Thiết lập trường chỉ mục của lớp dữ liệu</label>
                </div>
            </div>
            <div class="col-lg-12 mt-3">
                <?= $form->field($model, 'return_column')->checkboxList(
                    \yii\helpers\ArrayHelper::map($columns, 'name', 'name'),
                    [
                        'itemOptions' => ['class' => 'form-check-input'],
                        'separator' => '<br>',
                        'item' => function ($index, $label, $name, $checked, $value) {
                            return '<div class="form-check">'
                                . Html::checkbox($name, $checked, [
                                    'value' => $value,
                                    'label' => $label,
                                    'class' => 'form-check-input',
                                    'labelOptions' => ['class' => 'form-check-label']
                                ])
                                . '</div>';
                        }
                    ]
                )->label('Thiết lập các cột trả về của lớp dữ liệu') ?>
            </div>

        </div>
        <?php if (!Yii::$app->request->isAjax) { ?>
            <div class="row form-group pb-3 pt-3">
                <div class="col-lg-12">
                    <a class="btn btn-outline-secondary float-right" href="javascript:window.history.back()">
                        Quay lại
                    </a>
                    <button type="submit" class="btn btn-primary float-right">Lưu</button>
                </div>
            </div>
        <?php } ?>
        <?php ActiveForm::end(); ?>
    </div>
</div>