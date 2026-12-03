<?php

use yii\helpers\Html;
use kartik\form\ActiveForm;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\DotDangky */

$backUrl = method_exists($this->context, 'getBackListUrl') ? $this->context->getBackListUrl() : ['index'];
$backLabel = method_exists($this->context, 'getBackListLabel') ? $this->context->getBackListLabel() : 'Danh sách đợt đăng ký';
$ctxParams = method_exists($this->context, 'withContextParams') ? $this->context->withContextParams(['id' => $model->id]) : ['id' => $model->id];

$this->title = 'Bước 1: Nhập thông tin đợt ' . $model->ten;
$this->params['breadcrumbs'][] = ['label' => $backLabel, 'url' => $backUrl];
$this->params['breadcrumbs'][] = ['label' => $model->ten, 'url' => array_merge(['view'], $ctxParams)];
$this->params['breadcrumbs'][] = $this->title;   
?>
<div class="dot-dangky-update">
    <?php
    $checkStep2 = \app\modules\quanly\models\DotNendat::find()->where(['dot_id' => $model->id])->exists() 
            || \app\modules\quanly\models\DotCanho::find()->where(['dot_id' => $model->id])->exists();
    ?>
    <!-- Stepper -->
    <div class="row mb-4">
        <div class="col-12">
            <ul class="nav nav-pills nav-fill bg-white p-2 rounded shadow-sm">
                <li class="nav-item"><a class="nav-link active fw-bold" href="<?= Url::to(array_merge(['update'], $ctxParams)) ?>">1. Nhập thông tin đợt</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= Url::to(array_merge(['select-ccktdc'], $ctxParams)) ?>">2. Chọn căn hộ/nền đất</a></li>
                <li class="nav-item"><a class="nav-link <?= ($checkStep2) ? '' : 'disabled' ?>" href="<?= ($checkStep2) ? Url::to(array_merge(['select-boctham'], $ctxParams)) : 'javascript:void(0)' ?>">3. Bốc thăm &amp; Ban hành QĐ</a></li>
            </ul>
        </div>
    </div>

    <?= $this->render('_form', [
        'model' => $model,
        'existingFiles' => $existingFiles,
    ]) ?>
</div>
