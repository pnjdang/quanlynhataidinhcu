<?php

use yii\helpers\Html;
use yii\helpers\Url;
use app\assets\LeafletAsset;
use app\modules\services\AuthService;

LeafletAsset::register($this);

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\ChungCu */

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
</style>

<div class="row">
    <div class="col-lg-12">
        <div class="block block-themed">
            <div class="block-header">
                <h3 class="block-title">Thông tin chi tiết: <?= Html::encode($model->ten_chungcu) ?></h3>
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
                        <div class="view-label">Tên chung cư</div>
                        <div class="view-value"><?= Html::encode($model->ten_chungcu) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Mã định danh</div>
                        <div class="view-value"><?= Html::encode($model->ma_dinhdanh) ?></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-9">
                        <div class="view-label">Địa chỉ</div>
                        <div class="view-value"><?= Html::encode($model->diachi_full) ?></div>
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
                        <div class="view-label">Đơn vị quản lý</div>
                        <div class="view-value"><?= Html::encode($model->donvi_quanly) ?></div>
                    </div>
                    <div class="col-md-2">
                        <div class="view-label">Tổng số căn</div>
                        <div class="view-value"><?= Html::encode($model->tongso_can) ?></div>
                    </div>
                    <div class="col-md-2">
                        <div class="view-label">Số tầng</div>
                        <div class="view-value"><?= Html::encode($model->sotang) ?></div>
                    </div>
                    <div class="col-md-2">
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

                <hr>
                <h5 class="fw-bold mb-3"><i class="fa fa-building me-1"></i> Danh sách Căn hộ (<?= count($model->canHos) ?>)</h5>
                <div class="table-responsive mb-4" style="max-height: 400px;">
                    <table class="table table-bordered table-striped table-vcenter table-sm">
                        <thead class="table-light" style="position: sticky; top: 0; z-index: 1;">
                            <tr>
                                <th class="text-center" style="width: 50px;">#</th>
                                <th>Số hiệu căn</th>
                                <th class="text-center">Tầng</th>
                                <th class="text-center">Khối/Block</th>
                                <th class="text-end">Diện tích (m²)</th>
                                <th class="text-center">Trạng thái</th>
                                <th class="text-center" style="width: 80px;">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($model->canHos as $index => $canHo): ?>
                            <tr>
                                <td class="text-center"><?= $index + 1 ?></td>
                                <td class="fw-bold text-primary"><?= Html::encode($canHo->sohieu_can) ?></td>
                                <td class="text-center"><?= Html::encode($canHo->tang) ?></td>
                                <td class="text-center"><?= Html::encode($canHo->khoi) ?></td>
                                <td class="text-end"><?= Html::encode($canHo->dientich) ?></td>
                                <td class="text-center">
                                    <?php if ($canHo->trangthaisudung_id == 1): ?>
                                        <span class="badge bg-success">Còn trống</span>
                                    <?php elseif ($canHo->trangthaisudung_id == 2): ?>
                                        <span class="badge bg-warning">Đã phân bổ</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Khác</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?= Html::a('<i class="fa fa-eye"></i>', ['/quanly/can-ho/view', 'id' => $canHo->id], ['class' => 'btn btn-sm btn-info', 'target' => '_blank', 'data-pjax' => 0, 'title' => 'Xem chi tiết']) ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($model->canHos)): ?>
                                <tr><td colspan="7" class="text-center text-muted">Chưa có căn hộ nào được khai báo trong chung cư này</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="row mb-3 mt-3">
                    <div class="col-lg-12">
                        <?php if (!Yii::$app->request->isAjax){ ?>
                            <?php if (AuthService::isAdmin() || !AuthService::isSoxaydung()): ?>
                                <?= Html::a('<i class="fa fa-pen"></i> Cập nhật', ['update', 'id' => $model->id], ['class' => 'btn btn-primary float-start']) ?>
                                <?= Html::a('<i class="fa fa-plus"></i> Thêm căn hộ', ['can-ho/create','chungcu_id'=>$model->id], ['class' => 'btn btn-success float-start ms-2']) ?>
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
            .bindPopup("<b><?= Html::encode($model->ten_chungcu) ?></b><br><?= Html::encode($model->diachi_full) ?>")
            .openPopup();
        <?php endif; ?>
        
        setTimeout(function(){ map.invalidateSize(); }, 500);
    });
</script>