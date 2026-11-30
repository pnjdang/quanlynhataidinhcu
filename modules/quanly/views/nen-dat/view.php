<?php

use yii\helpers\Html;
use yii\helpers\Url;
use app\assets\LeafletAsset;
use app\modules\services\AuthService;
use app\modules\commons\models\SysFiles;
use app\modules\quanly\models\NenDat;
use kartik\date\DatePicker;

LeafletAsset::register($this);

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\NenDat */

$requestedAction = Yii::$app->requestedAction;
$controller = $requestedAction->controller;
$label = $controller->label;

$this->title = $label[$requestedAction->id] . ' ' . $controller->title;
$this->params['breadcrumbs'][] = ['label' => $label['index'] . ' ' . $controller->title, 'url' => Url::to(['index'])];
$this->params['breadcrumbs'][] = $this->title;

$images = SysFiles::find()->where([
    'object_id' => $model->id,
    'object_type' => NenDat::class,
    'group_code' => 'NEN_DAT_HINHANH'
])->all();

$docFiles = SysFiles::find()->where([
    'object_id' => $model->id,
    'object_type' => NenDat::class,
    'group_code' => 'NEN_DAT_TAILIEU'
])->all();

$isDacBiet = ($model->trangthai_dacbiet === true || $model->trangthai_dacbiet === 't' || $model->trangthai_dacbiet == 1 || $model->trangthai_dacbiet === '1');
$isBocTham = ($model->trangthai_boctham === true || $model->trangthai_boctham === 't' || $model->trangthai_boctham == 1 || $model->trangthai_boctham === '1');
$isDaTiepNhan = ($model->da_tiepnhan === true || $model->da_tiepnhan === 't' || $model->da_tiepnhan == 1 || $model->da_tiepnhan === '1' || !empty($model->ngay_tiepnhan));
$isQdKhongSuDung = ($model->qd_khong_sudung === true || $model->qd_khong_sudung === 't' || $model->qd_khong_sudung == 1 || $model->qd_khong_sudung === '1');
$qdHuyFiles = $model->getQdHuyFiles();
?>
<style>
    .view-label {
        font-weight: 600;
        margin-bottom: 5px;
        color: #555;
    }
    .view-value {
        margin-bottom: 15px;
        padding: 8px 12px;
        background: #f9f9f9;
        border: 1px solid #eee;
        border-radius: 4px;
        min-height: 38px;
    }
    .datepicker-dropdown {
        z-index: 1080 !important;
    }
</style>

<div class="row">
    <div class="col-lg-12">
        <div class="block block-themed <?= $isDacBiet ? 'border border-warning' : '' ?>">
            <div class="block-header <?= $isDacBiet ? 'bg-warning bg-opacity-25 text-dark' : '' ?>">
                <h3 class="block-title <?= $isDacBiet ? 'text-dark fw-bold' : '' ?>">
                    Thông tin chi tiết: <?= Html::encode($model->nd_madinhdanh ?: $model->sohieu_can ?: $model->id) ?>
                    <?php if ($isDacBiet): ?>
                        <span class="badge bg-warning text-dark border ms-2 fs-6"><i class="fa fa-star me-1 text-danger"></i>Trường hợp đặc biệt</span>
                    <?php endif; ?>
                </h3>
                <div class="block-options">
                    <?= Html::a('<i class="fa fa-history me-1"></i> Lịch sử thay đổi', ['/version/index', 'table' => $model::tableName(), 'id' => $model->id], ['class' => 'btn btn-sm btn-alt-info']) ?>
                </div>
            </div>
            <div class="block-content">

                <?php if ($isDacBiet): ?>
                    <div class="alert alert-warning border-start border-warning border-4 shadow-sm mb-4 d-flex align-items-center">
                        <div class="me-3 fs-3 text-warning">
                            <i class="fa fa-star"></i>
                        </div>
                        <div>
                            <h6 class="alert-heading mb-1 fw-bold text-dark"><i class="fa fa-exclamation-triangle text-warning me-1"></i> Nền đất thuộc trường hợp ĐẶC BIỆT</h6>
                            <p class="mb-0 text-muted small">Nền đất này đã được chọn phục vụ cho dự án tái định cư đặc biệt.</p>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($isQdKhongSuDung): ?>
                    <div class="alert alert-danger border-start border-danger border-4 shadow-sm mb-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                            <div>
                                <h6 class="alert-heading fw-bold text-danger mb-1">
                                    <i class="fa fa-ban me-1"></i> ĐÃ CÓ QUYẾT ĐỊNH BỐ TRÍ TĐC NHƯNG KHÔNG SỬ DỤNG NỮA (CHỜ HOÀN TRẢ QUỸ)
                                </h6>
                                <p class="mb-1 small">
                                    <strong>Số QĐ/VB hủy bố trí:</strong> <?= Html::encode($model->so_qd_huy_botri) ?>
                                    <?php if ($model->ngay_qd_huy_botri): ?>
                                        | <strong>Ngày:</strong> <?= Yii::$app->formatter->asDate($model->ngay_qd_huy_botri, 'php:d/m/Y') ?>
                                    <?php endif; ?>
                                </p>
                                <?php if (!empty($model->lydo_huy_botri)): ?>
                                    <p class="mb-2 small"><strong>Lý do:</strong> <?= Html::encode($model->lydo_huy_botri) ?></p>
                                <?php endif; ?>
                                <?php if (!empty($qdHuyFiles)): ?>
                                    <div class="small">
                                        <strong>Tệp QĐ/Văn bản đính kèm:</strong>
                                        <?php foreach ($qdHuyFiles as $qf): ?>
                                            <?= Html::a('<i class="fa fa-file-pdf me-1"></i>' . Html::encode($qf->file_name), ['download-file', 'id' => $qf->id], ['target' => '_blank', 'class' => 'badge bg-white text-danger border border-danger text-decoration-none me-1']) ?>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <?php if (AuthService::canResetChuaBoTri($model)): ?>
                                <div>
                                    <?= Html::beginForm(['chuyen-chua-botri', 'id' => $model->id], 'post', [
                                        'onsubmit' => "return confirm('Xác nhận chuyển Nền đất này về trạng thái CHƯA BỐ TRÍ và tự động giải phóng khỏi Đợt đăng ký / Bốc thăm cũ?');"
                                    ]) ?>
                                    <button type="submit" class="btn btn-danger fw-bold shadow-sm">
                                        <i class="fa fa-undo me-1"></i> Xác nhận chuyển về Chưa bố trí
                                    </button>
                                    <?= Html::endForm() ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php elseif ((int) $model->tiendo_id === 3 && AuthService::canMarkQdKhongSuDung($model)): ?>
                    <div class="alert alert-light border border-warning d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                        <div class="small text-dark">
                            <i class="fa fa-info-circle text-warning me-1"></i>
                            Trường hợp nền đất đã có Quyết định bố trí TĐC nhưng không tiếp tục sử dụng, UBND P-X đánh dấu và đính kèm văn bản hủy tại đây để chuyển về đơn vị quản lý xác nhận hoàn trả.
                        </div>
                        <button type="button" class="btn btn-outline-danger btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#huyQdBotriModal">
                            <i class="fa fa-ban me-1"></i> Đánh dấu QĐ bố trí không sử dụng nữa
                        </button>
                    </div>
                <?php elseif (!empty($model->so_qd_huy_botri)): ?>
                    <div class="alert alert-secondary py-2 px-3 mb-4 small">
                        <i class="fa fa-history me-1"></i>
                        <strong>Ghi nhận trước đây:</strong> Đã từng hủy QĐ bố trí theo VB số <strong><?= Html::encode($model->so_qd_huy_botri) ?></strong>
                        <?php foreach ($qdHuyFiles as $qf): ?>
                            — <?= Html::a(Html::encode($qf->file_name), ['download-file', 'id' => $qf->id], ['target' => '_blank', 'class' => 'text-decoration-underline']) ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <!-- Card 1: Thông tin cơ bản & Vị trí -->
                <div class="card mb-4 border">
                    <div class="card-header bg-light py-2">
                        <h6 class="mb-0 fw-bold text-primary"><i class="fa fa-info-circle me-1"></i> 1. Thông tin cơ bản & Vị trí</h6>
                    </div>
                    <div class="card-body">
                        <!-- Bản đồ Leaflet -->
                        <div id="map" style="width:100%;height:300px;margin-bottom:20px;border:1px solid #ccc;"></div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="view-label"><?= $model->getAttributeLabel('lat') ?></div>
                                <div class="view-value" id="view-lat"><?= Html::encode($model->lat) ?></div>
                            </div>
                            <div class="col-md-6">
                                <div class="view-label"><?= $model->getAttributeLabel('long') ?></div>
                                <div class="view-value" id="view-long"><?= Html::encode($model->long) ?></div>
                            </div>
                        </div>

                        <hr>

                        <div class="row mb-3">
                            <div class="col-lg-6">
                                <div class="view-label"><?= $model->getAttributeLabel('khu_tdc_id') ?></div>
                                <div class="view-value"><?= Html::encode($model->khuTdc ? ($model->khuTdc->ten_khu . ($model->khuTdc->phuongxa ? ' (' . $model->khuTdc->phuongxa->ten . ')' : '')) : '') ?></div>
                            </div>
                            <div class="col-lg-3">
                                <div class="view-label"><?= $model->getAttributeLabel('nd_madinhdanh') ?></div>
                                <div class="view-value"><?= Html::encode($model->nd_madinhdanh) ?></div>
                            </div>
                            <div class="col-lg-3">
                                <div class="view-label"><?= $model->getAttributeLabel('sohieu_can') ?></div>
                                <div class="view-value"><?= Html::encode($model->sohieu_can) ?></div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-3">
                                <div class="view-label"><?= $model->getAttributeLabel('trangthai_dacbiet') ?></div>
                                <div class="view-value">
                                    <?= $isDacBiet 
                                        ? '<span class="badge bg-warning text-dark px-2 py-1"><i class="fa fa-star me-1"></i>Có (Trường hợp đặc biệt)</span>' 
                                        : '<span class="badge bg-light text-muted border px-2 py-1">Không</span>' ?>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="view-label"><?= $model->getAttributeLabel('trangthaiphaply_id') ?></div>
                                <div class="view-value"><?= Html::encode($model->trangthaiphaply ? $model->trangthaiphaply->ten : '') ?></div>
                            </div>
                            <div class="col-md-3">
                                <div class="view-label"><?= $model->getAttributeLabel('tiendo_id') ?></div>
                                <div class="view-value"><?= Html::encode(isset($model->tiendo) ? $model->tiendo->ten : '') ?></div>
                            </div>
                            <div class="col-md-3">
                                <div class="view-label"><?= $model->getAttributeLabel('trangthai_boctham') ?></div>
                                <div class="view-value">
                                    <?= $isBocTham 
                                        ? '<span class="badge bg-success px-2 py-1"><i class="fa fa-check-circle me-1"></i>Đã bốc thăm</span>' 
                                        : '<span class="badge bg-secondary px-2 py-1"><i class="fa fa-clock me-1"></i>Chưa bốc thăm</span>' ?>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="view-label"><?= $model->getAttributeLabel('diachi') ?></div>
                                <div class="view-value"><?= Html::encode($model->diachi) ?></div>
                            </div>
                        </div>

                        <div class="row">                   
                            <div class="col-md-3">
                                <div class="view-label"><?= $model->getAttributeLabel('dientich') ?></div>
                                <div class="view-value"><?= Html::encode($model->dientich) ? Html::encode($model->dientich) . ' m²' : '' ?></div>
                            </div>
                            <div class="col-md-3">
                                <div class="view-label"><?= $model->getAttributeLabel('dai') ?></div>
                                <div class="view-value"><?= Html::encode($model->dai) ? Html::encode($model->dai) . ' m' : '' ?></div>
                            </div>
                            <div class="col-md-3">
                                <div class="view-label"><?= $model->getAttributeLabel('rong') ?></div>
                                <div class="view-value"><?= Html::encode($model->rong) ? Html::encode($model->rong) . ' m' : '' ?></div>
                            </div>
                            <div class="col-md-3">
                                <div class="view-label"><?= $model->getAttributeLabel('quyetdinh') ?></div>
                                <div class="view-value"><?= Html::encode($model->quyetdinh) ?></div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="view-label"><?= $model->getAttributeLabel('da_tiepnhan') ?></div>
                                <div class="view-value">
                                    <?= $isDaTiepNhan
                                        ? '<span class="badge bg-success px-2 py-1"><i class="fa fa-check-circle me-1"></i>Đã tiếp nhận</span>'
                                        : '<span class="badge bg-warning text-dark px-2 py-1"><i class="fa fa-clock me-1"></i>Chưa tiếp nhận</span>' ?>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="view-label"><?= $model->getAttributeLabel('ngay_tiepnhan') ?></div>
                                <div class="view-value"><?= $model->ngay_tiepnhan ? Yii::$app->formatter->asDate($model->ngay_tiepnhan, 'php:d/m/Y') : '' ?></div>
                            </div>
                            <div class="col-md-3">
                                <div class="view-label"><?= $model->getAttributeLabel('ngay_bangiao') ?></div>
                                <div class="view-value"><?= $model->ngay_bangiao ? Yii::$app->formatter->asDate($model->ngay_bangiao, 'php:d/m/Y') : '' ?></div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="view-label"><?= $model->getAttributeLabel('giatri_hd') ?></div>
                                <div class="view-value"><?= is_numeric($model->giatri_hd) ? number_format($model->giatri_hd, 0, ',', '.') . ' đ' : Html::encode($model->giatri_hd) ?></div>
                            </div>
                            <div class="col-md-4">
                                <div class="view-label"><?= $model->getAttributeLabel('d_sotien_thu') ?></div>
                                <div class="view-value"><?= is_numeric($model->d_sotien_thu) ? number_format($model->d_sotien_thu, 0, ',', '.') . ' đ' : Html::encode($model->d_sotien_thu) ?></div>
                            </div>
                            <div class="col-md-4">
                                <div class="view-label"><?= $model->getAttributeLabel('d_sotien_conlai') ?></div>
                                <div class="view-value"><?= is_numeric($model->d_sotien_conlai) ? number_format($model->d_sotien_conlai, 0, ',', '.') . ' đ' : Html::encode($model->d_sotien_conlai) ?></div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="view-label"><?= $model->getAttributeLabel('dv_quanly') ?></div>
                                <div class="view-value"><?= Html::encode($model->dv_quanly) ?></div>
                            </div>
                            <div class="col-md-3">
                                <div class="view-label"><?= $model->getAttributeLabel('dv_bangiao') ?></div>
                                <div class="view-value"><?= Html::encode($model->dv_bangiao) ?></div>
                            </div>
                            <div class="col-md-3">
                                <div class="view-label"><?= $model->getAttributeLabel('phap_ly_giao_quan_ly') ?></div>
                                <div class="view-value"><?= Html::encode($model->phap_ly_giao_quan_ly) ?></div>
                            </div>
                            <div class="col-md-3">
                                <div class="view-label"><?= $model->getAttributeLabel('don_vi_duoc_giao_quan_ly') ?></div>
                                <div class="view-value"><?= Html::encode($model->don_vi_duoc_giao_quan_ly) ?></div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="view-label"><?= $model->getAttributeLabel('ghichu') ?></div>
                                <div class="view-value" style="min-height:60px;"><?= nl2br(Html::encode($model->ghichu)) ?></div>
                            </div>
                        </div>

                        <?php if (!empty($images)): ?>
                        <hr>
                        <h6 class="fw-bold text-primary mb-3"><i class="fa fa-images me-1"></i> Hình ảnh đính kèm</h6>
                        <div class="row">
                            <?php foreach ($images as $img): ?>
                                <div class="col-md-2 mb-3">
                                    <a href="javascript:void(0)" class="image-lightbox" data-bs-toggle="modal" data-bs-target="#lightboxModal" data-src="<?= Url::to('@web/' . $img->file_path) ?>">
                                        <?= Html::img(Url::to('@web/' . $img->file_path), ['class' => 'img-thumbnail w-100', 'style' => 'height: 120px; object-fit: cover; cursor: pointer;']) ?>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Lightbox Modal -->
                        <div class="modal fade" id="lightboxModal" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-xl">
                                <div class="modal-content bg-transparent border-0 shadow-none">
                                    <div class="modal-header border-0 pb-0">
                                        <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal" aria-label="Close" style="filter: invert(1) grayscale(100%) brightness(200%);"></button>
                                    </div>
                                    <div class="modal-body text-center pt-0 position-relative">
                                        <button id="lightboxPrev" class="btn btn-outline-light position-absolute top-50 start-0 translate-middle-y border-0" style="margin-left: 10px; font-size: 2rem; z-index: 10; display: none;"><i class="fa fa-angle-left"></i></button>
                                        <img id="lightboxImage" src="" class="img-fluid rounded shadow" style="max-height: 85vh;">
                                        <button id="lightboxNext" class="btn btn-outline-light position-absolute top-50 end-0 translate-middle-y border-0" style="margin-right: 10px; font-size: 2rem; z-index: 10; display: none;"><i class="fa fa-angle-right"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if (!empty($docFiles)): ?>
                        <hr>
                        <h6 class="fw-bold text-primary mb-3"><i class="fa fa-paperclip me-1"></i> Danh sách tài liệu đính kèm</h6>
                        <ul class="list-group">
                            <?php foreach ($docFiles as $doc): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                                    <div>
                                        <i class="fa fa-file-alt text-primary me-2"></i>
                                        <a href="<?= Url::to(['download-file', 'id' => $doc->id]) ?>" target="_blank" class="fw-semibold text-decoration-none">
                                            <?= Html::encode($doc->file_name) ?>
                                        </a>
                                        <small class="text-muted ms-2">(<?= Yii::$app->formatter->asShortSize($doc->file_size ?: 0) ?>)</small>
                                    </div>
                                    <a href="<?= Url::to(['download-file', 'id' => $doc->id]) ?>" class="btn btn-sm btn-outline-primary" target="_blank">
                                        <i class="fa fa-download me-1"></i> Tải về
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Card 2: Quyết định bố trí -->
                <div class="card mb-4 border">
                    <div class="card-header bg-light py-2">
                        <h6 class="mb-0 fw-bold text-primary"><i class="fa fa-file-signature me-1"></i> 2. Quyết định bố trí</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="view-label"><?= $model->getAttributeLabel('ma_qd_botri') ?></div>
                                <div class="view-value"><?= Html::encode($model->ma_qd_botri) ?></div>
                            </div>
                            <div class="col-md-3">
                                <div class="view-label"><?= $model->getAttributeLabel('da_boithuong') ?></div>
                                <div class="view-value"><?= Html::encode($model->da_boithuong) ?></div>
                            </div>
                            <div class="col-md-3">
                                <div class="view-label"><?= $model->getAttributeLabel('hinhthuc_botri') ?></div>
                                <div class="view-value"><?= Html::encode($model->hinhthuc_botri) ?></div>
                            </div>
                            <div class="col-md-3">
                                <div class="view-label"><?= $model->getAttributeLabel('thoihan_sudung') ?></div>
                                <div class="view-value"><?= Html::encode($model->thoihan_sudung) ?></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="view-label"><?= $model->getAttributeLabel('soqd_botri_bandau') ?></div>
                                <div class="view-value"><?= Html::encode($model->soqd_botri_bandau) ?></div>
                            </div>
                            <div class="col-md-4">
                                <div class="view-label"><?= $model->getAttributeLabel('ngayqd_botri_bandau') ?></div>
                                <div class="view-value"><?= $model->ngayqd_botri_bandau ? Yii::$app->formatter->asDate($model->ngayqd_botri_bandau, 'php:d/m/Y') : '' ?></div>
                            </div>
                            <div class="col-md-4">
                                <div class="view-label"><?= $model->getAttributeLabel('noiqd_botri_bandau') ?></div>
                                <div class="view-value"><?= Html::encode($model->noiqd_botri_bandau) ?></div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-12">
                                <div class="view-label">Quyết định bố trí điều chỉnh</div>
                                <?= $this->render('/common/_qd_dieuchinh_table', [
                                    'models' => $model->qdDieuChinhs,
                                    'canEdit' => false,
                                ]) ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="view-label"><?= $model->getAttributeLabel('ngay_hethan_botri') ?></div>
                                <div class="view-value"><?= $model->ngay_hethan_botri ? Yii::$app->formatter->asDate($model->ngay_hethan_botri, 'php:d/m/Y') : '' ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Hợp đồng & Bàn giao -->
                <div class="card mb-4 border">
                    <div class="card-header bg-light py-2">
                        <h6 class="mb-0 fw-bold text-primary"><i class="fa fa-file-contract me-1"></i> 3. Hợp đồng & Bàn giao</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="view-label"><?= $model->getAttributeLabel('so_hd') ?></div>
                                <div class="view-value"><?= Html::encode($model->so_hd) ?></div>
                            </div>
                            <div class="col-md-3">
                                <div class="view-label"><?= $model->getAttributeLabel('ngay_hd') ?></div>
                                <div class="view-value"><?= $model->ngay_hd ? Yii::$app->formatter->asDate($model->ngay_hd, 'php:d/m/Y') : '' ?></div>
                            </div>
                            <div class="col-md-3">
                                <div class="view-label"><?= $model->getAttributeLabel('banve_raso') ?></div>
                                <div class="view-value"><?= ($model->banve_raso == 1 || $model->banve_raso === 't' || $model->banve_raso === true) ? 'Đã nộp' : 'Chưa nộp' ?></div>
                            </div>
                            <div class="col-md-3">
                                <div class="view-label"><?= $model->getAttributeLabel('hd_tragop') ?></div>
                                <div class="view-value"><?= ($model->hd_tragop == 1 || $model->hd_tragop === 't' || $model->hd_tragop === true) ? 'Có' : 'Không' ?></div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="view-label"><?= $model->getAttributeLabel('tong_hd_bandau') ?></div>
                                <div class="view-value"><?= $model->tong_hd_bandau ? number_format($model->tong_hd_bandau, 0, ',', '.') . ' đ' : '' ?></div>
                            </div>
                            <div class="col-md-4">
                                <div class="view-label"><?= $model->getAttributeLabel('tien_hd_landau') ?></div>
                                <div class="view-value"><?= $model->tien_hd_landau ? number_format($model->tien_hd_landau, 0, ',', '.') . ' đ' : '' ?></div>
                            </div>
                            <div class="col-md-4">
                                <div class="view-label"><?= $model->getAttributeLabel('tien_hd_conlai') ?></div>
                                <div class="view-value"><?= $model->tien_hd_conlai ? number_format($model->tien_hd_conlai, 0, ',', '.') . ' đ' : '' ?></div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="view-label"><?= $model->getAttributeLabel('tong_hd_dieuchinh_goc') ?></div>
                                <div class="view-value"><?= $model->tong_hd_dieuchinh_goc ? number_format($model->tong_hd_dieuchinh_goc, 0, ',', '.') . ' đ' : '' ?></div>
                            </div>
                            <div class="col-md-6">
                                <div class="view-label"><?= $model->getAttributeLabel('tong_hd_dieuchinh_lai') ?></div>
                                <div class="view-value"><?= $model->tong_hd_dieuchinh_lai ? number_format($model->tong_hd_dieuchinh_lai, 0, ',', '.') . ' đ' : '' ?></div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="view-label"><?= $model->getAttributeLabel('so_plhd') ?></div>
                                <div class="view-value"><?= Html::encode($model->so_plhd) ?></div>
                            </div>
                            <div class="col-md-4">
                                <div class="view-label"><?= $model->getAttributeLabel('ngay_plhd') ?></div>
                                <div class="view-value"><?= $model->ngay_plhd ? Yii::$app->formatter->asDate($model->ngay_plhd, 'php:d/m/Y') : '' ?></div>
                            </div>
                            <div class="col-md-4">
                                <div class="view-label"><?= $model->getAttributeLabel('so_bbbg') ?></div>
                                <div class="view-value"><?= Html::encode($model->so_bbbg) ?></div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="view-label"><?= $model->getAttributeLabel('ngay_bbbg') ?></div>
                                <div class="view-value"><?= $model->ngay_bbbg ? Yii::$app->formatter->asDate($model->ngay_bbbg, 'php:d/m/Y') : '' ?></div>
                            </div>
                            <div class="col-md-4">
                                <div class="view-label"><?= $model->getAttributeLabel('so_bbtl') ?></div>
                                <div class="view-value"><?= Html::encode($model->so_bbtl) ?></div>
                            </div>
                            <div class="col-md-4">
                                <div class="view-label"><?= $model->getAttributeLabel('ngay_bbtl') ?></div>
                                <div class="view-value"><?= $model->ngay_bbtl ? Yii::$app->formatter->asDate($model->ngay_bbtl, 'php:d/m/Y') : '' ?></div>
                            </div>
                        </div>

                        <div class="row border-top pt-3 mt-3">
                            <div class="col-md-12">
                                <h6 class="text-danger fw-bold"><i class="fa fa-exclamation-triangle me-1"></i> Hợp đồng đã hủy / Thay thế</h6>
                            </div>
                            <div class="col-md-3">
                                <div class="view-label"><?= $model->getAttributeLabel('so_hd_huy') ?></div>
                                <div class="view-value"><?= Html::encode($model->so_hd_huy) ?></div>
                            </div>
                            <div class="col-md-3">
                                <div class="view-label"><?= $model->getAttributeLabel('ngay_hd_huy') ?></div>
                                <div class="view-value"><?= $model->ngay_hd_huy ? Yii::$app->formatter->asDate($model->ngay_hd_huy, 'php:d/m/Y') : '' ?></div>
                            </div>
                            <div class="col-md-3">
                                <div class="view-label"><?= $model->getAttributeLabel('so_bbtl_huy') ?></div>
                                <div class="view-value"><?= Html::encode($model->so_bbtl_huy) ?></div>
                            </div>
                            <div class="col-md-3">
                                <div class="view-label"><?= $model->getAttributeLabel('ngay_bbtl_huy') ?></div>
                                <div class="view-value"><?= $model->ngay_bbtl_huy ? Yii::$app->formatter->asDate($model->ngay_bbtl_huy, 'php:d/m/Y') : '' ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 4: Chủ hộ & Ủy quyền -->
                <div class="card mb-4 border">
                    <div class="card-header bg-light py-2">
                        <h6 class="mb-0 fw-bold text-primary"><i class="fa fa-users me-1"></i> 4. Chủ hộ & Ủy quyền</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <h6 class="fw-bold text-success mb-3"><i class="fa fa-user-shield me-1"></i> Người được Ủy quyền</h6>
                            </div>
                            <div class="col-md-6">
                                <div class="view-label"><?= $model->getAttributeLabel('nguoi_uyquyen') ?></div>
                                <div class="view-value"><?= Html::encode($model->nguoi_uyquyen) ?></div>
                            </div>
                            <div class="col-md-6">
                                <div class="view-label"><?= $model->getAttributeLabel('sdt_uyquyen') ?></div>
                                <div class="view-value"><?= Html::encode($model->sdt_uyquyen) ?></div>
                            </div>
                        </div>

                        <?= $this->render('../common/_chuho_view', ['model' => $model]) ?>
                    </div>
                </div>

                <!-- Card 5: Hồ sơ & Thụ lý -->
                <div class="card mb-4 border">
                    <div class="card-header bg-light py-2">
                        <h6 class="mb-0 fw-bold text-primary"><i class="fa fa-folder-open me-1"></i> 5. Hồ sơ & Thụ lý</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="view-label"><?= $model->getAttributeLabel('cv_thuly') ?></div>
                                <div class="view-value"><?= Html::encode($model->cv_thuly) ?></div>
                            </div>
                            <div class="col-md-4">
                                <div class="view-label"><?= $model->getAttributeLabel('cv_giu_hs') ?></div>
                                <div class="view-value"><?= Html::encode($model->cv_giu_hs) ?></div>
                            </div>
                            <div class="col-md-4">
                                <div class="view-label"><?= $model->getAttributeLabel('tinhtrang_hs') ?></div>
                                <div class="view-value"><?= Html::encode($model->tinhtrang_hs) ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Thông tin dự án lựa chọn & bố trí tái định cư -->
                <?= $this->render('@app/modules/quanly/views/common/_duan_selection_table', [
                    'model' => $model,
                    'type' => 'nendat',
                    'isView' => true,
                ]) ?>

                <!-- Audit info -->
                <div class="row">
                    <div class="col-md-3">
                        <div class="view-label">Người tạo</div>
                        <div class="view-value"><?= Html::encode($model->createdUser ? $model->createdUser->username : $model->created_by) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Ngày tạo</div>
                        <div class="view-value"><?= $model->created_at ? Yii::$app->formatter->asDate($model->created_at, 'php:d/m/Y H:i:s') : '' ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Người sửa</div>
                        <div class="view-value"><?= Html::encode($model->updatedUser ? $model->updatedUser->username : $model->updated_by) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Ngày sửa</div>
                        <div class="view-value"><?= $model->updated_at ? Yii::$app->formatter->asDate($model->updated_at, 'php:d/m/Y H:i:s') : '' ?></div>
                    </div>
                </div>

                <div class="row mb-3 mt-3">
                    <div class="col-lg-12">
                        <?php if (!Yii::$app->request->isAjax){ ?>
                            <?php if (AuthService::canEditNenDatCore($model) || AuthService::canEditNenDatQdBotri($model)): ?>
                                <?= Html::a('<i class="fa fa-pen me-1"></i> Cập nhật', ['update', 'id' => $model->id], ['class' => 'btn btn-primary float-start']) ?>
                            <?php endif; ?>
                            <?= Html::a('<i class="fa fa-history me-1"></i> Lịch sử thay đổi', ['/version/index', 'table' => $model::tableName(), 'id' => $model->id], ['class' => 'btn btn-info text-white float-start ms-2']) ?>
                            <?= Html::a('<i class="fa fa-arrow-left me-1"></i> Quay lại', ['index'], ['class' => 'btn btn-outline-secondary float-end']) ?>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (!$isQdKhongSuDung && (int) $model->tiendo_id === 3 && AuthService::canMarkQdKhongSuDung($model)): ?>
<div class="modal fade" id="huyQdBotriModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <?= Html::beginForm(['huy-qd-botri', 'id' => $model->id], 'post', ['enctype' => 'multipart/form-data']) ?>
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fa fa-ban me-2"></i>Đánh dấu QĐ bố trí không sử dụng nữa</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">Số Quyết định / Văn bản hủy bố trí <span class="text-danger">*</span></label>
                    <input type="text" name="so_qd_huy_botri" class="form-control" required placeholder="Nhập số văn bản / Quyết định...">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Ngày ban hành</label>
                    <?= DatePicker::widget([
                        'name' => 'ngay_qd_huy_botri',
                        'options' => [
                            'id' => 'nendat-huy-qd-ngay-ban-hanh',
                            'placeholder' => 'dd/mm/yyyy',
                            'autocomplete' => 'off',
                        ],
                        'pluginOptions' => [
                            'autoclose' => true,
                            'format' => 'dd/mm/yyyy',
                            'todayHighlight' => true,
                            'container' => '#huyQdBotriModal',
                            'zIndexOffset' => 1060,
                        ],
                    ]) ?>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Lý do không sử dụng</label>
                    <textarea name="lydo_huy_botri" class="form-control" rows="2" placeholder="Nhập lý do chi tiết..."></textarea>
                </div>
                <div class="mb-2">
                    <label class="form-label fw-bold">Tệp đính kèm QĐ/Văn bản hủy <span class="text-danger">*</span></label>
                    <input type="file" name="file_qd_huy[]" class="form-control" multiple required accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.webp,.zip,.rar">
                    <div class="form-text text-muted">Bắt buộc đính kèm tệp để làm cơ sở cho đơn vị quản lý nền đất xác nhận hoàn trả.</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Đóng</button>
                <button type="submit" class="btn btn-danger fw-bold"><i class="fa fa-check me-1"></i> Xác nhận gửi thông báo</button>
            </div>
            <?= Html::endForm() ?>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        var lat = <?= $model->lat ? $model->lat : '10.7769' ?>;
        var long = <?= $model->long ? $model->long : '106.7009' ?>;
        var defaultPos = [lat, long];

        var map = L.map('map').setView(defaultPos, 15);
        L.tileLayer('https://bando.tphcm.gov.vn/service/gisp/tile/HCMGIS/{z}/{x}/{y}', {
            attribution: 'Bản đồ TP.HCM',
            maxZoom: 20
        }).addTo(map);

        <?php if($model->lat && $model->long): ?>
        L.marker(defaultPos).addTo(map)
            .bindPopup("<b><?= Html::encode($model->diachi) ?></b>")
            .openPopup();
        <?php endif; ?>
        setTimeout(function(){ map.invalidateSize(); }, 500);

        let imagesList = [];
        let currentImageIndex = 0;

        document.querySelectorAll('.image-lightbox').forEach((link, index) => {
            imagesList.push(link.getAttribute('data-src'));
            link.addEventListener('click', function(e) {
                e.preventDefault();
                currentImageIndex = index;
                updateLightboxImage();
            });
        });

        function updateLightboxImage() {
            document.getElementById('lightboxImage').src = imagesList[currentImageIndex];
            document.getElementById('lightboxPrev').style.display = currentImageIndex > 0 ? 'block' : 'none';
            document.getElementById('lightboxNext').style.display = currentImageIndex < imagesList.length - 1 ? 'block' : 'none';
        }

        document.getElementById('lightboxPrev')?.addEventListener('click', function() {
            if (currentImageIndex > 0) { currentImageIndex--; updateLightboxImage(); }
        });

        document.getElementById('lightboxNext')?.addEventListener('click', function() {
            if (currentImageIndex < imagesList.length - 1) { currentImageIndex++; updateLightboxImage(); }
        });

        // Bắt sự kiện bàn phím
        document.addEventListener('keydown', function(e) {
            if (document.getElementById('lightboxModal').classList.contains('show')) {
                if (e.key === 'ArrowLeft' && currentImageIndex > 0) {
                    document.getElementById('lightboxPrev').click();
                } else if (e.key === 'ArrowRight' && currentImageIndex < imagesList.length - 1) {
                    document.getElementById('lightboxNext').click();
                }
            }
        });
    });
</script>