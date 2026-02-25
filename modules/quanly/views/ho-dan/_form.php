<?php
use kartik\form\ActiveForm;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use kartik\select2\Select2;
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

                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'ten')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-3">
                        <?= $form->field($model, 'ma_hs')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-3">
                        <?= $form->field($model, 'cccd')->textInput(['maxlength' => true]) ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'diachi_thuongtru')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'diachi_giaitoa')->textInput(['maxlength' => true]) ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3">
                        <?= $form->field($model, 'giaitoa_id')->widget(Select2::class, [
                            'data' => isset($danhmuc['loaigiaitoa']) ? ArrayHelper::map($danhmuc['loaigiaitoa'], 'id', 'ten') : [],
                            'options' => ['placeholder' => 'Chọn loại giải tỏa'],
                            'pluginOptions' => ['allowClear' => true]
                        ]) ?>
                    </div>
                    <div class="col-md-3">
                        <?= $form->field($model, 'vitridat_id')->widget(Select2::class, [
                            'data' => isset($danhmuc['vitridat']) ? ArrayHelper::map($danhmuc['vitridat'], 'id', 'ten') : [],
                            'options' => ['placeholder' => 'Chọn vị trí đất'],
                            'pluginOptions' => ['allowClear' => true]
                        ]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'mota_vitri')->textInput(['maxlength' => true]) ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3">
                        <?= $form->field($model, 'tong_dt_thuhoi')->textInput(['type' => 'number', 'step' => '0.01']) ?>
                    </div>
                    <div class="col-md-3">
                        <?= $form->field($model, 'dt_dat_o')->textInput(['type' => 'number', 'step' => '0.01']) ?>
                    </div>
                    <div class="col-md-3">
                        <?= $form->field($model, 'dt_dat_nn')->textInput(['type' => 'number', 'step' => '0.01']) ?>
                    </div>
                    <div class="col-md-3">
                        <?= $form->field($model, 'dt_dat_khac')->textInput(['type' => 'number', 'step' => '0.01']) ?>
                    </div>
                </div>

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

                <div class="row">
                    <div class="col-md-3">
                        <?= $form->field($model, 'giatri_bt_dat_o')->textInput(['type' => 'number', 'step' => '1000']) ?>
                    </div>
                    <div class="col-md-3">
                        <?= $form->field($model, 'tong_giatri_bt_dat')->textInput(['type' => 'number', 'step' => '1000']) ?>
                    </div>
                    <div class="col-md-3">
                        <?= $form->field($model, 'tong_giatri_bt_ht')->textInput(['type' => 'number', 'step' => '1000']) ?>
                    </div>
                    <div class="col-md-3">
                        <?= $form->field($model, 'hoso_id')->widget(Select2::class, [
                            'data' => isset($danhmuc['loaihoso']) ? ArrayHelper::map($danhmuc['loaihoso'], 'id', 'ten') : [],
                            'options' => ['placeholder' => 'Chọn loại hồ sơ'],
                            'pluginOptions' => ['allowClear' => true]
                        ]) ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <?= $form->field($model, 'tieuchuan_tdc')->textarea(['rows' => 2]) ?>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-12">
                        <h3>Tài liệu đính kèm</h3>
                        <div class="file-upload-group">
                            <div class="form-group">
                                <?= Html::fileInput('tai_lieu[]', null, ['class' => 'form-control', 'multiple' => true]) ?>
                            </div>
                        </div>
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