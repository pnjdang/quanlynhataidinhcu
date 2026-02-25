<?php

use yii\helpers\Html;
use kartik\form\ActiveForm;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\DotDangky */

$this->title = 'Bước 1: Nhập thông tin đợt ' . $model->ten;
$this->params['breadcrumbs'][] = ['label' => 'Danh sách đợt đăng ký', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->ten, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = $this->title;   
?>
<div class="dot-dangky-update">
    <?php
    $checkStep2 = \app\modules\quanly\models\DotHodan::find()->where(['dot_id' => $model->id])->exists();
    $checkStep3 = \app\modules\quanly\models\DotNendat::find()->where(['dot_id' => $model->id])->exists() 
            || \app\modules\quanly\models\DotCanho::find()->where(['dot_id' => $model->id])->exists();
    ?>
    <!-- Stepper -->
    <div class="row mb-4">
        <div class="col-12">
            <ul class="nav nav-pills nav-fill bg-white p-2 rounded shadow-sm">
                <li class="nav-item"><a class="nav-link active fw-bold" href="<?= Url::to(['update', 'id' => $model->id]) ?>">1. Nhập thông tin đợt</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= Url::to(['step2', 'id' => $model->id]) ?>">2. Nhập danh sách hộ dân</a></li>
                <li class="nav-item"><a class="nav-link <?= ($checkStep2) ? '' : 'disabled' ?>" href="<?= ($checkStep2) ? Url::to(['step3', 'id' => $model->id]) : 'javascript:void(0)' ?>">3. Chọn căn hộ/nền đất</a></li>
                <li class="nav-item"><a class="nav-link <?= ($checkStep3) ? '' : 'disabled' ?>" href="<?= ($checkStep3) ? Url::to(['step4', 'id' => $model->id]) : 'javascript:void(0)' ?>">4. Tạo Mã định danh</a></li>
            </ul>
        </div>
    </div>

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>
    <div class="block block-themed">
        <div class="block-header">
            <h5 class="mb-0">Thông tin đợt đăng ký</h5>
        </div>
        <div class="block-content">
            <?php if ($model->duan_id): ?>
                <div class="alert alert-info mb-3">
                    <h6 class="alert-heading fw-bold mb-1">Thông tin dự án</h6>
                    <p class="mb-0">
                        <strong>Tên dự án:</strong> <?= Html::encode($model->duanDtc->ten) ?><br>
                        <strong>Mã dự án:</strong> <?= Html::encode($model->duanDtc->ma) ?><br>
                        <strong>Chủ đầu tư:</strong> <?= Html::encode($model->duanDtc->chudautu) ?>
                    </p>
                </div>
            <?php endif; ?>
            
            <div class="row mb-3">
                <div class="col-md-9 col-sm-12">
                    <?= $form->field($model, 'ten')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-3 col-sm-12">
                    <?= $form->field($model, 'thoihan')->textInput(['type' => 'date']) ?>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Tài liệu đính kèm</label>
                    <?= Html::fileInput('tai_lieu[]', null, ['class' => 'form-control', 'multiple' => true]) ?>
                    <?php if ($model->tai_lieu): ?>
                        <div class="mt-2 text-muted small">
                            Hiện tại: <?= $model->tai_lieu ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="row mb-3 mt-3">
                <div class="col-lg-12 text-end">
                    <?= Html::submitButton("Lưu thay đổi", ['class' => 'btn btn-primary']) ?>
                </div>
            </div>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>
