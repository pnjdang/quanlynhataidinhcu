<?php

use yii\helpers\Html;
use yii\helpers\Url;
use app\assets\LeafletAsset;
use app\modules\services\AuthService;
use app\modules\commons\models\SysFiles;
use app\modules\quanly\models\NenDat;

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
</style>

<div class="row">
    <div class="col-lg-12">
        <div class="block block-themed">
            <div class="block-header">
                <h3 class="block-title">Thông tin chi tiết: <?= Html::encode($model->id) ?></h3>
            </div>
            <div class="block-content">
                <div id="map" style="width:100%;height:300px;margin-bottom:20px;border:1px solid #ccc;"></div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="view-label">Vĩ độ</div>
                        <div class="view-value" id="view-lat"><?= Html::encode($model->lat) ?></div>
                    </div>
                    <div class="col-md-6">
                        <div class="view-label">Kinh độ</div>
                        <div class="view-value" id="view-long"><?= Html::encode($model->long) ?></div>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-12">
                        <div class="view-label">Khu TĐC</div>
                        <div class="view-value"><?= Html::encode($model->khuTdc ? ($model->khuTdc->ten_khu . ($model->khuTdc->phuongxa ? ' (' . $model->khuTdc->phuongxa->ten . ')' : '')) : '') ?></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3">
                        <div class="view-label">Số hiệu căn</div>
                        <div class="view-value"><?= Html::encode($model->sohieu_can) ?></div>
                    </div>
                    <div class="col-md-9">
                        <div class="view-label">Địa chỉ</div>
                        <div class="view-value"><?= Html::encode($model->diachi) ?></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3">
                        <div class="view-label">Pháp lý</div>
                        <div class="view-value"><?= Html::encode($model->trangthaiphaply ? $model->trangthaiphaply->ten : '') ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Tiến độ</div>
                        <div class="view-value"><?= Html::encode(isset($model->tiendo) ? $model->tiendo->ten : '') ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Diện tích (m²)</div>
                        <div class="view-value"><?= Html::encode($model->dientich) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Giá trị</div>
                        <div class="view-value"><?= is_numeric($model->giatri) ? number_format($model->giatri, 0, ',', '.') . ' đ' : Html::encode($model->giatri) ?></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3">
                        <div class="view-label">Đơn vị quản lý</div>
                        <div class="view-value"><?= Html::encode($model->dv_quanly) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Ngày tiếp nhận</div>
                        <div class="view-value"><?= $model->ngay_tiepnhan ? Yii::$app->formatter->asDate($model->ngay_tiepnhan, 'php:d/m/Y') : '' ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Ngày bàn giao</div>
                        <div class="view-value"><?= $model->ngay_bangiao ? Yii::$app->formatter->asDate($model->ngay_bangiao, 'php:d/m/Y') : '' ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Mã định danh</div>
                        <div class="view-value"><?= Html::encode($model->ma_dinhdanh) ?></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="view-label">Đơn vị bàn giao</div>
                        <div class="view-value"><?= Html::encode($model->dv_bangiao) ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="view-label">Pháp lý giao quản lý</div>
                        <div class="view-value"><?= Html::encode($model->phap_ly_giao_quan_ly) ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="view-label">Đơn vị được giao quản lý</div>
                        <div class="view-value"><?= Html::encode($model->don_vi_duoc_giao_quan_ly) ?></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3">
                        <div class="view-label">Trạng thái nộp tiền</div>
                        <div class="view-value"><?= ($model->trangthai_noptien == 1 || $model->trangthai_noptien === 't' || $model->trangthai_noptien === true) ? 'Đã nộp' : 'Chưa nộp' ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Số tiền thu</div>
                        <div class="view-value"><?= is_numeric($model->d_sotien_thu) ? number_format($model->d_sotien_thu, 0, ',', '.') . ' đ' : Html::encode($model->d_sotien_thu) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Số tiền còn lại</div>
                        <div class="view-value"><?= is_numeric($model->d_sotien_conlai) ? number_format($model->d_sotien_conlai, 0, ',', '.') . ' đ' : Html::encode($model->d_sotien_conlai) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Trạng thái cấp giấy</div>
                        <div class="view-value"><?= ($model->trangthai_capgiay == 1 || $model->trangthai_capgiay === 't' || $model->trangthai_capgiay === true) ? 'Đã cấp' : 'Chưa cấp' ?></div>
                    </div>
                </div>

                
                   <?php if (!empty($images)): ?>
                <hr>
                <h5 class="fw-bold mb-3"><i class="fa fa-images me-1"></i> Hình ảnh thực tế</h5>
                <div class="row mb-4">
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

                <div class="row">
                    <div class="col-md-12">
                        <div class="view-label">Ghi chú</div>
                        <div class="view-value" style="min-height:60px;"><?= nl2br(Html::encode($model->ghichu)) ?></div>
                    </div>
                </div>

                <div class="row mb-3 mt-3">
                    <div class="col-lg-12">
                        <?php if (!Yii::$app->request->isAjax){ ?>
                            <?php if (AuthService::isAdmin() || !AuthService::isSoxaydung()): ?>
                                <?= Html::a('<i class="fa fa-pen"></i> Cập nhật', ['update', 'id' => $model->id], ['class' => 'btn btn-primary float-start']) ?>
                            <?php endif; ?>
                            <?= Html::a('<i class="fa fa-angle-left"></i> Quay lại', ['index'], ['class' => 'btn btn-outline-secondary float-end']) ?>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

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