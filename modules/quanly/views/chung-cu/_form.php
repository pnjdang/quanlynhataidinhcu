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
                    <div class="col-lg-12 mb-2">
                        <h6 class="fw-bold text-primary">Thông tin chung</h6>
                    </div>
                    <div class="col-lg-12">
                        <?= $form->field($model, 'duan_id', [
                            'options' => ['class' => $model->isNewRecord ? 'mb-3 required' : 'mb-3']
                        ])->widget(Select2::class, [
                            'options' => array_merge(
                                ['placeholder' => 'Gõ từ khoá tìm dự án...'],
                                !$model->isNewRecord ? ['disabled' => true] : []
                            ),
                            'pluginOptions' => [
                                'allowClear' => $model->isNewRecord,
                                'minimumInputLength' => 2,
                                'ajax' => [
                                    'url' => Url::to(['du-an/list']),
                                    'dataType' => 'json',
                                    'data' => new \yii\web\JsExpression('function(params){return {q:params.term};}')
                                ],
                                'escapeMarkup' => new \yii\web\JsExpression('function(markup){return markup;}'),
                                'templateResult' => new \yii\web\JsExpression('function(data){return data.text;}'),
                                'templateSelection' => new \yii\web\JsExpression('function(data){return data.text;}'),
                            ],
                            'initValueText' => $model->duan ? str_replace(["\r", "\n", "'", '"'], [' ', ' ', '’', '”'], $model->duan->ten) : ''
                        ]) ?>
                    </div>
                    <div class="col-lg-4">
                        <?= $form->field($model, 'ma_dinhdanh')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-lg-8">
                        <?= $form->field($model, 'ten_chungcu')->textInput(['maxlength' => true]) ?>
                    </div>
                    
                    <div class="col-lg-4">
                        <?= $form->field($model, 'donvi_quanly')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-lg-4">
                        <?= $form->field($model, 'nam_bangiao')->input('number') ?>
                    </div>
                </div>

                <hr>
                <div class="row">
                    <div class="col-lg-12 mb-2">
                        <h6 class="fw-bold text-primary">Thông tin địa chỉ</h6>
                    </div>
                    <div class="col-lg-3">
                        <?= $form->field($model, 'so_nha')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-lg-6">
                        <?= $form->field($model, 'ten_duong')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-lg-3">
                        <?= $form->field($model, 'phuongxa_id')->widget(Select2::class, [
                            'data' => ArrayHelper::map($danhmuc['phuongxa'], 'id', 'ten'),
                            'options' => ['placeholder' => 'Chọn phường'],
                            'pluginOptions' => ['allowClear' => true]
                        ]) ?>
                    </div>
                    <div class="col-lg-3">
                        <?= $form->field($model, 'ten_px_cu')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-lg-3">
                        <?= $form->field($model, 'ten_qh_cu')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-lg-3">
                        <?= $form->field($model, 'ten_tp_cu')->textInput(['maxlength' => true]) ?>
                    </div>
                </div>

                <hr>
                <div class="row">
                    <div class="col-lg-12 mb-2">
                        <h6 class="fw-bold text-primary">Quy mô - Số lượng</h6>
                    </div>
                    <div class="col-lg-3">
                        <?= $form->field($model, 'block')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-lg-3">
                        <?= $form->field($model, 'sotang')->input('number') ?>
                    </div>
                    <div class="col-lg-3">
                        <?= $form->field($model, 'tong_qm')->input('number', ['step' => 'any']) ?>
                    </div>
                    <div class="col-lg-3">
                        <?= $form->field($model, 'tongso_can')->input('number') ?>
                    </div>
                    <div class="col-lg-3">
                        <?= $form->field($model, 'tong_tdc')->input('number', ['step' => 'any']) ?>
                    </div>
                    <div class="col-lg-3">
                        <?= $form->field($model, 'botri')->input('number', ['step' => 'any']) ?>
                    </div>
                    <div class="col-lg-3">
                        <?= $form->field($model, 'sl_trong')->input('number', ['step' => 'any']) ?>
                    </div>
                    <div class="col-lg-3"></div>
                    <div class="col-lg-6">
                        <?= $form->field($model, 'sl_qd')->input('number', ['step' => 'any']) ?>
                    </div>
                    <div class="col-lg-6">
                        <?= $form->field($model, 'sl_chua_qd')->input('number', ['step' => 'any']) ?>
                    </div>
                </div>

                <hr>
                <div class="row">
                    <div class="col-lg-12 mb-2">
                        <h6 class="fw-bold text-primary">Nguồn vốn</h6>
                    </div>
                    <div class="col-lg-4">
                        <?= $form->field($model, 'von_hinhthanh')->input('number', ['step' => 'any']) ?>
                    </div>
                    <div class="col-lg-4">
                        <?= $form->field($model, 'tamung_boithuong')->input('number', ['step' => 'any']) ?>
                    </div>
                    <div class="col-lg-4">
                        <?= $form->field($model, 'tamung_tp')->input('number', ['step' => 'any']) ?>
                    </div>
                    <div class="col-lg-4">
                        <?= $form->field($model, 'dautu_ngansach')->input('number', ['step' => 'any']) ?>
                    </div>
                    <div class="col-lg-4">
                        <?= $form->field($model, 'vonvay_tp')->input('number', ['step' => 'any']) ?>
                    </div>
                    <div class="col-lg-4">
                        <?= $form->field($model, 'dat_hoandoi')->input('number', ['step' => 'any']) ?>
                    </div>
                    <div class="col-lg-4">
                        <?= $form->field($model, 'von_khac')->input('number', ['step' => 'any']) ?>
                    </div>
                </div>

                <hr>
                <div class="row mb-3">
                    <div class="col-lg-12 mb-2">
                        <h6 class="fw-bold text-primary">Hình ảnh thực tế</h6>
                    </div>
                    <div class="col-lg-12">
                        <?php if (isset($existingFiles) && !empty($existingFiles)): ?>
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <?php foreach ($existingFiles as $file): ?>
                                    <div class="position-relative" id="file-<?= $file->id ?>" style="width: 120px;">
                                        <?= Html::img(Url::to('@web/' . $file->file_path), ['class' => 'img-thumbnail w-100', 'style' => 'height: 100px; object-fit: cover;']) ?>
                                        <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1 delete-file-btn" data-id="<?= $file->id ?>" title="Xóa">
                                            <i class="fa fa-times"></i>
                                        </button>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        <?= $form->field($model, 'file_attach[]')->fileInput(['multiple' => true, 'accept' => 'image/*']) ?>
                    </div>
                </div>

                <hr>
                <div class="row mb-3">
                    <div class="col-lg-12 mb-2">
                        <h6 class="fw-bold text-primary">Thông tin khác</h6>
                    </div>
                    <div class="col-lg-6">
                        <?= $form->field($model, 'tienich')->textarea(['rows' => 3]) ?>
                    </div>
                    <div class="col-lg-6">
                        <?= $form->field($model, 'ghichu')->textarea(['rows' => 3]) ?>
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

        document.querySelectorAll('.delete-file-btn').forEach(button => {
            button.addEventListener('click', function() {
                if (confirm('Bạn có chắc chắn muốn xóa hình ảnh này?')) {
                    const fileId = this.getAttribute('data-id');
                    fetch('<?= Url::to(['delete-file']) ?>?id=' + fileId, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-Token': yii.getCsrfToken()
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            document.getElementById('file-' + fileId).remove();
                        } else {
                            alert(data.message);
                        }
                    });
                }
            });
        });
    });
</script>