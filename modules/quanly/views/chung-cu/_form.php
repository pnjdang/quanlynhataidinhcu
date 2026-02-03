<?php
use kartik\form\ActiveForm;
use yii\helpers\Url;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use kartik\select2\Select2;
use app\assets\LeafletAsset;

LeafletAsset::register($this);


/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\ChungCu */
/* @var $form yii\widgets\ActiveForm */

$requestedAction = Yii::$app->requestedAction;
$controller = $requestedAction->controller;
$label = $controller->label;

$this->title = $label[$requestedAction->id] . ' ' . $controller->title;
$this->params['breadcrumbs'][] = ['label' => $label['index'] . ' ' . $controller->title, 'url' => Url::to(['index'])];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="row">
    <div class="col-lg-12">
        <?php $form = ActiveForm::begin(['id' => 'dynamic-form','options' => ['enctype' => 'multipart/form-data']]); ?>

        <div class="block block-themed">
            <div class="block-header">
                <h5 class="mb-0"><?= $this->title ?></h5>
            </div>
            <div class="block-content">
                <div id="map" style="width: 100%; height: 300px; margin-bottom: 20px; border: 1px solid #ccc;"></div>

        <div class="row mb-3">
            <div class="col-md-6">
                <?= $form->field($model, 'lat')
                    ->textInput(['id' => 'input-lat', 'placeholder' => 'Nhập vĩ độ'])
                    ->label('Vĩ độ') ?>
            </div>
            <div class="col-md-6">
                <?= $form->field( $model, 'long')
                    ->textInput(['id' => 'input-long', 'placeholder' => 'Nhập kinh độ'])
                    ->label('Kinh độ') ?>
            </div>
        </div>

                <hr>

                <div class="row">
                    <div class="col-lg-12">
                        <?= $form->field($model, 'ten_chungcu')->input('text') ?>
                    </div>

                    <div class="col-lg-9">
                        <?= $form->field($model, 'diachi')->input('number') ?>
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
                    <div class="col-lg-6">
                        <?= $form->field($model, 'duan_id')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-lg-6">
                        <?= $form->field($model, 'donvi_quanly')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-lg-3">
                        <?= $form->field($model, 'tongso_can')->input('number') ?>
                    </div>
                    <div class="col-lg-3">
                        <?= $form->field($model, 'sotang')->input('number') ?>
                    </div>
                    <div class="col-lg-3">
                        <?= $form->field($model, 'nam_bangiao')->input('number') ?>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-lg-12">
                        <?= Html::submitButton(
                            "<i class='fa fa-save'></i> Lưu",
                            ['class' => 'btn btn-primary float-start']
                        ) ?>
                        <?= Html::a(
                            "<i class='fa fa-angle-left'></i> Quay lại danh sách " . $controller->title,
                            Url::to(['index']),
                            ['class' => 'btn btn-outline-secondary float-end']
                        ) ?>
                    </div>
                </div>
            </div>
        </div>
        <?php ActiveForm::end() ?>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Tọa độ mặc định (TP.HCM)
        var defaultPos = [10.7769, 106.7009];
        
        var map = L.map('map').setView(defaultPos, 13);

        L.tileLayer('https://bando.tphcm.gov.vn/service/gisp/tile/HCMGIS/{z}/{x}/{y}', {
            attribution: 'Bản đồ TP.HCM',
            maxZoom: 20
        }).addTo(map);

        var marker = L.marker(defaultPos, {draggable: true}).addTo(map);
        marker.bindPopup("Kéo thả để chọn vị trí").openPopup();

        marker.on('dragend', function(e) {
            var latlng = marker.getLatLng();
            document.getElementById('input-lat').value = latlng.lat.toFixed(6);
            document.getElementById('input-long').value = latlng.lng.toFixed(6);
        });

        function updateMarker() {
            var lat = parseFloat(document.getElementById('input-lat').value);
            var lng = parseFloat(document.getElementById('input-long').value);
            
            if (!isNaN(lat) && !isNaN(lng)) {
                var newLatLng = [lat, lng];
                marker.setLatLng(newLatLng);
                map.panTo(newLatLng);
            }
        }

        document.getElementById('input-lat').addEventListener('change', updateMarker);
        document.getElementById('input-long').addEventListener('change', updateMarker);
    });
</script>