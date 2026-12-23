<?php

/** @var yii\web\View $this */
/** @var string $name */
/** @var string $message */
/** @var Exception $exception */

use yii\helpers\Html;
use yii\web\HttpException;

$statusCode = ($exception instanceof HttpException) ? (int) $exception->statusCode : 500;
$errorCode = $exception ? (int) $exception->getCode() : 0;

if ($statusCode === 404) {
    $displayTitle = 'Không tìm thấy trang (404)';
    $iconClass = 'fa-map-signs text-warning';
    $alertClass = 'alert-warning';
    $descMain = 'Đường dẫn hoặc dữ liệu bạn đang truy cập không tồn tại, đã bị di chuyển hoặc đã bị xóa.';
    $descHint = 'Vui lòng kiểm tra lại đường dẫn hoặc quay về Trang chủ để tiếp tục thao tác.';
} elseif ($statusCode === 403) {
    $displayTitle = 'Không có quyền truy cập (403)';
    $iconClass = 'fa-lock text-warning';
    $alertClass = 'alert-warning';
    $descMain = 'Tài khoản hiện tại chưa được cấp quyền truy cập trang hoặc thực hiện thao tác này.';
    $descHint = 'Nếu bạn cần sử dụng chức năng này, vui lòng liên hệ Quản trị viên để được cấp quyền.';
} elseif ($statusCode === 400) {
    $displayTitle = 'Yêu cầu không hợp lệ (400)';
    $iconClass = 'fa-exclamation-triangle text-warning';
    $alertClass = 'alert-warning';
    $descMain = 'Dữ liệu gửi lên không hợp lệ hoặc phiên làm việc đã hết hạn.';
    $descHint = 'Vui lòng tải lại trang và thực hiện lại thao tác.';
} else {
    $codeSuffix = $errorCode > 0 ? " (#{$errorCode})" : '';
    $displayTitle = 'Đã xảy ra sự cố hệ thống' . $codeSuffix;
    $iconClass = 'fa-exclamation-circle text-danger';
    $alertClass = 'alert-danger';
    $descMain = 'Hệ thống gặp lỗi kỹ thuật trong quá trình xử lý yêu cầu này.';
    $descHint = 'Vui lòng thử quay lại Trang chủ và thao tác lại. Nếu lỗi vẫn lặp lại, vui lòng báo cho quản trị viên kèm thời điểm phát sinh (chi tiết đã được ghi nhận trong nhật ký hệ thống).';
}

$this->title = $displayTitle;
?>
<div class="site-error container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow border-0 text-center">
                <div class="card-body p-4 p-md-5">
                    <div class="mb-3">
                        <i class="fa <?= $iconClass ?> fa-4x"></i>
                    </div>
                    <h3 class="fw-bold mb-3 <?= $statusCode >= 500 ? 'text-danger' : 'text-dark' ?>">
                        <?= Html::encode($displayTitle) ?>
                    </h3>

                    <?php if (!empty($message)): ?>
                        <div class="alert <?= $alertClass ?> text-start py-2 px-3 mb-4">
                            <i class="fa fa-info-circle me-1"></i> <?= nl2br(Html::encode($message)) ?>
                        </div>
                    <?php endif; ?>

                    <p class="text-muted mb-2">
                        <?= Html::encode($descMain) ?>
                    </p>
                    <p class="text-muted mb-4 fs-sm">
                        <?= Html::encode($descHint) ?>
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
