<?php

use app\modules\danhmuc\models\DmHinhthucbotri;
use yii\helpers\Html;
use kartik\form\ActiveForm;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use app\modules\quanly\models\ChungCu;
use app\modules\danhmuc\models\DmTrangthaisudung;
use app\modules\danhmuc\models\DmPhaply;
use app\modules\danhmuc\models\DmTinhtrangVatly;
use app\modules\danhmuc\models\DmTiendobotri;
use app\modules\danhmuc\models\DmDuanDacbiet;
use app\modules\quanly\models\HoDan;
use kartik\number\NumberControl;
use kartik\date\DatePicker;
use kartik\switchinput\SwitchInput;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\CanHo */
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
                
            <div class="row">
                <div class="col-md-8">
                    <?= $form->field($model, 'chungcu_id')->widget(Select2::class, [
                        'options' => array_merge(
                            ['placeholder' => 'Chọn chung cư...'],
                            $model->chungcu_id ? ['disabled' => true] : []
                        ),
                        'pluginOptions' => [
                            'allowClear' => !$model->chungcu_id,
                            'minimumInputLength' => 2,
                            'ajax' => [
                                'url' => Url::to(['chung-cu/list']),
                                'dataType' => 'json',
                                'data' => new \yii\web\JsExpression('function(params){return {q:params.term};}')
                            ],
                            'escapeMarkup' => new \yii\web\JsExpression('function(markup){return markup;}'),
                            'templateResult' => new \yii\web\JsExpression('function(data){return data.text;}'),
                            'templateSelection' => new \yii\web\JsExpression('function(data){return data.text;}'),
                        ],
                        'initValueText' => $model->chungcu ? str_replace(["\r", "\n", "'", '"'], [' ', ' ', '’', '”'], $model->chungcu->ten_chungcu . ($model->chungcu->phuongxa ? ' (' . $model->chungcu->phuongxa->ten . ')' : '')) : ''
                    ]) ?>
                </div>
                <div class="col-md-4">
                    <?php 
                        if ($model->trangthai_loai === true || $model->trangthai_loai === 't' || $model->trangthai_loai == 1) {
                            $model->trangthai_loai = 1;
                        } elseif ($model->trangthai_loai === false || $model->trangthai_loai === 'f' || $model->trangthai_loai === 0 || $model->trangthai_loai === '0') {
                            $model->trangthai_loai = 0;
                        }
                    ?>
                    <?= $form->field($model, 'trangthai_loai')->radioList([0 => 'Đấu giá', 1 => 'Nhà ở xã hội'], ['inline' => true]) ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <?= $form->field($model, 'khoi')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($model, 'tang')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($model, 'sohieu_can')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($model, 'sophong_ngu')->textInput(['type' => 'number']) ?>
                </div>
            
                <div class="col-md-4">
                    <?= $form->field($model, 'dientich')->widget(NumberControl::class, [
                        'maskedInputOptions' => [
                            'suffix' => ' m²',
                            'allowMinus' => false,
                            'rightAlign' => false,
                        ],
                    ]) ?>
                </div>
                
                

                <div class="col-md-4">
                    <?= $form->field($model, 'dv_quanly')->textInput(['maxlength' => true]) ?>
                </div>

                <div class="col-md-4">
                    <?= $form->field($model, 'ngay_tiepnhan')->widget(DatePicker::class, [
                        'options' => ['placeholder' => 'Chọn ngày...'],
                        'pluginOptions' => ['autoclose' => true, 'format' => 'dd/mm/yyyy']
                    ]); ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($model, 'ngay_bangiao')->widget(DatePicker::class, [
                        'options' => ['placeholder' => 'Chọn ngày...'],
                        'pluginOptions' => ['autoclose' => true, 'format' => 'dd/mm/yyyy']
                    ]); ?>
                </div>

                <div class="col-md-4">
                    <?= $form->field($model, 'thoi_han_su_dung')->textInput(['maxlength' => true]) ?>
                </div>
                
            </div>

            <div class="row">
                <div class="col-md-4">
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

                <div class="col-md-4">
                    <?= $form->field($model, 'd_sotien_thu')->widget(NumberControl::class, [
                        'maskedInputOptions' => ['prefix' => 'đ ', 'groupSeparator' => '.', 'radixPoint' => ',', 'allowMinus' => false, 'rightAlign' => false],
                    ]) ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($model, 'd_sotien_conlai')->widget(NumberControl::class, [
                        'maskedInputOptions' => ['prefix' => 'đ ', 'groupSeparator' => '.', 'radixPoint' => ',', 'allowMinus' => false, 'rightAlign' => false],
                        'displayOptions' => ['readonly' => true],
                    ]) ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <?= $form->field($model, 'hinhthucbotri_id')->widget(Select2::class, [
                        'data' => ArrayHelper::map(DmHinhthucbotri::find()->all(), 'id', 'ten'),
                        'options' => ['placeholder' => 'Chọn hình thức bố trí...'],
                        'pluginOptions' => [
                            'allowClear' => true
                        ],
                    ]) ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($model, 'tinhtrangvatly_id')->widget(Select2::class, [
                        'data' => ArrayHelper::map(DmTinhtrangVatly::find()->all(), 'id', 'ten'),
                        'options' => ['placeholder' => 'Chọn tình trạng...'],
                        'pluginOptions' => [
                            'allowClear' => true
                        ],
                    ]) ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($model, 'trangthaiphaply_id')->widget(Select2::class, [
                        'data' => ArrayHelper::map(DmPhaply::find()->all(), 'id', 'ten'),
                        'options' => ['placeholder' => 'Chọn pháp lý...'],
                        'pluginOptions' => [
                            'allowClear' => true
                        ],
                    ]) ?>
                </div>
                <div class="col-md-4">
                    <?php 
                    $tiendoData = ArrayHelper::map(DmTiendobotri::find()->all(), 'id', 'ten');
                    if (!$model->tiendo_id && !empty($tiendoData)) {
                        $model->tiendo_id = key($tiendoData);
                    }
                    ?>
                    <?= $form->field($model, 'tiendo_id')->widget(Select2::class, [
                        'data' => $tiendoData,
                        'options' => ['placeholder' => 'Chọn tiến độ...'],
                    ]) ?>
                </div>
   
                <div class="col-md-4">
                    <?= $form->field($model, 'ma_dinhdanh')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($model, 'dv_bangiao')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($model, 'phap_ly_giao_quan_ly')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($model, 'don_vi_duoc_giao_quan_ly')->textInput(['maxlength' => true]) ?>
                </div>
                
                <div class="col-md-4">
                    <?php 
                        if ($model->trangthai_capgiay === true || $model->trangthai_capgiay === 't' || $model->trangthai_capgiay == 1) {
                            $model->trangthai_capgiay = 1;
                        } elseif ($model->trangthai_capgiay === false || $model->trangthai_capgiay === 'f' || $model->trangthai_capgiay === 0 || $model->trangthai_capgiay === '0') {
                            $model->trangthai_capgiay = 0;
                        }
                    ?>
                    <?= $form->field($model, 'trangthai_capgiay')->widget(SwitchInput::class, [
                        'options' => ['uncheck' => '0'],
                        'pluginOptions' => [
                            'onText' => 'Đã cấp',
                            'offText' => 'Chưa cấp',
                        ],
                    ]) ?>
                </div>

            </div>
            <div class="row">

                <div class="col-md-4">
                    <?php
                    if ($model->trangthai_dacbiet === true || $model->trangthai_dacbiet === 't' || $model->trangthai_dacbiet == 1) {
                        $model->trangthai_dacbiet = 1;
                    } elseif ($model->trangthai_dacbiet === false || $model->trangthai_dacbiet === 'f' || $model->trangthai_dacbiet === 0 || $model->trangthai_dacbiet === '0') {
                        $model->trangthai_dacbiet = 0;
                    }
                    $dacbietSelectEnabled = (int) $model->trangthai_dacbiet === 1;
                    ?>
                    <?= $form->field($model, 'trangthai_dacbiet')->widget(SwitchInput::class, [
                        'options' => ['uncheck' => '0'],
                        'pluginOptions' => [
                            'onText' => 'Có',
                            'offText' => 'Không',
                        ],
                    ]) ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($model, 'dacbiet_id')->widget(Select2::class, [
                        'data' => ArrayHelper::map(DmDuanDacbiet::find()->all(), 'id', 'ten'),
                        'options' => array_merge(
                            ['placeholder' => 'Chọn dự án đặc thù...'],
                            $dacbietSelectEnabled ? [] : ['disabled' => true]
                        ),
                        'pluginOptions' => [
                            'allowClear' => true,
                        ],
                    ]) ?>
                </div>
                
                
            </div>

            <?= $form->field($model, 'ghichu')->textarea(['rows' => 3]) ?>

            <hr>
            <div class="row mb-3 mt-1">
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
                    <?= $form->field($model, 'file_attach[]')->fileInput(['multiple' => true, 'accept' => 'image/*'])->label(false) ?>
                </div>
            </div>

    <div class="row">
                <div class="col-md-12 mb-3">
                    <label class="form-label">Thông tin hộ dân được bố trí</label>
                    <?php
                    if ($model->nguoidan_id && ($hoDan = HoDan::findOne($model->nguoidan_id))) {
                        echo Html::activeHiddenInput($model, 'nguoidan_id'); 
                        ?>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-vcenter">
                                <thead class="table-light">
                                    <tr>
                                        <th>Họ và tên</th>
                                        <th>CCCD</th>
                                        <th>Địa chỉ thường trú</th>
                                        <th>Địa chỉ giải tỏa</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong><?= Html::encode($hoDan->ten) ?></strong></td>
                                        <td><?= Html::encode($hoDan->cccd) ?></td>
                                        <td><?= Html::encode($hoDan->diachi_thuongtru) ?></td>
                                        <td><?= Html::encode($hoDan->diachi_giaitoa) ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <?php
                    } else {
                        echo '<div class="alert alert-secondary mb-0"><i class="fa fa-info-circle me-1"></i> Chưa có thông tin người dân (Thông tin này được cập nhật ở quy trình bố trí/bốc thăm).</div>';
                    }
                    ?>
                </div>
            </div>
  
	<?php if (!Yii::$app->request->isAjax){ ?>
	  	<div class="form-group mt-3">
	        <?= Html::submitButton('Lưu', ['class' => 'btn btn-primary']) ?>
	    </div>
	<?php } ?>

    <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>

<?php
$deleteFileUrl = Url::to(['delete-file']);
$js = <<<JS
    function calculateSoTienConLai() {
        var giatri = parseFloat($('#canho-giatri_hd').val()) || 0;
        var thu = parseFloat($('#canho-d_sotien_thu').val()) || 0;
        var conlai = giatri - thu;
        if (conlai < 0) conlai = 0; // Tránh hiển thị số âm nếu tiền thu > tổng
        
        $('#canho-d_sotien_conlai-disp').val(conlai).trigger('change');
    }

    $('#canho-giatri_hd-disp, #canho-d_sotien_thu-disp').on('change keyup input', function() {
        calculateSoTienConLai();
    });

    var \$cbDacbiet = $('#canho-trangthai_dacbiet');
    var \$selDacbiet = $('#canho-dacbiet_id');

    function syncDacbietSelect2() {
        var on = \$cbDacbiet.is(':checked');
        \$selDacbiet.prop('disabled', !on);
        if (!on) {
            \$selDacbiet.val(null).trigger('change');
        }
        \$selDacbiet.trigger('change.select2');
    }

    \$cbDacbiet.on('switchChange.bootstrapSwitch change', syncDacbietSelect2);

    $('#dynamic-form').on('beforeSubmit submit', function () {
        if (!\$cbDacbiet.is(':checked')) {
            \$selDacbiet.prop('disabled', false).val('').trigger('change');
        }
        return true;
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
