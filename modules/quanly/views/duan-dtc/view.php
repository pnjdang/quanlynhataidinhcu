<?php

use yii\helpers\Html;
use app\assets\LeafletAsset;
use app\modules\services\AuthService;
use yii\helpers\Url;
use app\modules\commons\models\SysFiles;

LeafletAsset::register($this);

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\DuanDtc */

$requestedAction = Yii::$app->requestedAction;
$controller = $requestedAction->controller;
$label = $controller->label;

$this->title = $label[$requestedAction->id] . ' ' . $controller->title;
$this->params['breadcrumbs'][] = ['label' => $label['index'] . ' ' . $controller->title, 'url' => Url::to(['index'])];
$this->params['breadcrumbs'][] = $this->title;

$files = SysFiles::find()->where([
    'object_id' => $model->id,
    'object_type' => \app\modules\quanly\models\DuanDtc::class,
    'group_code' => 'DUAN_DTC_TAILIEU'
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
        border: 1px solid #eee;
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
                    <div class="col-md-9">
                        <div class="view-label">Tên dự án</div>
                        <div class="view-value"><?= Html::encode($model->ten) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Mã dự án</div>
                        <div class="view-value"><?= Html::encode($model->ma) ?></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-9">
                        <div class="view-label">Địa chỉ</div>
                        <div class="view-value"><?= Html::encode($model->diachi) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Phường/Xã</div>
                        <div class="view-value"><?= Html::encode(implode(', ', \yii\helpers\ArrayHelper::getColumn($model->phuongxas, 'ten'))) ?></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3">
                        <div class="view-label">Chủ đầu tư</div>
                        <div class="view-value"><?= Html::encode($model->chudautu) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Trọng điểm</div>
                        <div class="view-value">
                            <?php if($model->trong_diem): ?>
                                <span class="badge bg-danger">Có</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Không</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3">
                        <div class="view-label">Số hộ ảnh hưởng</div>
                        <div class="view-value"><?= Html::encode($model->soho_anhhuong) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Nhu cầu căn hộ</div>
                        <div class="view-value"><?= Html::encode($model->nhucau_canho) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Nhu cầu nền đất</div>
                        <div class="view-value"><?= Html::encode($model->nhucau_nendat) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Tiến độ</div>
                        <div class="view-value"><?= Html::encode(implode(', ', \yii\helpers\ArrayHelper::getColumn($model->tiendos, 'ten'))) ?></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3">
                        <div class="view-label">Ngày khởi công</div>
                        <div class="view-value"><?= Yii::$app->formatter->asDate($model->ngay_khoicong, 'php:d/m/Y') ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Ngày hoàn thành</div>
                        <div class="view-value"><?= Yii::$app->formatter->asDate($model->ngay_hoanthanh, 'php:d/m/Y') ?></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        
                        <div class="view-label">Ghi chú</div>
                        <div class="view-value" style="min-height: 100px;"><?= nl2br(Html::encode($model->ghichu)) ?></div>
                    </div>
                    <div class="col-md-12">
                        <h3 class="mt-3">Đính kèm pháp lý</h3>
                        <div class="file-upload-group">
                            <?php if (!empty($files)): ?>
                                <ul class="list-group list-group-flush">
                                    <?php foreach ($files as $file): ?>
                                        <li class="list-group-item bg-transparent px-0 py-2">
                                            <a href="<?= Url::to(['download-file', 'id' => $file->id]) ?>" data-pjax="0" target="_blank" class="text-decoration-none">
                                                <i class="fa fa-paperclip me-2 text-muted"></i>
                                                <span class="fw-medium"><?= Html::encode($file->file_name) ?></span>
                                                <small class="text-muted ms-2">(<?= Yii::$app->formatter->asShortSize($file->file_size) ?>)</small>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php else: ?>
                                <p class="text-muted mb-0">Không có tài liệu đính kèm.</p>
                            <?php endif; ?>
                        </div>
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
            .bindPopup("<b><?= Html::encode($model->ten) ?></b><br><?= Html::encode($model->diachi) ?>")
            .openPopup();
        <?php endif; ?>
        
        setTimeout(function(){ map.invalidateSize(); }, 500);
    });
</script>
