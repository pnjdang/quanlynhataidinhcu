<?php
use kartik\form\ActiveForm;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use kartik\select2\Select2;
use app\assets\LeafletAsset;
use kartik\switchinput\SwitchInput;

LeafletAsset::register($this);

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\DuAn */
/* @var $form kartik\form\ActiveForm */

$requestedAction = Yii::$app->requestedAction;
$controller = $requestedAction->controller;
$label = $controller->label;

$this->title = $label[$requestedAction->id] . ' ' . $controller->title;
$this->params['breadcrumbs'][] = ['label' => $label['index'] . ' ' . $controller->title, 'url' => Url::to(['index'])];
$this->params['breadcrumbs'][] = $this->title;
?>

<style>
    /* Forms */
        
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .file-upload-group {
            border: 2px dashed var(--border-color);
            padding: 15px;
            background: #fafafa;
            border-radius: 4px;
        }
</style>

<div class="row">
    <div class="col-lg-12">
        <?php $form = ActiveForm::begin(['id' => 'du-an-form', 'options' => ['enctype' => 'multipart/form-data']]); ?>

        <div class="block block-themed">
            <div class="block-header">
                <h3 class="block-title"><?= Html::encode($this->title) ?></h3>
            </div>
            <div class="block-content">
                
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

                <div class="row">
                    <div class="col-md-3">
                        <?= $form->field($model, 'ma')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-9">
                        <?= $form->field($model, 'ten')->textInput(['maxlength' => true]) ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-9">
                        <?= $form->field($model, 'diachi')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-lg-3">
                        <?= $form->field($model, 'phuongxa_id')->widget(Select2::class, [
                            'data' => ArrayHelper::map($danhmuc['phuongxa'], 'id', 'ten'),
                            'options' => [
                                'placeholder' => 'Chọn phường',
                            ],
                            'pluginOptions' => [
                                'allowClear' => true,
                            ]
                        ]) ?>
                    </div>
                </div>

                <div class="row">
                    
                    <div class="col-md-6">
                        <?= $form->field($model, 'chudautu')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-3">
                        <?= $form->field($model, 'trong_diem')->widget(SwitchInput::class, [
                            'pluginOptions' => [
                                'onText' => 'Có',
                                'offText' => 'Không',
                            ]
                        ]) ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3">
                        <?= $form->field($model, 'soho_anhhuong')->textInput(['type' => 'number']) ?>
                    </div>
                    <div class="col-md-3">
                        <?= $form->field($model, 'nhucau_canho')->textInput(['type' => 'number']) ?>
                    </div>
                    <div class="col-md-3">
                        <?= $form->field($model, 'nhucau_nendat')->textInput(['type' => 'number']) ?>
                    </div>
                    <div class="col-lg-3">
                        <?= $form->field($model, 'trangthai_id')->widget(Select2::class, [
                            'data' => ArrayHelper::map($danhmuc['trangthai_da'], 'id', 'ten'),
                            'options' => [
                                'placeholder' => 'Chọn trạng thái',
                            ],
                            'pluginOptions' => [
                                'allowClear' => true,
                            ]
                        ]) ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3">
                        <?= $form->field($model, 'so_qd_phaply')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-3">
                        <?= $form->field($model, 'ngay_khoicong')->textInput(['type' => 'date']) ?>
                    </div>
                    <div class="col-md-3">
                        <?= $form->field($model, 'ngay_hoanthanh')->textInput(['type' => 'date']) ?>
                    </div>
                    <div class="col-md-3">
                        <?= $form->field($model, 'tyle_hoanthanh')->textInput(['type' => 'number']) ?>
                    </div>
                </div>


                <div class="row">
                    <div class="col-md-8">
                        <?= $form->field($model, 'tien_do')->textarea(['rows' => 4]) ?>
                        <?= $form->field($model, 'ghichu')->textarea(['rows' => 4]) ?>
                    </div>
                    <div class="col-md-4">
                        <h3>Hồ sơ & Bản vẽ đính kèm</h3>
                        <div class="file-upload-group">
                            <div class="form-group">
                                <label>1. Bản đồ quy hoạch / Bản vẽ ranh dự án (.pdf, .dwg)</label>
                                <input type="file">
                            </div>
                            <div class="form-group">
                                <label>2. Quyết định thu hồi/giao đất</label>
                                <input type="file">
                            </div>
                            <div class="form-group">
                                <label>3. Quyết định phê duyệt dự án</label>
                                <input type="file">
                            </div>
                            <div class="form-group">
                                <label>4. Danh sách Quỹ nhà/đất bàn giao (File Excel)</label>
                                <input type="file" accept=".xlsx, .xls">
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

<script>
    document.addEventListener("DOMContentLoaded", function() {
        var defaultPos = [10.7769, 106.7009];
        var latInput = document.getElementById('input-lat');
        var longInput = document.getElementById('input-long');
        
        if(latInput.value && longInput.value) {
            defaultPos = [parseFloat(latInput.value), parseFloat(longInput.value)];
        }
        
        var map = L.map('map').setView(defaultPos, 13);

        L.tileLayer('https://bando.tphcm.gov.vn/service/gisp/tile/HCMGIS/{z}/{x}/{y}', {
            attribution: 'Bản đồ TP.HCM',
            maxZoom: 20
        }).addTo(map);

        var marker = L.marker(defaultPos, {draggable: true}).addTo(map);
        
        if(!latInput.value || !longInput.value) {
             marker.bindPopup("Kéo thả để chọn vị trí").openPopup();
        }

        marker.on('dragend', function(e) {
            var latlng = marker.getLatLng();
            latInput.value = latlng.lat.toFixed(6);
            longInput.value = latlng.lng.toFixed(6);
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

        latInput.addEventListener('change', updateMarker);
        longInput.addEventListener('change', updateMarker);
        
        setTimeout(function(){ map.invalidateSize(); }, 500);
    });
</script>
