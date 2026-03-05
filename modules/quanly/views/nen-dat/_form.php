<?php
use kartik\form\ActiveForm;
use yii\helpers\Url;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use kartik\select2\Select2;
use app\assets\LeafletAsset;

LeafletAsset::register($this);

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\NenDat */
/* @var $form yii\widgets\ActiveForm */

$requestedAction = Yii::$app->requestedAction;
$controller = $requestedAction->controller;
$label = $controller->label;
?>

<div class="row">
    <div class="col-lg-12">
        <?php $form = ActiveForm::begin(['id' => 'dynamic-form','options' => ['enctype' => 'multipart/form-data']]); ?>

        <div class="block block-themed">
            <div class="block-header">
                <h5 class="mb-0"><?= $label[$requestedAction->id] ?> <?= $controller->title ?>
                    </h5>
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

                <div class="row mb-3">
                    <div class="col-lg-12">
                        <?= $form->field($model, 'khu_tdc_id')->widget(Select2::class, [
                            'options' => array_merge(
                                ['placeholder' => 'Chọn khu TĐC...'],
                                $model->khu_tdc_id ? ['disabled' => true] : []
                            ),
                            'pluginOptions' => [
                                'allowClear' => !$model->khu_tdc_id,
                                'minimumInputLength' => 2,
                                'ajax' => [
                                    'url' => Url::to(['khu-tdc/list']),
                                    'dataType' => 'json',
                                    'data' => new \yii\web\JsExpression('function(params){return {q:params.term};}')
                                ],
                                'escapeMarkup' => new \yii\web\JsExpression('function(markup){return markup;}'),
                                'templateResult' => new \yii\web\JsExpression('function(data){return data.text;}'),
                                'templateSelection' => new \yii\web\JsExpression('function(data){return data.text;}'),
                            ],
                            'initValueText' => $model->khuTdc ? ($model->khuTdc->ten_khu . ($model->khuTdc->phuongxa ? ' (' . $model->khuTdc->phuongxa->ten . ')' : '')) : ''
                        ]) ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12">
                        <?= $form->field($model, 'diachi')->input('text') ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-6">
                        <?= $form->field($model, 'soto_bando')->input('text') ?>
                    </div>
                    <div class="col-lg-6">
                        <?= $form->field($model, 'sothua')->input('text') ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-4">
                        <?= $form->field($model, 'dientich')->input('number') ?>
                    </div>
                    <div class="col-lg-4">
                        <?= $form->field($model, 'giatri')->input('number') ?>
                    </div>
                    <div class="col-lg-4">
                        <?= $form->field($model, 'khoi')->input('text') ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-4">
                        <?= $form->field($model, 'tang')->input('text') ?>
                    </div>
                    <div class="col-lg-4">
                        <?= $form->field($model, 'trangthaisudung_id')->widget(Select2::class, [
                            'data' => ArrayHelper::map(\app\modules\danhmuc\models\DmTrangthaisudung::find()->all(), 'id', 'ten'),
                            'options' => ['placeholder' => 'Chọn trạng thái...'],
                            'pluginOptions' => ['allowClear'=>true],
                        ]) ?>
                    </div>
                    <div class="col-lg-4">
                        <?= $form->field($model, 'trangthaiphaply_id')->widget(Select2::class, [
                            'data' => ArrayHelper::map(\app\modules\danhmuc\models\DmPhaply::find()->all(), 'id', 'ten'),
                            'options' => ['placeholder' => 'Chọn pháp lý...'],
                            'pluginOptions' => ['allowClear'=>true],
                        ]) ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-6">
                        <?= $form->field($model, 'ngay_tiepnhan')->input('date') ?>
                    </div>
                    <div class="col-lg-6">
                        <?= $form->field($model, 'ngay_bangiao')->input('date') ?>
                    </div>
                </div>

                <?= $form->field($model, 'hientrang')->textarea(['rows'=>3]) ?>
                <?= $form->field($model, 'ghichu')->textarea(['rows'=>3]) ?>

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
        var defaultPos = [10.7769, 106.7009];
        var lat = <?= $model->lat ? $model->lat : 'null' ?>;
        var lng = <?= $model->long ? $model->long : 'null' ?>;
        if(lat && lng) defaultPos = [lat, lng];
        var map = L.map('map').setView(defaultPos, 13);
        L.tileLayer('https://bando.tphcm.gov.vn/service/gisp/tile/HCMGIS/{z}/{x}/{y}', {
            attribution: 'Bản đồ TP.HCM',
            maxZoom: 20
        }).addTo(map);
        var latInput = document.getElementById('input-lat');
        var longInput = document.getElementById('input-long');
        var marker = L.marker(defaultPos, {draggable: true}).addTo(map);
        if(!lat && !lng) marker.bindPopup("Kéo thả để chọn vị trí").openPopup();
        marker.on('dragend', function(e){
            var ll = marker.getLatLng();
            latInput.value = ll.lat.toFixed(6);
            longInput.value = ll.lng.toFixed(6);
        });
        function updateMarker(){
            var la = parseFloat(latInput.value);
            var lo = parseFloat(longInput.value);
            if(!isNaN(la)&&!isNaN(lo)){
                var newPos=[la,lo];
                marker.setLatLng(newPos);
                map.panTo(newPos);
            }
        }
        latInput.addEventListener('change', updateMarker);
        longInput.addEventListener('change', updateMarker);
        setTimeout(function(){ map.invalidateSize(); },500);
    });
</script>
