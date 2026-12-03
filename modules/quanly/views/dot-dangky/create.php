<?php

use yii\helpers\Html;
use kartik\form\ActiveForm;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\DotDangky */

$fromCtx = Yii::$app->request->get('from') ?: Yii::$app->session->get('dot_dangky_return_ctx', '');
$fromPhuongXa = ($fromCtx === 'phuongxa');
$backUrl = $fromPhuongXa ? ['/phuongxa/duan-dtc/index'] : ['/quanly/dot-dangky/index'];
$backLabel = $fromPhuongXa ? 'Dự án & Đợt đăng ký TĐC' : 'Đợt đăng ký';

$this->title = 'Tạo đợt đăng ký - Bước 1: Thông tin chung';
$this->params['breadcrumbs'][] = ['label' => $backLabel, 'url' => $backUrl];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="dot-dangky-create">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="small text-muted"></span>
        <?= Html::a('<i class="fa fa-arrow-left me-1"></i> Quay lại ' . $backLabel, $backUrl, ['class' => 'btn btn-outline-secondary btn-sm']) ?>
    </div>
    <!-- Stepper -->
    <div class="row mb-4">
        <div class="col-12">
            <ul class="nav nav-pills nav-fill bg-white p-2 rounded shadow-sm">
                <li class="nav-item"><a class="nav-link active fw-bold" href="javascript:void(0)">1. Nhập thông tin đợt</a></li>
                <li class="nav-item"><a class="nav-link disabled" href="javascript:void(0)">2. Chọn căn hộ/nền đất</a></li>
                <li class="nav-item"><a class="nav-link disabled" href="javascript:void(0)">3. Bốc thăm căn hộ/nền đất</a></li>
            </ul>
        </div>
    </div>

    <?= $this->render('_form', [
        'model' => $model,
        'existingFiles' => $existingFiles,
    ]) ?>
</div>
