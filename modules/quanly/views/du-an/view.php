<?php

use yii\helpers\Html;
use app\assets\LeafletAsset;
use app\modules\services\AuthService;
use yii\helpers\Url;
use app\modules\commons\models\SysFiles;
use hcmgis\user\models\Auth;

LeafletAsset::register($this);

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\DuAn */

$requestedAction = Yii::$app->requestedAction;
$controller = $requestedAction->controller;
$label = $controller->label;

$this->title = $label[$requestedAction->id] . ' ' . $controller->title;
$this->params['breadcrumbs'][] = ['label' => $label['index'] . ' ' . $controller->title, 'url' => Url::to(['index'])];
$this->params['breadcrumbs'][] = $this->title;

$files = SysFiles::find()->where([
    'object_id' => $model->id,
    'object_type' => \app\modules\quanly\models\DuAn::class,
    'group_code' => 'DU_AN_PHAP_LY'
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
                <h3 class="block-title">Thông tin chi tiết: <?= Html::encode($model->ten) ?></h3>
            </div>
            <div class="block-content">
                
                <div id="map" style="width: 100%; height: 300px; margin-bottom: 20px; border: 1px solid #ccc;"></div>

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
                    <div class="col-md-2">
                        <div class="view-label"><?= $model->getAttributeLabel('ma') ?></div>
                        <div class="view-value"><?= Html::encode($model->ma) ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="view-label"><?= $model->getAttributeLabel('ten') ?></div>
                        <div class="view-value"><?= Html::encode($model->ten) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label"><?= $model->getAttributeLabel('chudautu') ?></div>
                        <div class="view-value"><?= Html::encode($model->chudautu) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label"><?= $model->getAttributeLabel('loai') ?></div>
                        <div class="view-value"><?= Html::encode($model->loai) ?></div>
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-md-12"><h6 class="fw-bold text-primary mb-3">Thông tin địa chỉ</h6></div>
                    
                    <div class="col-md-2">
                        <div class="view-label"><?= $model->getAttributeLabel('so_nha') ?></div>
                        <div class="view-value"><?= Html::encode($model->so_nha) ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="view-label"><?= $model->getAttributeLabel('ten_duong') ?></div>
                        <div class="view-value"><?= Html::encode($model->ten_duong) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label"><?= $model->getAttributeLabel('phuongxa_id') ?></div>
                        <div class="view-value"><?= Html::encode($model->phuongxa ? $model->phuongxa->ten : '') ?></div>
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-md-12"><h6 class="fw-bold text-primary">Quy mô - Số lượng (Tổng hợp)</h6></div>
                    
                    <div class="col-md-6">
                        <div class="p-3 border rounded mb-3 bg-light">
                            <h6 class="fw-bold text-success mb-3">Quỹ Căn hộ</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="view-label"><?= $model->getAttributeLabel('tong_qm_canho') ?></div>
                                    <div class="view-value"><?= Html::encode($model->tong_qm_canho) ?></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="view-label"><?= $model->getAttributeLabel('tong_sl_canho') ?></div>
                                    <div class="view-value"><?= Html::encode($model->tong_sl_canho) ?></div>
                                </div>
                                <div class="col-md-4">
                                    <div class="view-label"><?= $model->getAttributeLabel('sl_canho_trong') ?></div>
                                    <div class="view-value"><?= Html::encode($model->sl_canho_trong) ?></div>
                                </div>
                                <div class="col-md-4">
                                    <div class="view-label"><?= $model->getAttributeLabel('sl_canho_qd') ?></div>
                                    <div class="view-value"><?= Html::encode($model->sl_canho_qd) ?></div>
                                </div>
                                <div class="col-md-4">
                                    <div class="view-label"><?= $model->getAttributeLabel('sl_canho_chua_qd') ?></div>
                                    <div class="view-value"><?= Html::encode($model->sl_canho_chua_qd) ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 border rounded mb-3 bg-light">
                            <h6 class="fw-bold text-warning mb-3">Quỹ Nền đất</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="view-label"><?= $model->getAttributeLabel('tong_qm_nendat') ?></div>
                                    <div class="view-value"><?= Html::encode($model->tong_qm_nendat) ?></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="view-label"><?= $model->getAttributeLabel('tong_sl_nendat') ?></div>
                                    <div class="view-value"><?= Html::encode($model->tong_sl_nendat) ?></div>
                                </div>
                                <div class="col-md-4">
                                    <div class="view-label"><?= $model->getAttributeLabel('sl_nendat_trong') ?></div>
                                    <div class="view-value"><?= Html::encode($model->sl_nendat_trong) ?></div>
                                </div>
                                <div class="col-md-4">
                                    <div class="view-label"><?= $model->getAttributeLabel('sl_nendat_qd') ?></div>
                                    <div class="view-value"><?= Html::encode($model->sl_nendat_qd) ?></div>
                                </div>
                                <div class="col-md-4">
                                    <div class="view-label"><?= $model->getAttributeLabel('sl_nendat_chua_qd') ?></div>
                                    <div class="view-value"><?= Html::encode($model->sl_nendat_chua_qd) ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="view-label"><?= $model->getAttributeLabel('ghichu') ?></div>
                        <div class="view-value" style="min-height: 100px;"><?= nl2br(Html::encode($model->ghichu)) ?></div>
                    </div>
                    <div class="col-md-12">
                        <h3>Đính kèm pháp lý</h3>
                        <div class="file-upload-group">
                            <?php if (!empty($files)): ?>
                                <?php foreach ($files as $file): ?>
                                    <?php
                                    $icon = 'fa-file';
                                    if (in_array(strtolower($file->file_ext), ['pdf'])) $icon = 'fa-file-pdf text-danger';
                                    elseif (in_array(strtolower($file->file_ext), ['doc', 'docx'])) $icon = 'fa-file-word text-primary';
                                    elseif (in_array(strtolower($file->file_ext), ['xls', 'xlsx'])) $icon = 'fa-file-excel text-success';
                                    elseif (in_array(strtolower($file->file_ext), ['png', 'jpg', 'jpeg'])) $icon = 'fa-file-image text-info';
                                    ?>
                                    <div class="file-item">
                                        <a href="<?= Url::to(['download-file', 'id' => $file->id]) ?>" target="_blank" class="text-decoration-none">
                                            <i class="fa <?= $icon ?> me-2"></i> <?= Html::encode($file->file_name) ?>
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <span class="text-muted">Không có tệp đính kèm.</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="row mb-3 mt-3">
                    <div class="col-lg-12">
                        <?php if (!Yii::$app->request->isAjax){ ?>
                            <?php if (AuthService::isAdmin() || 
                            AuthService::isSoxaydung() ||
                            AuthService::isDonviquanly() ||  
                            AuthService::isPhuongxaNendat() || AuthService::isQuanlyNendat()): ?>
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
            .bindPopup("<b><?= Html::encode($model->ten) ?></b><br><?= Html::encode($model->diachi) ?>")
            .openPopup();
        <?php endif; ?>
        
        setTimeout(function(){ map.invalidateSize(); }, 500);
    });
</script>
