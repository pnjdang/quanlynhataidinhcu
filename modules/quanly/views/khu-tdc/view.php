<?php

use yii\helpers\Html;
use app\assets\LeafletAsset;
use app\modules\services\AuthService;
use yii\helpers\Url;

LeafletAsset::register($this);

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\KhuTdc */

$requestedAction = Yii::$app->requestedAction;
$controller = $requestedAction->controller;
$label = $controller->label;

$this->title = $label[$requestedAction->id] . ' ' . $controller->title;
$this->params['breadcrumbs'][] = ['label' => $label['index'] . ' ' . $controller->title, 'url' => Url::to(['index'])];
$this->params['breadcrumbs'][] = $this->title;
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
                    <div class="col-md-9">
                        <div class="view-label">Tên khu</div>
                        <div class="view-value"><?= Html::encode($model->ten_khu) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Đơn vị quản lý</div>
                        <div class="view-value"><?= Html::encode($model->donvi_quanly) ?></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-9">
                        <div class="view-label">Địa chỉ</div>
                        <div class="view-value"><?= Html::encode($model->diachi) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Phường/Xã</div>
                        <div class="view-value"><?= Html::encode($model->phuongxa ? $model->phuongxa->ten : '') ?></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3">
                        <div class="view-label">Dự án</div>
                        <div class="view-value"><?= Html::encode($model->duan ? $model->duan->ten : '') ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Tổng số căn</div>
                        <div class="view-value"><?= Html::encode($model->tongso_can) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Số tầng</div>
                        <div class="view-value"><?= Html::encode($model->sotang) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Năm bàn giao</div>
                        <div class="view-value"><?= Html::encode($model->nam_bangiao) ?></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="view-label">Tiện ích</div>
                        <div class="view-value" style="min-height:100px;"><?= nl2br(Html::encode($model->tienich)) ?></div>
                    </div>
                    <div class="col-md-6">
                        <div class="view-label">Ghi chú</div>
                        <div class="view-value" style="min-height:100px;"><?= nl2br(Html::encode($model->ghichu)) ?></div>
                    </div>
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
            .bindPopup("<b><?= Html::encode($model->ten_khu) ?></b><br><?= Html::encode($model->diachi) ?>")
            .openPopup();
        <?php endif; ?>
        
        setTimeout(function(){ map.invalidateSize(); }, 500);
    });
</script>