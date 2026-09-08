<?php

/** @var yii\web\View $this */
/** @var string $name */
/** @var string $message */
/** @var Exception $exception */

use yii\helpers\Html;

$this->title = $name;
?>
<div class="site-error container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow border-0 text-center">
                <div class="card-body p-4 p-md-5">
                    <div class="mb-3 text-danger">
                        <i class="fa fa-exclamation-circle fa-4x"></i>
                    </div>
                    <h3 class="text-danger fw-bold mb-3"><?= Html::encode($this->title) ?></h3>

                    <div class="alert alert-danger text-start py-2 px-3 mb-4">
                        <i class="fa fa-info-circle me-1"></i> <?= nl2br(Html::encode($message)) ?>
                    </div>

                    <p class="text-muted mb-2">
                        Máy chủ hiện đang gặp sự cố gián đoạn hoặc quá tải khi xử lý yêu cầu này.
                    </p>
                    <p class="text-muted mb-4 fs-sm">
                        Vui lòng thử lại sau vài phút hoặc chọn định dạng **CSV** khi xuất file dữ liệu lớn.
                    </p>

                    <div class="d-flex justify-content-center gap-2">
                        <a href="javascript:history.back()" class="btn btn-outline-secondary btn-sm">
                            <i class="fa fa-arrow-left me-1"></i> Quay lại
                        </a>
                        <a href="<?= Yii::$app->homeUrl ?>" class="btn btn-primary btn-sm">
                            <i class="fa fa-home me-1"></i> Trang chủ
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
