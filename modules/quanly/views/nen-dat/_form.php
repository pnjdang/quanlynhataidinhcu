<?php
use kartik\form\ActiveForm;
use yii\helpers\Url;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use kartik\select2\Select2;
use app\assets\LeafletAsset;
use app\modules\danhmuc\models\DmPhaply;
use app\modules\danhmuc\models\DmTiendobotri;
use app\modules\danhmuc\models\DmTinhtrangVatly;
use app\modules\danhmuc\models\DmTrangthaisudung;
use kartik\date\DatePicker;
use kartik\number\NumberControl;
use app\modules\commons\models\SysFiles;
use app\modules\quanly\models\NenDat;
use kartik\switchinput\SwitchInput;

LeafletAsset::register($this);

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
                    <div class="col-lg-6">
                        <?= $form->field($model, 'khu_tdc_id')->widget(Select2::class, [
                            'options' => array_merge(
                                ['placeholder' => 'Chọn khu hạ tầng kỹ thuật...'],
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
                    <div class="col-md-3">
                        <?= $form->field($model, 'sohieu_can')->textInput(['maxlength' => true]) ?>
                    </div>

                    <div class="col-md-3">
                        <?php 
                            if ($model->trangthai_boctham === true || $model->trangthai_boctham === 't' || $model->trangthai_boctham == 1) {
                                $model->trangthai_boctham = 1;
                            } elseif ($model->trangthai_boctham === false || $model->trangthai_boctham === 'f' || $model->trangthai_boctham === 0 || $model->trangthai_boctham === '0') {
                                $model->trangthai_boctham = 0;
                            }
                        ?>
                        <?= $form->field($model, 'trangthai_boctham')->widget(SwitchInput::class, [
                            'options' => ['uncheck' => '0'],
                            'pluginOptions' => [
                                'onText' => 'Đã bốc thăm',
                                'offText' => 'Chưa bốc thăm',
                            ],
                        ]) ?>
                    </div>
                </div>

                <div class="row">
                    
                    <div class="col-lg-6">
                        <?= $form->field($model, 'diachi')->input('text') ?>
                    </div>

                    <div class="col-md-3">
                        <?= $form->field($model, 'trangthaiphaply_id')->widget(Select2::class, [
                            'data' => ArrayHelper::map(DmPhaply::find()->all(), 'id', 'ten'),
                            'options' => ['placeholder' => 'Chọn pháp lý...'],
                            'pluginOptions' => [
                                'allowClear' => true
                            ],
                        ]) ?>
                    </div>
                    <div class="col-md-3">
                        <?= $form->field($model, 'tiendo_id')->widget(Select2::class, [
                            'data' => ArrayHelper::map(DmTiendobotri::find()->all(), 'id', 'ten'),
                            'options' => ['placeholder' => 'Chọn tiến độ...'],
                            'pluginOptions' => [
                                'allowClear' => true
                            ],
                        ]) ?>
                    </div>

                </div>

                 <div class="row">

                    <div class="col-md-3">
                        <?= $form->field($model, 'dientich')->widget(NumberControl::class, [
                            'maskedInputOptions' => [
                                'suffix' => ' m²',
                                'allowMinus' => false,
                                'rightAlign' => false,
                            ],
                        ]) ?>
                    </div>
                    
                     <div class="col-md-3">
                        <?= $form->field($model, 'dai')->widget(NumberControl::class, [
                            'maskedInputOptions' => [
                                'suffix' => ' m',
                                'allowMinus' => false,
                                'rightAlign' => false,
                            ],
                        ]) ?>
                    </div>
                    <div class="col-md-3">
                        <?= $form->field($model, 'rong')->widget(NumberControl::class, [
                            'maskedInputOptions' => [
                                'suffix' => ' m',
                                'allowMinus' => false,
                                'rightAlign' => false,
                            ],
                        ]) ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <?= $form->field($model, 'ngay_tiepnhan')->widget(DatePicker::class, [
                            'options' => [
                                'placeholder' => 'Chọn ngày...',
                                'value' => $model->ngay_tiepnhan ? Yii::$app->formatter->asDate($model->ngay_tiepnhan, 'php:d/m/Y') : ''
                            ],
                            'pluginOptions' => ['autoclose' => true, 'format' => 'dd/mm/yyyy']
                        ]); ?>
                    </div>
                    <div class="col-md-3">
                        <?= $form->field($model, 'ngay_bangiao')->widget(DatePicker::class, [
                            'options' => [
                                'placeholder' => 'Chọn ngày...',
                                'value' => $model->ngay_bangiao ? Yii::$app->formatter->asDate($model->ngay_bangiao, 'php:d/m/Y') : ''
                            ],
                            'pluginOptions' => ['autoclose' => true, 'format' => 'dd/mm/yyyy']
                        ]); ?>
                    </div>
                
                    <div class="col-md-3">
                        <?php
                            $model->trangthai_capgiay = in_array($model->trangthai_capgiay, [true, 't', 1, '1'], true) ? 1 : 0;
                        ?>
                        <?= $form->field($model, 'trangthai_capgiay')->radioList([0 => 'Chưa cấp', 1 => 'Đã cấp'], ['inline' => true]) ?>
                    </div>
               
                </div>

            <div class="row">
                <div class="col-md-3">
                    <?= $form->field($model, 'giatri_hd')->widget(NumberControl::class, [
                        'maskedInputOptions' => [
                            'prefix' => 'đ ',
                            'groupSeparator' => '.',
                            'radixPoint' => ',',
                            'allowMinus' => false,
                            'rightAlign' => false,
                        ],
                    ]) ?>
                </div>

                <div class="col-md-3">
                    <?= $form->field($model, 'd_sotien_thu')->widget(NumberControl::class, [
                        'maskedInputOptions' => ['prefix' => 'đ ', 'groupSeparator' => '.', 'radixPoint' => ',', 'allowMinus' => false, 'rightAlign' => false],
                    ]) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($model, 'd_sotien_conlai')->widget(NumberControl::class, [
                        'maskedInputOptions' => ['prefix' => 'đ ', 'groupSeparator' => '.', 'radixPoint' => ',', 'allowMinus' => false, 'rightAlign' => false],
                        'displayOptions' => ['readonly' => true],
                    ]) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($model, 'quyetdinh')->textInput(['maxlength' => true]) ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-3">
                    <?= $form->field($model, 'dv_quanly')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($model, 'dv_bangiao')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($model, 'phap_ly_giao_quan_ly')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($model, 'don_vi_duoc_giao_quan_ly')->textInput(['maxlength' => true]) ?>
                </div>

                
            </div>

                <div class="row mb-3 mt-3">
                    <div class="col-lg-12 mb-2">
                        <h6 class="fw-bold text-primary">Hình ảnh đính kèm</h6>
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
                        <label class="form-label">Tải lên hình ảnh mới</label>
                        <?= Html::fileInput('file_attach[]', null, ['multiple' => true, 'accept' => 'image/*', 'class' => 'form-control']) ?>
                    </div>
                </div>

                <?= $form->field($model, 'ghichu')->textarea(['rows' => 3]) ?>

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
                            alert(data.message || 'Có lỗi xảy ra');
                        }
                    });
                }
            });
        });
    });
</script>

<?php
$deleteFileUrl = Url::to(['delete-file']);
$js = <<<JS
    function calculateSoTienConLai() {
        var giatri = parseFloat($('#nendat-giatri_hd').val()) || 0;
        var thu = parseFloat($('#nendat-d_sotien_thu').val()) || 0;
        var conlai = giatri - thu;
        if (conlai < 0) conlai = 0; // Tránh hiển thị số âm nếu tiền thu > tổng
        
        $('#nendat-d_sotien_conlai-disp').val(conlai).trigger('change');
    }

    $('#nendat-giatri_hd-disp, #nendat-d_sotien_thu-disp').on('change keyup input', function() {
        calculateSoTienConLai();
    });

    document.querySelectorAll('.delete-file-btn').forEach(button => {
        button.addEventListener('click', function() {
            if (confirm('Bạn có chắc chắn muốn xóa hình ảnh này?')) {
                const fileId = this.getAttribute('data-id');
                fetch('{$deleteFileUrl}?id=' + fileId, {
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
JS;
$this->registerJs($js);
?>
