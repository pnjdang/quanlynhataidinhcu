<?php

use yii\helpers\ArrayHelper;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use kartik\widgets\DatePicker;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\danhmuc\models\Parameter */
/* @var $form yii\widgets\ActiveForm */

$requestedAction = Yii::$app->requestedAction;
$this->title = implode(' ', [$const['label'][$requestedAction->id], $const['title']]);
$this->params['breadcrumbs'][] = ['label' => implode(' ', [$const['label']['index'], $const['title']]), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
$sourceFields = ['geom' => 'geom', 'maso' => 'Mã số', 'ten' => 'Tên'];
$targetFields = ['geometry' => 'geometry', 'code' => 'Code', 'ten' => 'Tên'];
?>

<div class="block block-themed">
    <div class="block-header">
        <h3 class="block-title"><?= $this->title ?></h3>
    </div>
    <div class="block-content">
        <?php $form = ActiveForm::begin(); ?>
        <div class="row">
            <div class="col-lg-3">
                <?= $form->field($model, 'url')->textInput(['maxlength' => 255]) ?>
            </div>
            <div class="col-lg-3">
                <?= $form->field($model, 'username')->textInput(['maxlength' => 255]) ?>
            </div>
            <div class="col-lg-3">
                <?= $form->field($model, 'password')->textInput(['maxlength' => 255, 'type' => 'password']) ?>
            </div>
            <div class="col-lg-3">
                <?= $form->field($model, 'method')->widget(Select2::class, [
                    'data' => [
                        'GET' => 'GET',
                        'POST' => 'POST',
                        'PUT' => 'PUT',
                        'PATCH' => 'PATCH',
                        'DELETE' => 'DELETE',
                    ],
                    'options' => [
                        'id' => 'http-method',
                        'placeholder' => 'Chọn kiểu dịch vụ',
                    ],
                    'pluginOptions' => [
                        'allowClear' => true,
                    ],
                ]) ?>
            </div>
            <div class="col-lg-3">
                <?= $form->field($model, 'path')->textInput(['maxlength' => 255]) ?>
            </div>
            <div class="col-lg-3">
                <?= $form->field($model, 'dulieu_nguon')->widget(Select2::class, [
                    'data' => ArrayHelper::map($categories['lopdulieu'], 'id', 'ten'),
                    'options' => ['id' => 'dulieu_nguon', 'prompt' => 'Dữ liệu nguồn'],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ]) ?>
            </div>
            <div class="col-lg-3">
                <?= $form->field($model, 'dulieu_dich')->widget(Select2::class, [
                    'data' => ArrayHelper::map($categories['lopdulieu'], 'id', 'ten'),
                    'options' => ['id' => 'dulieu_dich', 'prompt' => 'Dữ liệu đích'],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ]) ?>
            </div>
            <div class="col-lg-3">
                <?= $form->field($model, 'schedule_time')->widget(DatePicker::class, [
                    'options' => ['placeholder' => 'Chọn ngày'],
                    'pluginOptions' => [
                        'autoclose' => true,
                        'format' => 'yyyy-mm-dd',
                    ]
                ]) ?>
            </div>
            <div class="col-lg-12 mt-3">
                <label>Bảng ánh xạ trường dữ liệu</label>
                <table class="table table-bordered" id="mapping-table">
                    <thead>
                        <tr>
                            <th>Trường dữ liệu nguồn</th>
                            <th>Trường dữ liệu đích</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sourceFields = $sourceFields ?? [];
                        $targetFields = $targetFields ?? [];
                        $mappings = $model->mapping_fields ?? [];

                        foreach ($sourceFields as $sKey => $sLabel): ?>
                            <tr>
                                <td><?= $sLabel ?></td>
                                <td>
                                    <?= Select2::widget([
                                        'name' => "Parameter[mapping_fields][$sKey]",
                                        'value' => $mappings[$sKey] ?? null,
                                        'data' => $targetFields,
                                        'options' => ['placeholder' => 'Chọn trường đích...'],
                                        'pluginOptions' => ['allowClear' => true],
                                    ]) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php if (!Yii::$app->request->isAjax) { ?>
            <div class="row form-group pt-3 pb-3">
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