<?php

use yii\helpers\Html;
use yii\helpers\Url;
use app\assets\LeafletAsset;
use app\modules\services\AuthService;

LeafletAsset::register($this);

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\NenDat */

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
                        <div class="view-label">Địa chỉ</div>
                        <div class="view-value"><?= Html::encode($model->diachi) ?></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="view-label">Số tờ bản đồ</div>
                        <div class="view-value"><?= Html::encode($model->soto_bando) ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="view-label">Số thửa</div>
                        <div class="view-value"><?= Html::encode($model->sothua) ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="view-label">Diện tích</div>
                        <div class="view-value"><?= Html::encode($model->dientich) ?></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="view-label">Giá trị</div>
                        <div class="view-value"><?= Html::encode($model->giatri) ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="view-label">Khu/Tầng</div>
                        <div class="view-value"><?= Html::encode($model->khoi . ' / ' . $model->tang) ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="view-label">Trạng thái sử dụng</div>
                        <div class="view-value"><?= Html::encode($model->trangthaisudung ? $model->trangthaisudung->ten : '') ?></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="view-label">Pháp lý</div>
                        <div class="view-value"><?= Html::encode($model->trangthaiphaply ? $model->trangthaiphaply->ten : '') ?></div>
                    </div>
                    <div class="col-md-6">
                        <div class="view-label">Hiện trạng</div>
                        <div class="view-value" style="min-height:60px;"><?= nl2br(Html::encode($model->hientrang)) ?></div>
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
    });
</script>