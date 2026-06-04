<?php

use yii\helpers\Html;
use app\assets\LeafletAsset;
use app\modules\services\AuthService;
use yii\helpers\Url;
use app\modules\commons\models\SysFiles;

LeafletAsset::register($this);

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\DuanDtc */
/* @var $files app\modules\commons\models\SysFiles[] */

$requestedAction = Yii::$app->requestedAction;
$controller = $requestedAction->controller;
$this->title = 'Xem chi tiết ' . $controller->title;
$this->params['breadcrumbs'][] = ['label' => 'Danh sách ' . $controller->title, 'url' => Url::to(['index'])];
$this->params['breadcrumbs'][] = $this->title;

?>
<style>
    .file-upload-group {
        border: 1px solid #eee;
        padding: 15px;
        background: #fafafa;
        border-radius: 4px;
    }
</style>

<div class="row">
    <div class="col-md-8">
        <div class="block block-themed">
            <div class="block-header">
                <h3 class="block-title">Thông tin chi tiết: <?= Html::encode($model->ten) ?></h3>
            </div>
            <div class="block-content">
                
                <table class="table table-bordered table-striped table-vcenter">
                    <tbody>
                        <tr>
                            <th class="bg-light" style="width: 30%;">Tên dự án</th>
                            <td><?= Html::encode($model->ten) ?></td>
                        </tr>
                        <tr>
                            <th class="bg-light">Mã dự án</th>
                            <td><?= Html::encode($model->ma) ?></td>
                        </tr>
                        <tr>
                            <th class="bg-light">Chủ đầu tư</th>
                            <td><?= Html::encode($model->chudautu) ?></td>
                        </tr>
                        <tr>
                            <th class="bg-light">Địa chỉ dự án</th>
                            <td><?= Html::encode($model->diachi) ?></td>
                        </tr>
                        <tr>
                            <th class="bg-light">Phường/Xã</th>
                            <td><?= Html::encode(implode(', ', \yii\helpers\ArrayHelper::getColumn($model->phuongxas, 'ten'))) ?></td>
                        </tr>
                        <tr>
                            <th class="bg-light">Địa điểm phân bổ</th>
                            <td><?= Html::encode($model->diadiem_phanbo) ?></td>
                        </tr>
                        <tr>
                            <th class="bg-light">Nguồn vốn đầu tư</th>
                            <td><?= Html::encode($model->nguonvon_dautu) ?></td>
                        </tr>
                        <tr>
                            <th class="bg-light">Tiến độ dự án</th>
                            <td><?= Html::encode(implode(', ', \yii\helpers\ArrayHelper::getColumn($model->tiendos, 'ten'))) ?></td>
                        </tr>
                        <tr>
                            <th class="bg-light">Tổng số trường hợp bị ảnh hưởng</th>
                            <td><?= Html::encode($model->soho_anhhuong) ?></td>
                        </tr>
                        <tr>
                            <th class="bg-light">Ngày khởi công</th>
                            <td><?= Yii::$app->formatter->asDate($model->ngay_khoicong, 'php:d/m/Y') ?></td>
                        </tr>
                        <tr>
                            <th class="bg-light">Ngày hoàn thành</th>
                            <td><?= Yii::$app->formatter->asDate($model->ngay_hoanthanh, 'php:d/m/Y') ?></td>
                        </tr>
                        <tr>
                            <th class="bg-light align-top">Ghi chú</th>
                            <td><?= nl2br(Html::encode($model->ghichu)) ?></td>
                        </tr>
                        <tr>
                            <th class="bg-light">Người tạo</th>
                            <td><?= Html::encode($model->createdUser ? $model->createdUser->username : $model->created_by) ?></td>
                        </tr>
                        <tr>
                            <th class="bg-light">Ngày tạo</th>
                            <td><?= $model->created_at ? Yii::$app->formatter->asDate($model->created_at, 'php:d/m/Y H:i:s') : '' ?></td>
                        </tr>
                        <tr>
                            <th class="bg-light">Người sửa</th>
                            <td><?= Html::encode($model->updatedUser ? $model->updatedUser->username : $model->updated_by) ?></td>
                        </tr>
                        <tr>
                            <th class="bg-light">Ngày sửa</th>
                            <td><?= $model->updated_at ? Yii::$app->formatter->asDate($model->updated_at, 'php:d/m/Y H:i:s') : '' ?></td>
                        </tr>
                    </tbody>
                </table>

                <h4 class="mt-4 mb-3 border-bottom pb-2"><i class="fa fa-chart-pie text-primary me-1"></i> Thống kê phân bổ</h4>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="block block-rounded block-bordered bg-body-light mb-3">
                            <div class="block-content block-content-full d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="fs-sm fw-semibold text-uppercase text-muted">Căn hộ đã phân bổ</div>
                                    <div class="fs-2 fw-normal text-dark">
                                        <?php
                                        $soCanhoPhanbo = (new \yii\db\Query())
                                            ->from('dot_canho')
                                            ->innerJoin('dot_dangky', 'dot_dangky.id = dot_canho.dot_id')
                                            ->where([
                                                'dot_dangky.duan_id' => $model->id, 
                                                'dot_dangky.status' => '1',
                                                'dot_canho.status' => '1'
                                            ])
                                            ->count();
                                        echo Html::encode($soCanhoPhanbo);
                                        ?>
                                    </div>
                                </div>
                                <div class="item item-rounded bg-body">
                                    <i class="fa fa-building fs-3 text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="block block-rounded block-bordered bg-body-light mb-3">
                            <div class="block-content block-content-full d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="fs-sm fw-semibold text-uppercase text-muted">Nền đất đã phân bổ</div>
                                    <div class="fs-2 fw-normal text-dark">
                                        <?php
                                        $soNendatPhanbo = (new \yii\db\Query())
                                            ->from('dot_nendat')
                                            ->innerJoin('dot_dangky', 'dot_dangky.id = dot_nendat.dot_id')
                                            ->where([
                                                'dot_dangky.duan_id' => $model->id, 
                                                'dot_dangky.status' => '1',
                                                'dot_nendat.status' => '1'
                                            ])
                                            ->count();
                                        echo Html::encode($soNendatPhanbo);
                                        ?>
                                    </div>
                                </div>
                                <div class="item item-rounded bg-body">
                                    <i class="fa fa-map fs-3 text-success"></i>
                                </div>
                            </div>
                        </div>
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

    <div class="col-md-4">
        <div class="block block-themed">
            <div class="block-header bg-success">
                <h3 class="block-title"><i class="fa fa-map-marker-alt"></i> Bản đồ vị trí dự án</h3>
            </div>
            <div class="block-content p-0">
                <div id="map" style="width: 100%; height: 350px; border-bottom: 1px solid #ccc;"></div>
                <div class="p-3 bg-light text-center">
                    <div class="row mb-0">
                        <div class="col-6 border-end">
                            <small class="text-muted fw-bold d-block text-uppercase mb-1">Vĩ độ</small>
                            <span id="view-lat" class="fw-semibold text-dark"><?= Html::encode($model->lat) ?></span>
                        </div>
                        <div class="col-6">
                            <small class="text-muted fw-bold d-block text-uppercase mb-1">Kinh độ</small>
                            <span id="view-long" class="fw-semibold text-dark"><?= Html::encode($model->long) ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <?php
        // Filter for map files
        $bandoFiles = array_filter($files, function($f) {
            return $f->group_code === 'DUAN_DTC_BANDO';
        });
        // Filter for other legal documents
        $phapLyFiles = array_filter($files, function($f) {
            return $f->group_code === 'DUAN_DTC_TAILIEU';
        });
        ?>

        <div class="block block-themed mt-4">
            <div class="block-header bg-info">
                <h3 class="block-title"><i class="fa fa-paperclip"></i> Tài liệu đính kèm</h3>
            </div>
            <div class="block-content">
                <h5 class="h6 mb-2">Bản đồ ranh dự án</h5>
                <div class="file-upload-group mb-4 p-3">
                    <?php if (!empty($bandoFiles)): ?>
                        <ul class="list-group list-group-flush">
                            <?php foreach ($bandoFiles as $file): ?>
                                <li class="list-group-item bg-transparent px-0 py-2">
                                    <a href="<?= Url::to(['download-file', 'id' => $file->id]) ?>" data-pjax="0" target="_blank" class="text-decoration-none">
                                        <i class="fa fa-file-pdf text-danger me-1"></i>
                                        <span class="fw-medium"><?= Html::encode($file->file_name) ?></span>
                                        <div class="text-muted small ms-3 mt-1">(<?= Yii::$app->formatter->asShortSize($file->file_size) ?>)</div>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="text-muted mb-0 small">Không có bản đồ đính kèm.</p>
                    <?php endif; ?>
                </div>

                <h5 class="h6 mb-2">Đính kèm pháp lý</h5>
                <div class="file-upload-group mb-3 p-3">
                    <?php if (!empty($phapLyFiles)): ?>
                        <ul class="list-group list-group-flush">
                            <?php foreach ($phapLyFiles as $file): ?>
                                <li class="list-group-item bg-transparent px-0 py-2">
                                    <a href="<?= Url::to(['download-file', 'id' => $file->id]) ?>" data-pjax="0" target="_blank" class="text-decoration-none">
                                        <i class="fa fa-paperclip me-1 text-muted"></i>
                                        <span class="fw-medium"><?= Html::encode($file->file_name) ?></span>
                                        <div class="text-muted small ms-3 mt-1">(<?= Yii::$app->formatter->asShortSize($file->file_size) ?>)</div>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="text-muted mb-0 small">Không có tài liệu đính kèm.</p>
                    <?php endif; ?>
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
