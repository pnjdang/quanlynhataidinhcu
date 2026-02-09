<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Tạo đợt đăng ký - Bước 4: Gửi mã định danh';
?>

<div class="dot-dangky-step4">
    <?php
    $checkStep2 = \app\modules\quanly\models\DotHodan::find()->where(['dot_id' => $model->id])->exists();
    $checkStep3 = \app\modules\quanly\models\DotNendat::find()->where(['dot_dangky_id' => $model->id])->exists() 
            || \app\modules\quanly\models\DotCanho::find()->where(['dot_dangky_id' => $model->id])->exists();
    ?>
    <div class="row mb-4">
        <div class="col-12">
            <ul class="nav nav-pills nav-fill bg-white p-2 rounded shadow-sm">
                <li class="nav-item"><a class="nav-link" href="<?= Url::to(['update', 'id' => $model->id]) ?>">1. Thông tin chung</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= Url::to(['step2', 'id' => $model->id]) ?>">2. Cập nhật danh sách</a></li>
                <li class="nav-item"><a class="nav-link <?= ($checkStep2) ? '' : 'disabled' ?>" href="<?= ($checkStep2) ? Url::to(['step3', 'id' => $model->id]) : 'javascript:void(0)' ?>">3. Chọn căn hộ/nền đất</a></li>
                <li class="nav-item"><a class="nav-link active fw-bold" href="javascript:void(0)">4. Gửi thông báo</a></li>
            </ul>
        </div>
    </div>

    <div class="block block-themed">
        <div class="block-header">
            <h3 class="block-title">Gửi mã định danh cho người dân</h3>
        </div>
        <div class="block-content" style="min-height: 300px;">
            <p class="text-center text-muted pt-5">Chức năng đang được phát triển...</p>
        </div>
        <div class="block-content block-content-full bg-body-light d-flex justify-content-between">
            <a href="<?= Url::to(['step3', 'id' => $model->id]) ?>" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Quay lại Bước 3</a>
            <a href="<?= Url::to(['view', 'id' => $model->id]) ?>" class="btn btn-success"><i class="fa fa-check"></i> Hoàn thành</a>
        </div>
    </div>
</div>
