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
                <div class="block-options">
                    <?= Html::a('<i class="fa fa-history me-1"></i> Lịch sử thay đổi', ['/version/index', 'table' => $model::tableName(), 'id' => $model->id], ['class' => 'btn btn-sm btn-alt-info']) ?>
                </div>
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
                            <th class="bg-light"><?= $model->getAttributeLabel('truonghop_dacbiet') ?></th>
                            <td><?= $model->truonghop_dacbiet ? '<span class="badge bg-danger">Có</span>' : '<span class="badge bg-secondary">Không</span>' ?></td>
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

                <h4 class="mt-4 mb-3 border-bottom pb-2"><i class="fa fa-chart-pie text-primary me-1"></i> Địa điểm tái định cư</h4>
                <div class="row">
                    <!-- Bảng Chung cư -->
                    <div class="col-md-6 mb-4">
                        <div class="block block-rounded block-bordered mb-0 h-100">
                            <div class="block-header bg-primary-dark">
                                <h5 class="block-title text-white mb-0"><i class="fa fa-building me-1"></i> Chung cư</h5>
                            </div>
                            <div class="block-content">
                                <?php
                                $canhoQuery = (new \yii\db\Query())
                                    ->select([
                                        'id' => 'cc.id',
                                        'ten_chungcu' => 'cc.ten_chungcu',
                                        'count' => 'COUNT(ch.id)'
                                    ])
                                    ->from('dot_canho dc')
                                    ->innerJoin('can_ho ch', 'ch.id = dc.canho_id')
                                    ->innerJoin('chung_cu cc', 'cc.id = ch.chungcu_id')
                                    ->innerJoin('dot_dangky dd', 'dd.id = dc.dot_id')
                                    ->where([
                                        'dd.duan_id' => $model->id,
                                        'dd.status' => 1,
                                        'dc.status' => 1,
                                        'ch.status' => 1,
                                        'cc.status' => 1,
                                    ])
                                    ->groupBy('cc.id, cc.ten_chungcu')
                                    ->all();
                                
                                $totalCanho = 0;
                                ?>
                                <table class="table table-bordered table-striped table-vcenter">
                                    <thead>
                                        <tr>
                                            <th>Tên chung cư</th>
                                            <th class="text-center" style="width: 150px;">Số lượng căn hộ</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($canhoQuery)): ?>
                                            <tr>
                                                <td colspan="2" class="text-center text-muted py-4">Chưa phân bổ căn hộ nào</td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($canhoQuery as $item): ?>
                                                <?php $totalCanho += (int)$item['count']; ?>
                                                <tr>
                                                    <td><?= Html::a(Html::encode($item['ten_chungcu']), ['/quanly/can-ho/index', 'CanHoSearch[chungcu_id]' => $item['ten_chungcu'], 'CanHoSearch[duan_dtc_ids][]' => $model->id], ['target' => '_blank', 'data-pjax' => 0]) ?></td>
                                                    <td class="text-center fw-semibold text-primary"><?= number_format($item['count']) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                            <tr class="table-info fw-bold">
                                                <td>Tổng cộng</td>
                                                <td class="text-center text-primary"><?= number_format($totalCanho) ?></td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Bảng Khu hạ tầng kỹ thuật -->
                    <div class="col-md-6 mb-4">
                        <div class="block block-rounded block-bordered mb-0 h-100">
                            <div class="block-header bg-success">
                                <h5 class="block-title text-white mb-0"><i class="fa fa-map me-1"></i> Khu hạ tầng kỹ thuật</h5>
                            </div>
                            <div class="block-content">
                                <?php
                                $nendatQuery = (new \yii\db\Query())
                                    ->select([
                                        'id' => 'kt.id',
                                        'ten_khu' => 'kt.ten_khu',
                                        'count' => 'COUNT(nd.id)'
                                    ])
                                    ->from('dot_nendat dn')
                                    ->innerJoin('nen_dat nd', 'nd.id = dn.nendat_id')
                                    ->innerJoin('khu_tdc kt', 'kt.id = nd.khu_tdc_id')
                                    ->innerJoin('dot_dangky dd', 'dd.id = dn.dot_id')
                                    ->where([
                                        'dd.duan_id' => $model->id,
                                        'dd.status' => 1,
                                        'dn.status' => 1,
                                        'nd.status' => 1,
                                        'kt.status' => 1,
                                    ])
                                    ->groupBy('kt.id, kt.ten_khu')
                                    ->all();
                                
                                $totalNendat = 0;
                                ?>
                                <table class="table table-bordered table-striped table-vcenter">
                                    <thead>
                                        <tr>
                                            <th>Tên khu hạ tầng kỹ thuật</th>
                                            <th class="text-center" style="width: 150px;">Số lượng nền đất</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($nendatQuery)): ?>
                                            <tr>
                                                <td colspan="2" class="text-center text-muted py-4">Chưa phân bổ nền đất nào</td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($nendatQuery as $item): ?>
                                                <?php $totalNendat += (int)$item['count']; ?>
                                                <tr>
                                                    <td><?= Html::a(Html::encode($item['ten_khu']), ['/quanly/khu-tdc/view', 'id' => $item['id']], ['target' => '_blank', 'data-pjax' => 0]) ?></td>
                                                    <td class="text-center fw-semibold text-success"><?= number_format($item['count']) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                            <tr class="table-success fw-bold">
                                                <td>Tổng cộng</td>
                                                <td class="text-center text-success"><?= number_format($totalNendat) ?></td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mb-3 mt-3">
                    <div class="col-lg-12">
                        <?php if (!Yii::$app->request->isAjax){ ?>
                            <?php if (!AuthService::isKhach()): ?>
                                <?= Html::a('<i class="fa fa-pen"></i> Cập nhật', ['update', 'id' => $model->id], ['class' => 'btn btn-primary float-start']) ?>                            
                            <?php endif; ?>
                            <?= Html::a('<i class="fa fa-history me-1"></i> Lịch sử thay đổi', ['/version/index', 'table' => $model::tableName(), 'id' => $model->id], ['class' => 'btn btn-info text-white float-start ms-2']) ?>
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
