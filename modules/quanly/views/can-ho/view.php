<?php

use app\modules\services\AuthService;
use yii\helpers\Html;
use yii\helpers\Url;
use app\modules\quanly\models\HoDan;
use app\modules\commons\models\SysFiles;
use Mpdf\Tag\A;

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\CanHo */

$requestedAction = Yii::$app->requestedAction;
$controller = $requestedAction->controller;
$label = $controller->label;

$this->title = $label[$requestedAction->id] . ' ' . $controller->title;
$this->params['breadcrumbs'][] = ['label' => $label['index'] . ' ' . $controller->title, 'url' => Url::to(['index'])];
$this->params['breadcrumbs'][] = $this->title;

$images = SysFiles::find()->where([
    'object_id' => $model->id,
    'object_type' => app\modules\quanly\models\CanHo::class,
    'group_code' => 'CAN_HO_HINHANH'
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
                <h3 class="block-title">Thông tin chi tiết: <?= Html::encode($model->ma_dinhdanh ?: $model->id) ?></h3>
            </div>
            <div class="block-content">
                <div class="row">
                    <div class="col-md-12">
                        <div class="view-label"><?= $model->getAttributeLabel('chungcu_id') ?></div>
                        <div class="view-value"><?= Html::encode($model->chungcu ? $model->chungcu->ten_chungcu : '') ?></div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <div class="view-label"><?= $model->getAttributeLabel('trangthai_loai') ?></div>
                        <div class="view-value">
                            <?php 
                                if ($model->trangthai_loai == true) echo 'Nhà ở xã hội';
                                elseif ($model->trangthai_loai === false || $model->trangthai_loai === 0) echo 'Đấu giá';
                            ?>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label"><?= $model->getAttributeLabel('trangthai_dacbiet') ?></div>
                        <div class="view-value"><?= $model->trangthai_dacbiet ? 'Có' : 'Không' ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label"><?= $model->getAttributeLabel('trangthai_boctham') ?></div>
                        <div class="view-value"><?= ($model->trangthai_boctham == 1 || $model->trangthai_boctham === 't' || $model->trangthai_boctham === true) ? 'Đã bốc thăm' : 'Chưa bốc thăm' ?></div>
                    </div>
                </div>

                <div class="row">
                    
                     <div class="col-md-3">
                        <div class="view-label"><?= $model->getAttributeLabel('khoi') ?></div>
                        <div class="view-value"><?= Html::encode($model->khoi) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label"><?= $model->getAttributeLabel('tang') ?></div>
                        <div class="view-value"><?= Html::encode($model->tang) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label"><?= $model->getAttributeLabel('sohieu_can') ?></div>
                        <div class="view-value"><?= Html::encode($model->sohieu_can) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label"><?= $model->getAttributeLabel('sophong_ngu') ?></div>
                        <div class="view-value"><?= Html::encode($model->sophong_ngu) ?></div>
                    </div>
                </div>

                <div class="row">
                    
                     <div class="col-md-3">
                        <div class="view-label"><?= $model->getAttributeLabel('dientich') ?></div>
                        <div class="view-value"><?= Html::encode($model->dientich) ? Html::encode($model->dientich) . ' m²' : '' ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label"><?= $model->getAttributeLabel('dv_quanly') ?></div>
                        <div class="view-value"><?= Html::encode($model->dv_quanly) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label"><?= $model->getAttributeLabel('quyetdinh') ?></div>
                        <div class="view-value"><?= Html::encode($model->quyetdinh) ?></div>
                    </div>
                </div>

                <div class="row"> 
                    <div class="col-md-3">
                        <div class="view-label"><?= $model->getAttributeLabel('ngay_tiepnhan') ?></div>
                        <div class="view-value"><?= $model->ngay_tiepnhan ? Yii::$app->formatter->asDate($model->ngay_tiepnhan, 'php:d/m/Y') : '' ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label"><?= $model->getAttributeLabel('ngay_bangiao') ?></div>
                        <div class="view-value"><?= $model->ngay_bangiao ? Yii::$app->formatter->asDate($model->ngay_bangiao, 'php:d/m/Y') : '' ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label"><?= $model->getAttributeLabel('thoi_han_su_dung') ?></div>
                        <div class="view-value"><?= Html::encode($model->thoi_han_su_dung) ?></div>
                    </div>

                </div>
                <div class="row">
                    <div class="col-md-3">
                        <div class="view-label"><?= $model->getAttributeLabel('giatri_hd') ?></div>
                        <div class="view-value"><?= $model->giatri_hd ? number_format($model->giatri_hd, 0, ',', '.') . ' đ' : '' ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label"><?= $model->getAttributeLabel('d_sotien_thu') ?></div>
                        <div class="view-value"><?= $model->d_sotien_thu ? number_format($model->d_sotien_thu, 0, ',', '.') . ' đ' : '' ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label"><?= $model->getAttributeLabel('d_sotien_conlai') ?></div>
                        <div class="view-value"><?= $model->d_sotien_conlai ? number_format($model->d_sotien_conlai, 0, ',', '.') . ' đ' : '' ?></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3">
                        <div class="view-label"><?= $model->getAttributeLabel('hinhthucbotri_id') ?></div>
                        <div class="view-value"><?= Html::encode($model->hinhthucbotri ? $model->hinhthucbotri->ten : '') ?></div>
                    </div>

                    <div class="col-md-3">
                        <div class="view-label"><?= $model->getAttributeLabel('tinhtrangvatly_id') ?></div>
                        <div class="view-value"><?= Html::encode($model->tinhtrangvatly ? $model->tinhtrangvatly->ten : '') ?></div>
                    </div>

                    <div class="col-md-3">
                        <div class="view-label"><?= $model->getAttributeLabel('trangthaiphaply_id') ?></div>
                        <div class="view-value"><?= Html::encode($model->trangthaiphaply ? $model->trangthaiphaply->ten : '') ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label"><?= $model->getAttributeLabel('tiendo_id') ?></div>
                        <div class="view-value"><?= Html::encode($model->tiendo ? $model->tiendo->ten : '') ?></div>
                    </div>
                </div>

                <div class="row">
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
                     <div class="col-md-3">
                        <div class="view-label"><?= $model->getAttributeLabel('trangthai_capgiay') ?></div>
                        <div class="view-value">
                            <?php 
                                if ($model->trangthai_noptien === true || $model->trangthai_capgiay == 1) echo 'Đã cấp';
                                elseif ($model->trangthai_capgiay === false || $model->trangthai_capgiay === 0) echo 'Chưa cấp';
                            ?>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="view-label"><?= $model->getAttributeLabel('ghichu') ?></div>
                        <div class="view-value" style="min-height:60px;"><?= nl2br(Html::encode($model->ghichu)) ?></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3">
                        <div class="view-label">Người tạo</div>
                        <div class="view-value" style="min-height:60px;"><?= Html::encode($model->createdUser ? $model->createdUser->username : $model->created_by) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Ngày tạo</div>
                        <div class="view-value" style="min-height:60px;"><?= $model->created_at ? Yii::$app->formatter->asDate($model->created_at, 'php:d/m/Y H:i:s') : '' ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Người sửa</div>
                        <div class="view-value" style="min-height:60px;"><?= Html::encode($model->updatedUser ? $model->updatedUser->username : $model->updated_by) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Ngày sửa</div>
                        <div class="view-value" style="min-height:60px;"><?= $model->updated_at ? Yii::$app->formatter->asDate($model->updated_at, 'php:d/m/Y H:i:s') : '' ?></div>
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
                <hr>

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

                <div class="row mt-3">
                    <div class="col-md-12 mb-3">
                        <div class="view-label mb-2">Thông tin hộ dân được bố trí</div>
                        <?php
                        if ($model->nguoidan_id && ($hoDan = HoDan::findOne($model->nguoidan_id))) {
                            ?>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-vcenter">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Họ và tên</th>
                                            <th>CCCD</th>
                                            <th>Địa chỉ thường trú</th>
                                            <th>Địa chỉ giải tỏa</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><strong><?= Html::encode($hoDan->ten) ?></strong></td>
                                            <td><?= Html::encode($hoDan->cccd) ?></td>
                                            <td><?= Html::encode($hoDan->diachi_thuongtru) ?></td>
                                            <td><?= Html::encode($hoDan->diachi_giaitoa) ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <?php
                        } else {
                            echo '<div class="alert alert-secondary mb-0"><i class="fa fa-info-circle me-1"></i> Chưa có thông tin người dân (Thông tin này được cập nhật ở quy trình bố trí/bốc thăm).</div>';
                        }
                        ?>
                    </div>
                </div>

                <div class="row mb-3 mt-3">
                    <div class="col-lg-12">
                        <?php if (!Yii::$app->request->isAjax){ ?>
                           
                            <?= Html::a('<i class="fa fa-pen"></i> Cập nhật', ['update', 'id' => $model->id], ['class' => 'btn btn-primary float-start']) ?>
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
