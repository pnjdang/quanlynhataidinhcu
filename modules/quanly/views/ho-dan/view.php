<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use app\assets\LeafletAsset;
use app\modules\services\AuthService;
use yii\helpers\Url;

LeafletAsset::register($this);

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\HoDan */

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
        word-wrap: break-word;
    }
    .section-title {
        color: #333;
        font-weight: bold;
        border-bottom: 2px solid #eee;
        padding-bottom: 10px;
        margin-bottom: 20px;
        margin-top: 20px;
        font-size: 1.1rem;
    }
</style>

<div class="row">
    <div class="col-lg-12">
        <div class="block block-themed">
            <div class="block-header">
                <h3 class="block-title">Thông tin chi tiết: <?= Html::encode($model->ten) ?></h3>
                <div class="block-options">
                    <?= Html::a('<i class="fa fa-history me-1"></i> Lịch sử thay đổi', ['/version/index', 'table' => $model::tableName(), 'id' => $model->id], ['class' => 'btn btn-sm btn-alt-info']) ?>
                </div>
            </div>
            <div class="block-content">
                
                <?php if ($model->hasAttribute('lat') && $model->hasAttribute('long') && $model->lat && $model->long): ?>
                <div id="map" style="width: 100%; height: 300px; margin-bottom: 20px; border: 1px solid #ccc;"></div>
                <?php endif; ?>

                <h4 class="section-title"><i class="fa fa-map-marker-alt"></i> Thông tin cá nhân</h4>
                <div class="row">
                    <div class="col-md-4">
                        <div class="view-label">Mã hồ sơ</div>
                        <div class="view-value"><?= Html::encode($model->ma_hs) ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="view-label">Họ và tên</div>
                        <div class="view-value"><?= Html::encode($model->ten) ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="view-label">CCCD/CMND</div>
                        <div class="view-value"><?= Html::encode($model->cccd) ?></div>
                    </div>
                    <div class="col-md-12">
                        <div class="view-label">Thông tin thành viên khác</div>
                        <div class="view-value"><?= Html::encode($model->thanhvien) ?></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="view-label">Địa chỉ thường trú</div>
                        <div class="view-value"><?= Html::encode($model->diachi_thuongtru) ?></div>
                    </div>
                    <div class="col-md-6">
                        <div class="view-label">Địa chỉ giải tỏa</div>
                        <div class="view-value"><?= Html::encode($model->diachi_giaitoa) ?></div>
                    </div>
                </div>

                <h4 class="section-title"><i class="fa fa-map-marker-alt"></i> Thông tin giải tỏa & Vị trí</h4>
                <div class="row">
                    <div class="col-md-4">
                        <div class="view-label">Loại giải tỏa</div>
                        <div class="view-value">
                            <?= isset($model->giaitoa) ? Html::encode($model->giaitoa->ten) : Html::encode($model->giaitoa_id) ?>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="view-label">Vị trí đất</div>
                        <div class="view-value">
                            <?= isset($model->vitridat) ? Html::encode($model->vitridat->ten) : Html::encode($model->vitridat_id) ?>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="view-label">Mô tả vị trí</div>
                        <div class="view-value"><?= Html::encode($model->mota_vitri) ?></div>
                    </div>
                </div>

                <h4 class="section-title"><i class="fa fa-chart-area"></i> Diện tích thu hồi (m²)</h4>
                <div class="row">
                    <div class="col-md-3">
                        <div class="view-label">Số tờ</div>
                        <div class="view-value"><?= Html::encode($model->so_to) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Số thửa</div>
                        <div class="view-value"><?= Html::encode($model->so_thua) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Tổng DT thu hồi</div>
                        <div class="view-value"><?= Html::encode($model->tong_dt_thuhoi) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">DT Đất ở</div>
                        <div class="view-value"><?= Html::encode($model->dt_dat_o) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">DT Đất nông nghiệp</div>
                        <div class="view-value"><?= Html::encode($model->dt_dat_nn) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">DT Đất khác</div>
                        <div class="view-value"><?= Html::encode($model->dt_dat_khac) ?></div>
                    </div>
                </div>

                <h4 class="section-title"><i class="fa fa-home"></i> Diện tích xây dựng (m²)</h4>
                <div class="row">
                    <div class="col-md-3">
                        <div class="view-label">Tổng DT xây dựng</div>
                        <div class="view-value"><?= Html::encode($model->tong_dt_xaydung) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">DT Nhà</div>
                        <div class="view-value"><?= Html::encode($model->dt_nha) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">DT Công trình khác</div>
                        <div class="view-value"><?= Html::encode($model->dt_congtrinh_khac) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">DT Sân</div>
                        <div class="view-value"><?= Html::encode($model->dt_san) ?></div>
                    </div>
                </div>

                <h4 class="section-title"><i class="fa fa-money-bill"></i> Giá trị bồi thường (VNĐ)</h4>
                <div class="row">
                    <div class="col-md-4">
                        <div class="view-label">Giá trị BT Đất ở</div>
                        <div class="view-value"><?= $model->giatri_bt_dat_o ? number_format($model->giatri_bt_dat_o) : 0 ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="view-label">Tổng giá trị BT Đất</div>
                        <div class="view-value"><?= $model->tong_giatri_bt_dat ? number_format($model->tong_giatri_bt_dat) : 0 ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="view-label">Tổng giá trị BT Hỗ trợ</div>
                        <div class="view-value"><?= $model->tong_giatri_bt_ht ? number_format($model->tong_giatri_bt_ht) : 0 ?></div>
                    </div>
                </div>

                <h4 class="section-title"><i class="fa fa-file-alt"></i> Hồ sơ & Tái định cư</h4>
                <div class="row">
                    <div class="col-md-4">
                        <div class="view-label">Loại hồ sơ</div>
                        <div class="view-value">
                             <?= isset($model->hoso) ? Html::encode($model->hoso->ten) : Html::encode($model->hoso_id) ?>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="view-label">Tiêu chuẩn TĐC</div>
                        <div class="view-value"><?= Html::encode($model->tieuchuan_tdc) ?></div>
                    </div>
                </div>
                
                <div class="row">
                     <div class="col-md-12">
                        <div class="view-label">Ghi chú</div>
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

                <?php 
                $dotDangkys = \app\modules\quanly\models\DotDangky::find()
                    ->innerJoin('dot_hodan', 'dot_hodan.dot_id = dot_dangky.id')
                    ->where(['dot_hodan.hodan_id' => $model->id])
                    ->all();
                if (!empty($dotDangkys)): 
                ?>
                <h4 class="section-title"><i class="fa fa-calendar-alt"></i> Thông tin Đợt đăng ký TĐC</h4>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-vcenter">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" style="width: 50px;">STT</th>
                                <th>Tên đợt</th>
                                <th>Dự án TĐC</th>
                                <th>Thời hạn</th>
                                <th>Ghi chú</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($dotDangkys as $index => $dot): ?>
                            <tr>
                                <td class="text-center"><?= $index + 1 ?></td>
                                <td>
                                    <strong>
                                        <?= Html::a(Html::encode($dot->ten), ['/quanly/dot-dangky/view', 'id' => $dot->id], [
                                            'target' => '_blank',
                                            'data-pjax' => 0,
                                            'class' => 'text-decoration-none fw-bold'
                                        ]) ?>
                                    </strong>
                                </td>
                                <td><?= Html::encode($dot->duanDtc ? $dot->duanDtc->ten : '') ?></td>
                                <td><?= $dot->thoihan ? Yii::$app->formatter->asDate($dot->thoihan, 'php:d/m/Y') : '' ?></td>
                                <td><?= Html::encode($dot->ghichu) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>

                <div class="row mb-3 mt-3">
                    <div class="col-lg-12">
                        <?php if (!Yii::$app->request->isAjax){ ?>
                            <?php if (AuthService::canRoute('update')): ?>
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
</div>

<?php if ($model->hasAttribute('lat') && $model->hasAttribute('long') && $model->lat && $model->long): ?>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var lat = <?= $model->lat ?>;
        var long = <?= $model->long ?>;
        var defaultPos = [lat, long];
        
        var map = L.map('map').setView(defaultPos, 15);

        L.tileLayer('https://bando.tphcm.gov.vn/service/gisp/tile/HCMGIS/{z}/{x}/{y}', {
            attribution: 'Bản đồ TP.HCM',
            maxZoom: 20
        }).addTo(map);

        L.marker(defaultPos).addTo(map)
            .bindPopup("<b><?= Html::encode($model->ten) ?></b><br><?= Html::encode($model->diachi_giaitoa) ?>")
            .openPopup();
        
        setTimeout(function(){ map.invalidateSize(); }, 500);
    });
</script>
<?php endif; ?>
