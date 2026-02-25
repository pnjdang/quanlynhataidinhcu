<?php

use yii\helpers\Html;
use app\modules\quanly\models\DotHodan;
use app\modules\quanly\models\DotCanho;
use app\assets\LeafletAsset;

LeafletAsset::register($this);

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\DotDangky */

$this->title = $model->ten;
$this->params['breadcrumbs'][] = ['label' => 'Đợt đăng ký', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$duan = $model->duanDtc; 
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
                <h3 class="block-title">Thông tin chi tiết: <?= Html::encode($model->ten) ?></h3>
            </div>
            <div class="block-content">
                
                <?php if ($duan && isset($duan->lat) && isset($duan->long) && $duan->lat && $duan->long): ?>
                <div id="map" style="width: 100%; height: 300px; margin-bottom: 20px; border: 1px solid #ccc;"></div>
                <?php endif; ?>

                <div class="row">
                    <div class="col-md-6">
                        <div class="view-label">Tên đợt đăng ký</div>
                        <div class="view-value"><?= Html::encode($model->ten) ?></div>
                    </div>
                    <div class="col-md-6">
                        <div class="view-label">Dự án</div>
                        <div class="view-value">
                            <?= $duan ? Html::a(Html::encode($duan->ten), ['/quanly/duan-dtc/view', 'id' => $duan->id], ['target' => '_blank']) : '(Chưa chọn dự án)' ?>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="view-label">Số hộ dân</div>
                        <div class="view-value">
                            <?php 
                                echo DotHodan::find()->where(['dot_id' => $model->id])->count();
                            ?>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="view-label">Số căn hộ</div>
                        <div class="view-value">
                            <?php 
                                echo DotCanho::find()->where(['dot_id' => $model->id])->count();
                            ?>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="view-label">Số nền đất</div>
                        <div class="view-value">
                            <?php 
                                echo (new \yii\db\Query())->from('dot_nendat')->where(['dot_id' => $model->id])->count();
                            ?>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="view-label">Trạng thái</div>
                        <div class="view-value">
                            <?= $model->status == 1 ? '<span class="badge bg-success">Kích hoạt</span>' : '<span class="badge bg-secondary">Đóng</span>' ?>
                        </div>
                    </div>
                </div>
                
                <div class="row mb-3 mt-3">
                    <div class="col-lg-12">
                        <?php if (!Yii::$app->request->isAjax){ ?>
                            <?= Html::a('<i class="fa fa-pen"></i> Cập nhật', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
                            <?= Html::a('<i class="fa fa-users"></i> DS Hộ dân', ['step2', 'id' => $model->id], ['class' => 'btn btn-info']) ?>
                            <?= Html::a('<i class="fa fa-building"></i> DS Căn hộ/Nền', ['step3', 'id' => $model->id], ['class' => 'btn btn-warning']) ?>
                            <?= Html::a('<i class="fa fa-check"></i> Kết quả', ['step4', 'id' => $model->id], ['class' => 'btn btn-success']) ?>
                            <?= Html::a('<i class="fa fa-angle-left"></i> Quay lại', ['index'], ['class' => 'btn btn-outline-secondary float-end']) ?>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if ($duan && isset($duan->lat) && isset($duan->long) && $duan->lat && $duan->long): ?>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var lat = <?= $duan->lat ?>;
        var long = <?= $duan->long ?>;
        var defaultPos = [lat, long];
        
        var map = L.map('map').setView(defaultPos, 15);

        L.tileLayer('https://bando.tphcm.gov.vn/service/gisp/tile/HCMGIS/{z}/{x}/{y}', {
            attribution: 'Bản đồ TP.HCM',
            maxZoom: 20
        }).addTo(map);

        L.marker(defaultPos).addTo(map)
            .bindPopup("<b><?= Html::encode($duan->ten) ?></b><br><?= Html::encode($duan->diachi) ?>")
            .openPopup();
        
        setTimeout(function(){ map.invalidateSize(); }, 500);
    });
</script>
<?php endif; ?>