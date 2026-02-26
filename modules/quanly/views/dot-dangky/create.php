<?php

use yii\helpers\Html;
use kartik\form\ActiveForm;


/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\DotDangky */

$this->title = 'Tạo đợt đăng ký - Bước 1: Thông tin chung';
?>
<div class="dot-dangky-create">
    <!-- Stepper -->
    <div class="row mb-4">
        <div class="col-12">
            <ul class="nav nav-pills nav-fill bg-white p-2 rounded shadow-sm">
                <li class="nav-item"><a class="nav-link active fw-bold" href="javascript:void(0)">1. Tạo đợt đăng ký</a></li>
                <li class="nav-item"><a class="nav-link disabled" href="javascript:void(0)">2. Cập nhật danh sách</a></li>
                <li class="nav-item"><a class="nav-link disabled" href="javascript:void(0)">3. Chọn căn hộ/nền đất</a></li>
                <li class="nav-item"><a class="nav-link disabled" href="javascript:void(0)">4. Gửi thông báo</a></li>
            </ul>
        </div>
    </div>

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>
    <div class="block block-themed">
        <div class="block-header">
            <h5 class="mb-0">Thông tin đợt đăng ký</h5>
        </div>
        <div class="block-content">
            <?php if (isset($duan) && $duan): ?>
                <?= Html::activeHiddenInput($model, 'duan_id', ['value' => $duan->id]) ?>
                <div class="alert alert-info mb-3">
                    <h6 class="alert-heading fw-bold mb-1">Thông tin dự án</h6>
                    <p class="mb-0">
                        <strong>Tên dự án:</strong> <?= Html::encode($duan->ten) ?><br>
                        <strong>Mã dự án:</strong> <?= Html::encode($duan->ma) ?><br>
                        <strong>Chủ đầu tư:</strong> <?= Html::encode($duan->chudautu) ?><br>
                        <strong>Các phường/xã bị ảnh hưởng:</strong> <?= Html::encode(implode(', ', \yii\helpers\ArrayHelper::getColumn($duan->phuongxas, 'ten'))) ?>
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
                </div>
            </div>
            <div class="row mb-3 mt-3">
                <div class="col-lg-12 text-end">
                    <?= Html::submitButton("Tiếp tục <i class='fa fa-arrow-right'></i>", ['class' => 'btn btn-primary']) ?>
                </div>
            </div>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>
