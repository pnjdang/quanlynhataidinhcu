<?php
use kartik\form\ActiveForm;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use app\assets\LeafletAsset;

LeafletAsset::register($this);

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\HoDan */
/* @var $form kartik\form\ActiveForm */

$requestedAction = Yii::$app->requestedAction;
$controller = $requestedAction->controller;
$label = isset($controller->label) ? $controller->label : [];

$this->title = (isset($label[$requestedAction->id]) ? $label[$requestedAction->id] : $this->title) . ' ' . (isset($controller->title) ? $controller->title : 'Hộ dân');
$this->params['breadcrumbs'][] = ['label' => (isset($label['index']) ? $label['index'] : 'Danh sách') . ' ' . (isset($controller->title) ? $controller->title : 'Hộ dân'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<style>
    label {
        display: block;
        margin-bottom: 5px;
        font-weight: 600;
    }
    .file-upload-group {
        border: 2px dashed #ddd;
        padding: 15px;
        background: #fafafa;
        border-radius: 4px;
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
        <?php $form = ActiveForm::begin(['id' => 'ho-dan-form', 'options' => ['enctype' => 'multipart/form-data']]); ?>

        <div class="block block-themed">
            <div class="block-header">
                <h3 class="block-title"><?= Html::encode($this->title) ?></h3>
            </div>
            <div class="block-content">
                
                <?php if($model->hasAttribute('lat') && $model->hasAttribute('long')): ?>
                <div id="map" style="width: 100%; height: 300px; margin-bottom: 20px; border: 1px solid #ccc;"></div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <?= $form->field($model, 'lat')->textInput(['id' => 'input-lat', 'placeholder' => 'Nhập vĩ độ'])->label('Vĩ độ') ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'long')->textInput(['id' => 'input-long', 'placeholder' => 'Nhập kinh độ'])->label('Kinh độ') ?>
                    </div>
                </div>
                <hr>
                <?php endif; ?>

                <h4 class="section-title"><i class="fa fa-user"></i> Thông tin cá nhân</h4>
                <div class="row">
                        <div class="col-md-4">
                            <?= $form->field($model, 'ma_hs')->textInput(['maxlength' => true]) ?>
                        </div>
                        <div class="col-md-4">
                            <?= $form->field($model, 'ten')->textInput(['maxlength' => true]) ?>
                        </div>
                        <div class="col-md-4">
                            <?= $form->field($model, 'cccd')->widget(\yii\widgets\MaskedInput::class, [
                                'mask' => '999999999999',
                            ]) ?>
                        </div>
                        <div class="col-md-4">
                            <?= $form->field($model, 'dienthoai')->widget(\yii\widgets\MaskedInput::class, [
                                'mask' => ['9999 999 999', '9999 999 999 9'],
                            ]) ?>
                        </div>
                        <div class="col-md-4">
                            <?= $form->field($model, 'email')->textInput(['maxlength' => true, 'type' => 'email']) ?>
                        </div>
                        <div class="col-md-12">
                            <?= $form->field($model, 'thanhvien')->textarea(['rows' => 3, 'placeholder' => "Họ và tên - số CCCD - quan hệ với người đại diện.\nVí dụ: (Nguyễn Thị A - 049xxxxxxx89 - Vợ)."]) ?>
                        </div>

                        <div class="col-md-6">
                            <?= $form->field($model, 'diachi_thuongtru')->textInput(['maxlength' => true]) ?>
                        </div>
                        <div class="col-md-6">
                            <?= $form->field($model, 'diachi_giaitoa')->textInput(['maxlength' => true]) ?>
                        </div>
                </div>

                <h4 class="section-title"><i class="fa fa-map-marker-alt"></i> Thông tin giải tỏa & Vị trí</h4>
                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'giaitoa_id')->dropDownList(
                            isset($danhmuc['loaigiaitoa']) ? ArrayHelper::map($danhmuc['loaigiaitoa'], 'id', 'ten') : [],
                            ['prompt' => 'Chọn loại giải tỏa', 'class' => 'form-select']
                        ) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'vitridat_id')->dropDownList(
                            isset($danhmuc['vitridat']) ? ArrayHelper::map($danhmuc['vitridat'], 'id', 'ten') : [],
                            ['prompt' => 'Chọn vị trí đất', 'class' => 'form-select']
                        ) ?>
                    </div>
                    <div class="col-md-12">
                        <?= $form->field($model, 'mota_vitri')->textarea(['rows' => 3, 'placeholder' => "Mô tả chi tiết vị trí đất"]) ?>
                    </div>
                </div>

                <h4 class="section-title"><i class="fa fa-chart-area"></i> Diện tích thu hồi (m²)</h4>
                <div class="row">
                    <div class="col-md-2">
                        <?= $form->field($model, 'so_to')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-2">
                        <?= $form->field($model, 'so_thua')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-2">
                        <?= $form->field($model, 'tong_dt_thuhoi')->textInput(['type' => 'number', 'step' => '0.01']) ?>
                    </div>
                    <div class="col-md-2">
                        <?= $form->field($model, 'dt_dat_o')->textInput(['type' => 'number', 'step' => '0.01']) ?>
                    </div>
                    <div class="col-md-2">
                        <?= $form->field($model, 'dt_dat_nn')->textInput(['type' => 'number', 'step' => '0.01']) ?>
                    </div>
                    <div class="col-md-2">
                        <?= $form->field($model, 'dt_dat_khac')->textInput(['type' => 'number', 'step' => '0.01']) ?>
                    </div>
                </div>

                <h4 class="section-title"><i class="fa fa-home"></i> Diện tích xây dựng (m²)</h4>
                <div class="row">
                    <div class="col-md-3">
                        <?= $form->field($model, 'tong_dt_xaydung')->textInput(['type' => 'number', 'step' => '0.01']) ?>
                    </div>
                    <div class="col-md-3">
                        <?= $form->field($model, 'dt_nha')->textInput(['type' => 'number', 'step' => '0.01']) ?>
                    </div>
                    <div class="col-md-3">
                        <?= $form->field($model, 'dt_congtrinh_khac')->textInput(['type' => 'number', 'step' => '0.01']) ?>
                    </div>
                    <div class="col-md-3">
                        <?= $form->field($model, 'dt_san')->textInput(['type' => 'number', 'step' => '0.01']) ?>
                    </div>
                </div>

                <h4 class="section-title"><i class="fa fa-money-bill"></i> Giá trị bồi thường (VNĐ)</h4>
                <div class="row">
                    <div class="col-md-4">
                        <?= $form->field($model, 'giatri_bt_dat_o')->textInput(['type' => 'number', 'step' => '1000']) ?>
                    </div>
                    <div class="col-md-4">
                        <?= $form->field($model, 'tong_giatri_bt_dat')->textInput(['type' => 'number', 'step' => '1000']) ?>
                    </div>
                    <div class="col-md-4">
                        <?= $form->field($model, 'tong_giatri_bt_ht')->textInput(['type' => 'number', 'step' => '1000']) ?>
                    </div>
                </div>

                <h4 class="section-title"><i class="fa fa-file-alt"></i> Hồ sơ & Tái định cư</h4>
                <div class="row">
                    <div class="col-md-4">
                        <?= $form->field($model, 'hoso_id')->dropDownList(
                            isset($danhmuc['loaihoso']) ? ArrayHelper::map($danhmuc['loaihoso'], 'id', 'ten') : [],
                            ['prompt' => 'Chọn loại hồ sơ', 'class' => 'form-select']
                        ) ?>
                    </div>
                    <div class="col-md-8">
                        <?= $form->field($model, 'tieuchuan_tdc')->textarea(['rows' => 2]) ?>
                    </div>
                    <div class="col-md-12">
                        <?= $form->field($model, 'ghichu')->textarea(['rows' => 3]) ?>
                    </div>
                </div>
                
                <div class="row mb-3 mt-3">
                    <div class="col-lg-12">
                        <?php if (!Yii::$app->request->isAjax){ ?>
                            <?= Html::submitButton('<i class="fa fa-save"></i> Lưu', ['class' => 'btn btn-primary float-start']) ?>
                            <?= Html::a('<i class="fa fa-angle-left"></i> Quay lại', ['index'], ['class' => 'btn btn-outline-secondary float-end']) ?>
                        <?php } else { ?>
                            <?= Html::submitButton('<i class="fa fa-save"></i> Lưu', ['class' => 'btn btn-primary']) ?>
                        <?php } ?>
                    </div>
                </div>

            </div>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>

<?php if($model->hasAttribute('lat') && $model->hasAttribute('long')): ?>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var defaultPos = [10.7769, 106.7009];
        var latInput = document.getElementById('input-lat');
        var longInput = document.getElementById('input-long');
        
        if(latInput && longInput && latInput.value && longInput.value) {
            defaultPos = [parseFloat(latInput.value), parseFloat(longInput.value)];
        }
        
        var map = L.map('map').setView(defaultPos, 13);

        L.tileLayer('https://bando.tphcm.gov.vn/service/gisp/tile/HCMGIS/{z}/{x}/{y}', {
            attribution: 'Bản đồ TP.HCM',
            maxZoom: 20
        }).addTo(map);

        var marker = L.marker(defaultPos, {draggable: true}).addTo(map);
        
        if(latInput && longInput && (!latInput.value || !longInput.value)) {
             marker.bindPopup("Kéo thả để chọn vị trí").openPopup();
        }

        marker.on('dragend', function(e) {
            var latlng = marker.getLatLng();
            if(latInput) latInput.value = latlng.lat.toFixed(6);
            if(longInput) longInput.value = latlng.lng.toFixed(6);
        });

        function updateMarker() {
            var lat = parseFloat(latInput.value);
            var lng = parseFloat(longInput.value);
            
            if (!isNaN(lat) && !isNaN(lng)) {
                var newLatLng = [lat, lng];
                marker.setLatLng(newLatLng);
                map.panTo(newLatLng);
            }
        }

        if(latInput) latInput.addEventListener('change', updateMarker);
        if(longInput) longInput.addEventListener('change', updateMarker);
        
        setTimeout(function(){ map.invalidateSize(); }, 500);
    });
</script>
<?php endif; ?>