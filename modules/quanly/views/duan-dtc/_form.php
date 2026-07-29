<?php
use kartik\form\ActiveForm;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use kartik\select2\Select2;
use app\assets\LeafletAsset;
use kartik\file\FileInput;
use kartik\switchinput\SwitchInput;

LeafletAsset::register($this);

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\DuanDtc */
/* @var $form kartik\form\ActiveForm */
/* @var $existingFiles app\modules\commons\models\SysFiles[] */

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
                    <div class="col-md-5">
                        <?= $form->field($model, 'lat')->textInput(['id' => 'input-lat', 'placeholder' => 'Nhập vĩ độ'])->label('Vĩ độ') ?>
                    </div>
                    <div class="col-md-5">
                        <?= $form->field($model, 'long')->textInput(['id' => 'input-long', 'placeholder' => 'Nhập kinh độ'])->label('Kinh độ') ?>
                    </div>
                    <div class="col-md-2 d-flex justify-content-center align-items-center">
                        <?= $form->field($model, 'theotuyen')->widget(SwitchInput::class, [
                            'pluginOptions' => [
                                'onText' => 'Theo tuyến',
                                'offText' => 'Không',
                                'onColor' => 'success',
                                'offColor' => 'danger',
                            ]
                        ]) ?>
                    </div>
                </div>
                
                <hr>

                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'ten')->textInput(['maxlength' => true]) ?>
                    </div>
                     <div class="col-md-3">
                        <?= $form->field($model, 'ma')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-3 d-flex justify-content-center align-items-center">
                        <?php 
                        if ($model->truonghop_dacbiet === true || $model->truonghop_dacbiet === 't' || $model->truonghop_dacbiet == 1) {
                            $model->truonghop_dacbiet = 1;
                        } elseif ($model->truonghop_dacbiet === false || $model->truonghop_dacbiet === 'f' || $model->truonghop_dacbiet === 0 || $model->truonghop_dacbiet === '0') {
                            $model->truonghop_dacbiet = 0;
                        }
                        ?>
                        <?= $form->field($model, 'truonghop_dacbiet')->widget(SwitchInput::class, [
                            'options' => ['uncheck' => '0'],
                            'pluginOptions' => [
                                'onText' => 'Có',
                                'offText' => 'Không',
                                'onColor' => 'warning',
                                'offColor' => 'secondary',
                            ]
                        ]) ?>
                    </div>
                    
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'diachi')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-3">
                        <?= $form->field($model, 'chudautu')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-3">
                        <?= $form->field($model, 'phuongxa_ids')->widget(Select2::class, [
                            'data' => ArrayHelper::map($danhmuc['phuongxa'], 'id', 'ten'),
                            'options' => [
                                'placeholder' => 'Chọn phường/xã',
                                'multiple' => true,
                            ],
                            'pluginOptions' => [
                                'allowClear' => true,
                            ],
                        ]) ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <label class="control-label mb-2">Bản đồ ranh dự án <span class="text-danger">*</span></label>
                        <?php
                        // Lọc để lấy file có group_code = DUAN_DTC_BANDO
                        $existingBandoFiles = array_filter($existingFiles ?? [], function($f) {
                            return $f->group_code === 'DUAN_DTC_BANDO';
                        });
                        // Ràng buộc required nếu chưa có file nào tải lên
                        $isRequired = empty($existingBandoFiles);
                        ?>
                        <?php if (!empty($existingBandoFiles)): ?>
                            <div class="mb-3">
                                <ul class="list-group">
                                    <?php foreach ($existingBandoFiles as $file): ?>
                                        <li class="list-group-item d-flex justify-content-between align-items-center" id="file-<?= $file->id ?>">
                                            <a href="<?= Url::to(['download-file', 'id' => $file->id]) ?>" data-pjax="0" target="_blank"><?= Html::encode($file->file_name) ?></a>
                                            <button type="button" class="btn btn-danger btn-sm delete-file-btn" data-id="<?= $file->id ?>" title="Xóa">
                                                <i class="fa fa-times"></i>
                                            </button>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        <div class="file-upload-group mb-3">
                            <?= FileInput::widget([
                                'name' => 'file_bando[]',
                                'options' => [
                                    'multiple' => true,
                                    'accept' => 'application/pdf',
                                    'required' => $isRequired
                                ],
                                'pluginOptions' => [
                                    'showPreview' => true,
                                    'showCaption' => true,
                                    'showRemove' => true,
                                    'showUpload' => false,
                                    'browseLabel' => 'Chọn tệp PDF...',
                                    'allowedFileExtensions' => ['pdf'],
                                    'fileActionSettings' => [
                                        'showZoom' => false,
                                    ]
                                ]
                            ]) ?>
                        </div>
                    </div>
                </div>
<hr>
                <div class="row">
                    

                    <div class="col-lg-12">
                        <?= $form->field($model, 'tiendo_ids')->widget(Select2::class, [
                            'data' => ArrayHelper::map($danhmuc['tiendo_dtc'], 'id', 'ten'),
                            'options' => [
                                'placeholder' => 'Chọn tiến độ',
                                'multiple' => true,
                            ],
                            'pluginOptions' => [
                                'allowClear' => true,
                            ]
                        ]) ?>
                    </div>

                    <div class="col-lg-3">
                        <?= $form->field($model, 'nguonvon_dautu')->textInput(['maxlength' => true]) ?>
                    </div>

                    <div class="col-md-3">
                        <?= $form->field($model, 'soho_anhhuong')->textInput(['type' => 'number']) ?>
                    </div>
                    
                     <div class="col-md-3">
                        <?= $form->field($model, 'ngay_khoicong')->textInput(['type' => 'date']) ?>
                    </div>
                    <div class="col-md-3">
                        <?= $form->field($model, 'ngay_hoanthanh')->textInput(['type' => 'date']) ?>
                    </div>
                </div>

            

                <div class="row">
                    <div class="col-md-12"> 
                        <?= $form->field($model, 'ghichu')->textarea(['rows' => 4]) ?>
                    </div>
                    <div class="col-md-12">
                        <h3 class="mt-3">Đính kèm pháp lý</h3>
                        <?php
                        // Lọc loại bỏ file bản đồ để hiển thị ở mục Tài liệu chung
                        $existingPhapLyFiles = array_filter($existingFiles ?? [], function($f) {
                            return $f->group_code !== 'DUAN_DTC_BANDO';
                        });
                        ?>
                        <?php if (!empty($existingPhapLyFiles)): ?>
                            <div class="mb-3">
                                <p><strong>Tài liệu đã tải lên:</strong></p>
                                <ul class="list-group">
                                    <?php foreach ($existingPhapLyFiles as $file): ?>
                                        <li class="list-group-item d-flex justify-content-between align-items-center" id="file-<?= $file->id ?>">
                                            <a href="<?= Url::to(['download-file', 'id' => $file->id]) ?>" data-pjax="0" target="_blank"><?= Html::encode($file->file_name) ?></a>
                                            <button type="button" class="btn btn-danger btn-sm delete-file-btn" data-id="<?= $file->id ?>" title="Xóa">
                                                <i class="fa fa-times"></i>
                                            </button>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        <div class="file-upload-group">
                            <?= $form->field($model, 'file_tailieu[]')->widget(FileInput::class, [
                                'options' => ['multiple' => true, 'accept' => '*/*'],
                                'pluginOptions' => [
                                    'showPreview' => true,
                                    'showCaption' => true,
                                    'showRemove' => true,
                                    'showUpload' => false,
                                    'browseLabel' => 'Chọn tệp...',
                                    'fileActionSettings' => [
                                        'showZoom' => false,
                                    ]
                                ]
                            ])->label(false) ?>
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

<?php
$deleteFileUrl = Url::to(['delete-file']);
$js = <<<JS
    document.addEventListener('click', function(e) {
        // Check if a delete button was clicked
        if (e.target && (e.target.classList.contains('delete-file-btn') || e.target.closest('.delete-file-btn'))) {
            const button = e.target.closest('.delete-file-btn');
            if (confirm('Bạn có chắc chắn muốn xóa tài liệu này?')) {
                const fileId = button.getAttribute('data-id');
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
                        alert(data.message || 'Có lỗi xảy ra khi xóa file.');
                    }
                })
                .catch(error => console.error('Error:', error));
            }
        }
    });
JS;
$this->registerJs($js, \yii\web\View::POS_READY, 'delete-file-handler');
?>
