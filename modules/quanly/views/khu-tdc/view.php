<?php

use yii\helpers\Html;
use app\assets\LeafletAsset;
use app\modules\services\AuthService;
use yii\helpers\Url;
use app\modules\commons\models\SysFiles;

LeafletAsset::register($this);

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\KhuTdc */

$requestedAction = Yii::$app->requestedAction;
$controller = $requestedAction->controller;
$label = $controller->label;

$this->title = $label[$requestedAction->id] . ' ' . $controller->title;
$this->params['breadcrumbs'][] = ['label' => $label['index'] . ' ' . $controller->title, 'url' => Url::to(['index'])];
$this->params['breadcrumbs'][] = $this->title;

$images = SysFiles::find()->where([
    'object_id' => $model->id,
    'object_type' => app\modules\quanly\models\KhuTdc::class,
    'group_code' => 'KHU_TDC_HINHANH'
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
    .file-upload-group {
        border: 2px dashed #ddd;
        padding: 15px;
        background: #fafafa;
        border-radius: 4px;
    }
    .file-item {
        margin-bottom: 10px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
    }
    .file-item:last-child {
        border-bottom: none;
    }
</style>

<div class="row">
    <div class="col-lg-12">
        <div class="block block-themed">
            <div class="block-header">
                <h3 class="block-title">Thông tin chi tiết: <?= Html::encode($model->ten_khu) ?></h3>
            </div>
            <div class="block-content">
                <div id="map" style="width: 100%; height: 300px; margin-bottom: 20px; border: 1px solid #ccc;"></div>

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

                <div class="row">
                    <div class="col-lg-12 mb-2">
                        <h6 class="fw-bold text-primary">Thông tin chung</h6>
                    </div>
                    <div class="col-md-12">
                        <div class="view-label"><?= $model->getAttributeLabel('duan_id') ?></div>
                        <div class="view-value"><?= Html::encode($model->duan ? $model->duan->ten : '') ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="view-label"><?= $model->getAttributeLabel('ma_dinhdanh') ?></div>
                        <div class="view-value"><?= Html::encode($model->ma_dinhdanh) ?></div>
                    </div>
                    <div class="col-md-8">
                        <div class="view-label"><?= $model->getAttributeLabel('ten_khu') ?></div>
                        <div class="view-value"><?= Html::encode($model->ten_khu) ?></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12 mb-2">
                        <h6 class="fw-bold text-primary">Thông tin địa chỉ</h6>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label"><?= $model->getAttributeLabel('so_nha') ?></div>
                        <div class="view-value"><?= Html::encode($model->so_nha) ?></div>
                    </div>
                    <div class="col-md-6">
                        <div class="view-label"><?= $model->getAttributeLabel('ten_duong') ?></div>
                        <div class="view-value"><?= Html::encode($model->ten_duong) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label"><?= $model->getAttributeLabel('phuongxa_id') ?></div>
                        <div class="view-value"><?= Html::encode($model->phuongxa ? $model->phuongxa->ten : '') ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label"><?= $model->getAttributeLabel('ten_px_cu') ?></div>
                        <div class="view-value"><?= Html::encode($model->ten_px_cu) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label"><?= $model->getAttributeLabel('ten_qh_cu') ?></div>
                        <div class="view-value"><?= Html::encode($model->ten_qh_cu) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label"><?= $model->getAttributeLabel('ten_tp_cu') ?></div>
                        <div class="view-value"><?= Html::encode($model->ten_tp_cu) ?></div>
                    </div>
                </div>

                <hr>
                <div class="row">
                    <div class="col-lg-12 mb-2">
                        <h6 class="fw-bold text-primary">Quy mô - Số lượng</h6>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label"><?= $model->getAttributeLabel('tong_qm') ?></div>
                        <div class="view-value"><?= Html::encode($model->tong_qm) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label"><?= $model->getAttributeLabel('tong_tdc') ?></div>
                        <div class="view-value"><?= Html::encode($model->tong_tdc) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label"><?= $model->getAttributeLabel('botri') ?></div>
                        <div class="view-value"><?= Html::encode($model->botri) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label"><?= $model->getAttributeLabel('sl_trong') ?></div>
                        <div class="view-value"><?= Html::encode($model->sl_trong) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label"><?= $model->getAttributeLabel('sl_qd') ?></div>
                        <div class="view-value"><?= Html::encode($model->sl_qd) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label"><?= $model->getAttributeLabel('sl_chua_qd') ?></div>
                        <div class="view-value"><?= Html::encode($model->sl_chua_qd) ?></div>
                    </div>
                </div>

                <hr>
                <div class="row">
                    <div class="col-lg-12 mb-2">
                        <h6 class="fw-bold text-primary">Nguồn vốn</h6>
                    </div>
                    <div class="col-lg-4">
                        <div class="view-label"><?= $model->getAttributeLabel('von_hinhthanh') ?></div>
                        <div class="view-value"><?= Html::encode($model->von_hinhthanh) ?></div>
                    </div>
                    <div class="col-lg-4">
                         <div class="view-label"><?= $model->getAttributeLabel('tamung_boithuong') ?></div>
                        <div class="view-value"><?= Html::encode($model->tamung_boithuong) ?></div>
                    </div>
                    <div class="col-lg-4">
                        <div class="view-label"><?= $model->getAttributeLabel('tamung_tp') ?></div>
                        <div class="view-value"><?= Html::encode($model->tamung_tp) ?></div>
                    </div>
                    <div class="col-lg-4">
                        <div class="view-label"><?= $model->getAttributeLabel('dautu_ngansach') ?></div>
                        <div class="view-value"><?= Html::encode($model->dautu_ngansach) ?></div>
                    </div>
                    <div class="col-lg-4">
                        <div class="view-label"><?= $model->getAttributeLabel('vonvay_tp') ?></div>
                        <div class="view-value"><?= Html::encode($model->vonvay_tp) ?></div>
                    </div>
                    <div class="col-lg-4">
                        <div class="view-label"><?= $model->getAttributeLabel('dat_hoandoi') ?></div>
                        <div class="view-value"><?= Html::encode($model->dat_hoandoi) ?></div>
                    </div>
                    <div class="col-lg-4">
                         <div class="view-label"><?= $model->getAttributeLabel('von_khac') ?></div>
                        <div class="view-value"><?= Html::encode($model->von_khac) ?></div>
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
                                <button id="lightboxPrev" class="btn btn-outline-light position-absolute top-50 start-0 translate-middle-y border-0" style="margin-left: 10px; font-size: 2rem; display: none;"><i class="fa fa-angle-left"></i></button>
                                <img id="lightboxImage" src="" class="img-fluid rounded shadow" style="max-height: 85vh;">
                                <button id="lightboxNext" class="btn btn-outline-light position-absolute top-50 end-0 translate-middle-y border-0" style="margin-right: 10px; font-size: 2rem; display: none;"><i class="fa fa-angle-right"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <hr>
                <h5 class="fw-bold mb-3"><i class="fa fa-map me-1"></i> Danh sách Nền đất (<?= count($model->nenDats) ?>)</h5>
                <div class="table-responsive mb-4" style="max-height: 400px;">
                    <table class="table table-bordered table-striped table-vcenter table-sm">
                        <thead class="table-light" style="position: sticky; top: 0; z-index: 1;">
                            <tr>
                                <th class="text-center" style="width: 50px;">#</th>
                                <th>Số hiệu/Mã nền</th>
                                <th class="text-center">Số tờ/Thửa</th>
                                <th class="text-end">Diện tích (m²)</th>
                                <th class="text-center">Trạng thái</th>
                                <th class="text-center" style="width: 80px;">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($model->nenDats as $index => $nenDat): ?>
                            <tr>
                                <td class="text-center"><?= $index + 1 ?></td>
                                <td class="fw-bold text-primary"><?= Html::encode($nenDat->sohieu_can ?: $nenDat->ma_dinhdanh) ?></td>
                                <td class="text-center"><?= Html::encode($nenDat->soto_bando) ?> / <?= Html::encode($nenDat->sothua) ?></td>
                                <td class="text-end"><?= Html::encode($nenDat->dientich) ?></td>
                                <td class="text-center">
                                    <?php if ($nenDat->trangthaisudung_id == 1): ?>
                                        <span class="badge bg-success">Còn trống</span>
                                    <?php elseif ($nenDat->trangthaisudung_id == 2): ?>
                                        <span class="badge bg-warning">Đã phân bổ</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Khác</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?= Html::a('<i class="fa fa-eye"></i>', ['/quanly/nen-dat/view', 'id' => $nenDat->id], ['class' => 'btn btn-sm btn-info', 'target' => '_blank', 'data-pjax' => 0, 'title' => 'Xem chi tiết']) ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($model->nenDats)): ?>
                                <tr><td colspan="6" class="text-center text-muted">Chưa có nền đất nào được khai báo trong khu TĐC này</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="row mb-3 mt-3">
                    <div class="col-lg-12">
                        <?php if (!Yii::$app->request->isAjax){ ?>
                            <?php if (AuthService::isAdmin() || !AuthService::isSoxaydung()): ?>
                               <?= Html::a('<i class="fa fa-pen"></i> Cập nhật', ['update', 'id' => $model->id], ['class' => 'btn btn-primary float-start']) ?>
                            <?= Html::a('<i class="fa fa-plus"></i> Thêm nền đất', ['nen-dat/create','khu_tdc_id'=>$model->id], ['class' => 'btn btn-success float-start ms-2']) ?>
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
            .bindPopup("<b><?= Html::encode($model->ten_khu) ?></b><br><?= Html::encode($model->diachi_full) ?>")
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
    });
</script>