<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Tạo đợt đăng ký - Bước 3: Chọn căn hộ/nền đất';
?>

<div class="dot-dangky-step3">
    <div class="row mb-4">
        <div class="col-12">
            <ul class="nav nav-pills nav-fill bg-white p-2 rounded shadow-sm">
                <li class="nav-item"><a class="nav-link disabled" href="javascript:void(0)">1. Tạo đợt đăng ký</a></li>
                <li class="nav-item"><a class="nav-link disabled" href="javascript:void(0)">2. Cập nhật danh sách</a></li>
                <li class="nav-item"><a class="nav-link active fw-bold" href="javascript:void(0)">3. Chọn căn hộ/nền đất</a></li>
                <li class="nav-item"><a class="nav-link disabled" href="javascript:void(0)">4. Gửi thông báo</a></li>
            </ul>
        </div>
    </div>

    <div class="block block-themed">
        <div class="block-header">
            <h3 class="block-title">Chọn danh sách căn hộ/nền đất cho hộ dân</h3>
        </div>
        <div class="block-content" style="min-height: 300px;">
            <p class="text-center text-muted pt-5">Chức năng đang được phát triển...</p>
        </div>
        <div class="block-content block-content-full bg-body-light d-flex justify-content-between">
            <a href="<?= Url::to(['step2', 'id' => $model->id]) ?>" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Quay lại Bước 2</a>
            <a href="<?= Url::to(['step4', 'id' => $model->id]) ?>" class="btn btn-primary">Qua Bước 4 <i class="fa fa-arrow-right"></i></a>
        </div>
    </div>
</div>
