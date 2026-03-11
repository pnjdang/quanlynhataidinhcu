<?php

use yii\helpers\Html;
use kartik\form\ActiveForm;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\DotDangky */

$this->title = 'Tạo đợt đăng ký - Bước 1: Thông tin chung';
?>
<div class="dot-dangky-create">
    <!-- Stepper -->
    <div class="row mb-4">
        <div class="col-12">
            <ul class="nav nav-pills nav-fill bg-white p-2 rounded shadow-sm">
                <li class="nav-item"><a class="nav-link active fw-bold" href="javascript:void(0)">1. Nhập thông tin đợt</a></li>
                <li class="nav-item"><a class="nav-link disabled" href="javascript:void(0)">2. Nhập danh sách hộ dân</a></li>
                <li class="nav-item"><a class="nav-link disabled" href="javascript:void(0)">3. Chọn căn hộ/nền đất</a></li>
                <li class="nav-item"><a class="nav-link disabled" href="javascript:void(0)">4. Tạo Mã định danh</a></li>
            </ul>
        </div>
    </div>

    <?= $this->render('_form', [
        'model' => $model,
        'existingFiles' => $existingFiles,
    ]) ?>
</div>
