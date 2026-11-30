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

<div class="du-an-view">
    <div class="row mb-4">
        <!-- Thông tin dự án và quy mô (col-lg-8) -->
        <div class="col-lg-8">
            
            <!-- Block Thông tin chung -->
            <div class="block block-themed mb-4">
                <div class="block-header bg-primary">
                    <h3 class="block-title"><i class="fa fa-info-circle me-1"></i> Thông tin chung</h3>
                    <div class="block-options">
                        <?= Html::a('<i class="fa fa-history me-1"></i> Lịch sử thay đổi', ['/version/index', 'table' => $model::tableName(), 'id' => $model->id], ['class' => 'btn btn-sm btn-alt-info text-white']) ?>
                    </div>
                </div>
                <div class="block-content p-0">
                    <table class="table table-borderless table-striped table-vcenter mb-0">
                        <tbody>
                            <tr>
                                <th style="width: 25%;" class="ps-4"><?= $model->getAttributeLabel('ten') ?></th>
                                <td class="fw-semibold text-primary"><?= Html::encode($model->ten) ?></td>
                            </tr>
                            <tr>
                                <th class="ps-4"><?= $model->getAttributeLabel('ma') ?></th>
                                <td><?= Html::encode($model->ma) ?></td>
                            </tr>
                            <tr>
                                <th class="ps-4"><?= $model->getAttributeLabel('chudautu') ?></th>
                                <td><?= Html::encode($model->chudautu) ?></td>
                            </tr>
                            <tr>
                                <th class="ps-4"><?= $model->getAttributeLabel('loai') ?></th>
                                <td><?= Html::encode($model->loai) ?></td>
                            </tr>
                            <tr>
                                <th class="ps-4"><?= $model->getAttributeLabel('ghichu') ?></th>
                                <td><?= nl2br(Html::encode($model->ghichu)) ?></td>
                            </tr>
                            <tr>
                                <th class="ps-4">Người tạo</th>
                                <td><?= Html::encode($model->createdUser ? $model->createdUser->username : $model->created_by) ?></td>
                            </tr>
                            <tr>
                                <th class="ps-4">Ngày tạo</th>
                                <td><?= $model->created_at ? Yii::$app->formatter->asDate($model->created_at, 'php:d/m/Y H:i:s') : '' ?></td>
                            </tr>
                            <tr>
                                <th class="ps-4">Người sửa</th>
                                <td><?= Html::encode($model->updatedUser ? $model->updatedUser->username : $model->updated_by) ?></td>
                            </tr>
                            <tr>
                                <th class="ps-4">Ngày sửa</th>
                                <td><?= $model->updated_at ? Yii::$app->formatter->asDate($model->updated_at, 'php:d/m/Y H:i:s') : '' ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Block Quy mô - Số lượng -->
            <div class="block block-themed mb-4">
                <div class="block-header bg-info">
                    <h3 class="block-title"><i class="fa fa-chart-pie me-1"></i> Quy mô - Số lượng</h3>
                </div>
                <div class="block-content block-content-full">
                    <div class="row text-center">
                        <div class="col-md-6 border-end">
                            <h5 class="mb-3 text-success"><i class="fa fa-building me-1"></i> QUỸ CĂN HỘ</h5>
                            <div class="row">
                                
                                <div class="col-6 mb-3">
                                    <div class="fs-sm fw-bold text-muted text-uppercase mb-1">Số lượng</div>
                                    <div class="fs-4 text-info"><?= number_format($countCanHo) ?></div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="fs-sm fw-bold text-muted text-uppercase mb-1">Trống</div>
                                    <div class="fs-5 text-success"><?= number_format($countCanHoDaBoTri + $countCanHoChuaBoTri) ?></div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="fs-sm fw-bold text-muted text-uppercase mb-1">Có QĐ</div>
                                    <div class="fs-5 text-warning"><?= number_format($countCanHoDaBoTri) ?></div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="fs-sm fw-bold text-muted text-uppercase mb-1">Chưa QĐ</div>
                                    <div class="fs-5 text-danger"><?= number_format($countCanHoChuaBoTri) ?></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h5 class="mb-3 text-warning"><i class="fa fa-map me-1"></i> QUỸ NỀN ĐẤT</h5>
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <div class="fs-sm fw-bold text-muted text-uppercase mb-1">Số lượng</div>
                                    <div class="fs-4 text-info"><?= number_format($countNenDat) ?></div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="fs-sm fw-bold text-muted text-uppercase mb-1">Trống</div>
                                    <div class="fs-5 text-success"><?= number_format($countNenDatDaBoTri + $countNenDatChuaBoTri) ?></div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="fs-sm fw-bold text-muted text-uppercase mb-1">Có QĐ</div>
                                    <div class="fs-5 text-warning"><?= number_format($countNenDatDaBoTri) ?></div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="fs-sm fw-bold text-muted text-uppercase mb-1">Chưa QĐ</div>
                                    <div class="fs-5 text-danger"><?= number_format($countNenDatChuaBoTri) ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
        <div class="col-12">
            <!-- Bảng Chung cư -->
            <div class="block block-themed mb-4">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title"><i class="fa fa-building me-1"></i> Danh sách Chung cư thuộc dự án (<?= number_format($countChungCu) ?>)</h3>
                    <div class="block-options">
                        <?= Html::a('<i class="fa fa-plus me-1"></i> Thêm mới Chung cư', ['/quanly/chung-cu/create', 'duan_id' => $model->id], ['class' => 'btn btn-sm btn-success', 'target' => '_blank']) ?>
                    </div>
                </div>
                <div class="block-content p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-vcenter mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center" style="width: 50px;">STT</th>
                                    <th>Tên Chung cư</th>
                                    <th>Địa chỉ</th>
                                    <th class="text-center">Tổng số căn</th>
                                    <th class="text-center">Còn trống</th>
                                    <th class="text-center" style="width: 100px;">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($model->chungCus)): ?>
                                    <?php foreach ($model->chungCus as $index => $chungCu): ?>
                                        <?php
                                            $tongSoCanho = $chungCu->getCanHos()->where(['status' => 1])->count();
                                            $canHoDaBoTri = $chungCu->getCanHos()->where(['status' => 1, 'tiendo_id' => 3])->count();
                                            $canHoChuaBoTri = $chungCu->getCanHos()->where(['status' => 1, 'tiendo_id' => [1, 4]])->count();
                                            $slTrong = $canHoDaBoTri + $canHoChuaBoTri;
                                        ?>
                                        <tr>
                                            <td class="text-center"><?= $index + 1 ?></td>
                                            <td class="fw-semibold"><?= Html::encode($chungCu->ten_chungcu) ?></td>
                                            <td><?= Html::encode($chungCu->diachi) ?></td>
                                            <td class="text-center"><?= Html::encode($tongSoCanho) ?></td>
                                            <td class="text-center"><?= Html::encode($slTrong) ?></td>
                                            <td class="text-center">
                                                <?= Html::a('<i class="fa fa-eye"></i>', ['/quanly/chung-cu/view', 'id' => $chungCu->id], ['class' => 'btn btn-sm btn-info', 'title' => 'Xem chi tiết', 'target' => '_blank']) ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-3">Chưa có chung cư nào thuộc dự án này.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Bảng Khu TĐC -->
            <div class="block block-themed mb-4">
                <div class="block-header bg-warning">
                    <h3 class="block-title"><i class="fa fa-map me-1"></i> Danh sách Khu TĐC thuộc dự án (<?= number_format($countKhuTdc) ?>)</h3>
                    <div class="block-options">
                        <?= Html::a('<i class="fa fa-plus me-1"></i> Thêm mới Khu TĐC', ['/quanly/khu-tdc/create', 'duan_id' => $model->id], ['class' => 'btn btn-sm btn-success', 'target' => '_blank']) ?>
                    </div>
                </div>
                <div class="block-content p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-vcenter mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center" style="width: 50px;">STT</th>
                                    <th>Tên Khu TĐC</th>
                                    <th>Địa chỉ</th>
                                    <th class="text-center">Tổng số nền</th>
                                    <th class="text-center">Còn trống</th>
                                    <th class="text-center" style="width: 100px;">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($model->khuTdcs)): ?>
                                    <?php foreach ($model->khuTdcs as $index => $khuTdc): ?>
                                        <?php
                                            $tongSoNen = $khuTdc->getNenDats()->where(['status' => 1])->count();
                                            $nenDatDaBoTri = $khuTdc->getNenDats()->where(['status' => 1, 'tiendo_id' => 3])->count();
                                            $nenDatChuaBoTri = $khuTdc->getNenDats()->where(['status' => 1, 'tiendo_id' => [1, 4]])->count();
                                            $slTrong = $nenDatDaBoTri + $nenDatChuaBoTri;
                                        ?>
                                        <tr>
                                            <td class="text-center"><?= $index + 1 ?></td>
                                            <td class="fw-semibold"><?= Html::encode($khuTdc->ten_khu ?? '') ?></td>
                                            <td><?= Html::encode($khuTdc->diachi ?? '') ?></td>
                                            <td class="text-center"><?= Html::encode($tongSoNen) ?></td>
                                            <td class="text-center"><?= Html::encode($slTrong) ?></td>
                                            <td class="text-center">
                                                <?= Html::a('<i class="fa fa-eye"></i>', ['/quanly/khu-tdc/view', 'id' => $khuTdc->id], ['class' => 'btn btn-sm btn-info', 'title' => 'Xem chi tiết', 'target' => '_blank']) ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-3">Chưa có khu TĐC nào thuộc dự án này.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
           
            
            <!-- Nút thao tác -->
            <?php if (!Yii::$app->request->isAjax): ?>
                <div class="mb-4">
                    <?= Html::a('<i class="fa fa-angle-left me-1"></i> Quay lại', ['index'], ['class' => 'btn btn-secondary']) ?>
                    <?= Html::a('<i class="fa fa-history me-1"></i> Lịch sử thay đổi', ['/version/index', 'table' => $model::tableName(), 'id' => $model->id], ['class' => 'btn btn-info text-white ms-2']) ?>
                    <?php if (AuthService::canRoute('update')): ?>
                        <?= Html::a('<i class="fa fa-pen me-1"></i> Cập nhật', ['update', 'id' => $model->id], ['class' => 'btn btn-warning float-end']) ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Bản đồ bên phải (col-lg-4) -->
        <div class="col-lg-4">
            <div class="block block-themed mb-4">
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

             <!-- Block Đính kèm pháp lý -->
            <div class="block block-themed mb-4">
                <div class="block-header bg-success">
                    <h3 class="block-title"><i class="fa fa-file-contract me-1"></i> Đính kèm pháp lý</h3>
                </div>
                <div class="block-content">
                    <?php if (!empty($files)): ?>
                        <ul class="list-group list-group-flush mb-3">
                            <?php foreach ($files as $file): ?>
                                <li class="list-group-item px-0 py-1">
                                    <a href="<?= Url::to(['download-file', 'id' => $file->id]) ?>" target="_blank" class="text-decoration-none fw-semibold">
                                        <i class="fa fa-paperclip me-1"></i> <?= Html::encode($file->file_name) ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="text-muted mb-3">Không có tệp đính kèm.</p>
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
            <?php
            $diachi = implode(', ', array_filter([$model->so_nha, $model->ten_duong, $model->phuongxa ? $model->phuongxa->ten : '']));
            ?>
            .bindPopup("<b><?= Html::encode($model->ten) ?></b><br><?= Html::encode($diachi) ?>")
            .openPopup();
        <?php endif; ?>
        
        setTimeout(function(){ map.invalidateSize(); }, 500);
    });
</script>
