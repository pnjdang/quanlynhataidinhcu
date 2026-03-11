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

    <?= $this->render('_form', [
        'model' => $model,
        'existingFiles' => $existingFiles,
    ]) ?>
</div>
