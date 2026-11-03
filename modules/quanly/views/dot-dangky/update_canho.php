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
$label = $controller->label ?? [];

$actionLabel = isset($label[$requestedAction->id]) ? $label[$requestedAction->id] : 'Cập nhật';
$unitName = !empty($model->sohieu_can) ? $model->sohieu_can : ('#' . $model->id);
$isNenDat = ($model instanceof \app\modules\quanly\models\NenDat);
$this->title = 'Cập nhật thông tin ' . ($isNenDat ? 'nền đất ' : 'căn hộ ') . $unitName;
$this->params['breadcrumbs'][] = ['label' => ($label['index'] ?? 'Danh sách') . ' ' . $controller->title, 'url' => Url::to(['index'])];
$this->params['breadcrumbs'][] = $this->title;

// ---- Cấu hình dùng chung cho widget ----
$dateOptions = function ($attribute) use ($model) {
    return [
        'options' => [
            'placeholder' => 'dd/mm/yyyy',
            'value' => $model::formatDateDisplay($model->$attribute),
        ],
        'pluginOptions' => ['autoclose' => true, 'format' => 'dd/mm/yyyy', 'todayHighlight' => true],
    ];
};
$moneyMask = ['prefix' => 'đ ', 'groupSeparator' => '.', 'radixPoint' => ',', 'allowMinus' => false, 'rightAlign' => false];
$switchOptions = function ($on, $off) {
    return [
        'options' => ['uncheck' => '0'],
        'pluginOptions' => ['onText' => $on, 'offText' => $off],
    ];
};
$select2Ajax = function ($url) {
    return [
        'allowClear' => true,
        'minimumInputLength' => 2,
        'ajax' => [
            'url' => Url::to([$url]),
            'dataType' => 'json',
            'delay' => 250,
            'data' => new \yii\web\JsExpression('function(params){return {q:params.term};}')
        ],
        'escapeMarkup' => new \yii\web\JsExpression('function(markup){return markup;}'),
        'templateResult' => new \yii\web\JsExpression('function(data){return data.text;}'),
        'templateSelection' => new \yii\web\JsExpression('function(data){return data.text;}'),
    ];
};
$cleanText = function ($text) {
    return str_replace(["\r", "\n", "'", '"'], [' ', ' ', '’', '”'], $text);
};

// ---- Chuẩn hoá giá trị boolean / mặc định ----
if ($model->trangthai_dacbiet === true || $model->trangthai_dacbiet === 't' || $model->trangthai_dacbiet == 1) {
    $model->trangthai_dacbiet = 1;
} elseif ($model->trangthai_dacbiet === false || $model->trangthai_dacbiet === 'f' || $model->trangthai_dacbiet === 0 || $model->trangthai_dacbiet === '0') {
    $model->trangthai_dacbiet = 0;
}
if ($model->trangthai_boctham === true || $model->trangthai_boctham === 't' || $model->trangthai_boctham == 1) {
    $model->trangthai_boctham = 1;
} elseif ($model->trangthai_boctham === false || $model->trangthai_boctham === 'f' || $model->trangthai_boctham === 0 || $model->trangthai_boctham === '0') {
    $model->trangthai_boctham = 0;
}
$model->banve_raso = in_array($model->banve_raso, [true, 't', 1, '1'], true) ? 1 : 0;
$model->hd_tragop = in_array($model->hd_tragop, [true, 't', 1, '1'], true) ? 1 : 0;

$tiendoData = ArrayHelper::map(DmTiendobotri::find()->where(['status' => 1])->orderBy(['id' => SORT_ASC])->all(), 'id', 'ten');
if (!$model->tiendo_id && !empty($tiendoData)) {
    $model->tiendo_id = key($tiendoData);
}
?>

<div class="row canho-form">
    <div class="col-lg-12">
        <?php $form = ActiveForm::begin([
            'id' => 'form-boctham-modal',
            'action' => Url::to(['update-canho', 'id' => $model->id, 'dot_id' => isset($dot) && $dot ? $dot->id : Yii::$app->request->get('dot_id'), 'type' => ($isNenDat ? 'nendat' : 'canho')]),
            'options' => ['enctype' => 'multipart/form-data']
        ]); ?>

        <div class="block block-themed">
            
                <!-- ============ 1. Thông tin căn hộ / nền đất ============ -->
                <div class="card form-card">
                    <div class="card-header">
                        <h6><span class="step">1</span> Thông tin <?= $isNenDat ? 'nền đất: ' . $model->khuTdc->ten_khu . ' - ' . $model->khuTdc->phuongxa->ten : 'căn hộ: ' . $model->chungcu->ten_chungcu . ' - ' . $model->chungcu->phuongxa->ten ?></h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                           
                            <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                <?= $form->field($model, 'tiendo_id')->widget(Select2::class, [
                                    'data' => $tiendoData,
                                    'options' => [
                                        'placeholder' => 'Chọn tiến độ...',
                                        'required' => true,
                                    ],
                                    'pluginOptions' => [
                                        'allowClear' => false,
                                    ],
                                ]) ?>
                            </div>
                            <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                <?= $form->field($model, 'trangthaiphaply_id')->widget(Select2::class, [
                                    'data' => ArrayHelper::map(DmPhaply::find()->where(['status' => 1])->all(), 'id', 'ten'),
                                    'options' => ['placeholder' => 'Chọn pháp lý...'],
                                    'pluginOptions' => ['allowClear' => true],
                                ]) ?>
                            </div>
                        </div>
                    </div>
                </div>
                


                 <!-- ============ 5. Chủ hộ & Ủy quyền ============ -->
                <div class="card form-card">
                    <div class="card-header">
                        <h6><span class="step">5</span> Chủ hộ &amp; Ủy quyền</h6>
                    </div>
                    <div class="card-body">
                        <div class="form-subtitle text-success mt-0"><i class="fa fa-user-shield me-1"></i> Người được ủy quyền</div>
                        <div class="row">
                            <div class="col-md-6">
                                <?= $form->field($model, 'nguoi_uyquyen')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-6">
                                <?= $form->field($model, 'sdt_uyquyen')->textInput(['maxlength' => true]) ?>
                            </div>
                        </div>

                        <!-- Danh sách chủ hộ / thành viên trong hộ -->
                        <div class="mt-4 pt-3 border-top">
                            <?= $this->render('../common/_chuho_table', ['model' => $model]) ?>
                        </div>
                    </div>
                </div>

               

                <div class="form-actions d-flex justify-content-end gap-2 p-3 bg-white border-top">
                    <?php if (Yii::$app->request->isAjax): ?>
                        <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">
                            <i class="fa fa-times me-1"></i> Đóng
                        </button>
                    <?php else: ?>
                        <?= Html::a('<i class="fa fa-arrow-left me-1"></i> Đóng', ['select-boctham', 'id' => isset($dot) && $dot ? $dot->id : Yii::$app->request->get('dot_id')], ['class' => 'btn btn-secondary px-3']) ?>
                    <?php endif; ?>
                    <?= Html::submitButton('<i class="fa fa-save me-1"></i> Lưu', ['class' => 'btn btn-primary px-4', 'id' => 'btn-save-canho']) ?>
                </div>
        </div>
        <?php ActiveForm::end(); ?>
    </div>
</div>

<?php
$this->registerCss(<<<CSS
.canho-form .form-card { border: 1px solid #e3e7ed; border-radius: .5rem; margin-bottom: 1.25rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
.canho-form .form-card > .card-header { background: #f7f9fc; border-bottom: 1px solid #e3e7ed; padding: .65rem 1rem; }
.canho-form .form-card > .card-header h6 { margin: 0; font-weight: 600; color: #1f3b64; display: flex; align-items: center; gap: .5rem; }
.canho-form .form-card .step { display: inline-flex; align-items: center; justify-content: center; width: 24px; height: 24px; border-radius: 50%; background: #0d6efd; color: #fff; font-size: .75rem; font-weight: 700; }
.canho-form .form-card > .card-body { padding: 1rem 1rem .25rem; }
.canho-form .form-subtitle { font-size: .78rem; font-weight: 700; text-transform: uppercase; letter-spacing: .03em; color: #6c7a91; border-bottom: 1px dashed #dfe3ea; padding-bottom: .35rem; margin: .5rem 0 .85rem; }
.canho-form .form-group, .canho-form .mb-3.field-canho-file-attach-input { margin-bottom: .85rem; }
.canho-form .col-divider { border-right: 1px solid #eef0f4; }
@media (max-width: 991.98px) { .canho-form .col-divider { border-right: 0; } }
.canho-form .thumb-item { width: 110px; }
.canho-form .thumb-item img { height: 90px; object-fit: cover; }
.canho-form .form-actions { position: sticky; bottom: 0; z-index: 10; display: flex; justify-content: flex-end; gap: .5rem; background: #fff; border-top: 1px solid #e3e7ed; padding: .75rem 0; margin-top: .5rem; }
CSS);

$deleteFileUrl = Url::to(['delete-file']);
$js = <<<JS
    function calculateSoTienConLai() {
        var giatri = parseFloat($('#canho-giatri_hd').val()) || 0;
        var thu = parseFloat($('#canho-d_sotien_thu').val()) || 0;
        var conlai = giatri - thu;
        if (conlai < 0) conlai = 0; // Tránh hiển thị số âm nếu tiền thu > tổng
        
        $('#canho-d_sotien_conlai-disp').val(conlai).trigger('change');
    }

    function calculateTienHdConLai() {
        var total = parseFloat($('#canho-tong_hd_bandau').val()) || 0;
        var landau = parseFloat($('#canho-tien_hd_landau').val()) || 0;
        var conlai = total - landau;
        if (conlai < 0) conlai = 0;
        
        $('#canho-tien_hd_conlai-disp').val(conlai).trigger('change');
    }

    $('#canho-giatri_hd-disp, #canho-d_sotien_thu-disp').on('change keyup input', function() {
        calculateSoTienConLai();
    });

    $('#canho-tong_hd_bandau-disp, #canho-tien_hd_landau-disp').on('change keyup input', function() {
        calculateTienHdConLai();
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

    $(document).on('change', 'input[type="file"][name^="file_attach"]', function() {
        var allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'];
        var invalidFiles = [];
        for (var i = 0; i < this.files.length; i++) {
            var file = this.files[i];
            var ext = file.name.split('.').pop().toLowerCase();
            if (allowedExtensions.indexOf(ext) === -1 || (file.type && file.type.indexOf('image/') !== 0)) {
                invalidFiles.push(file.name);
            }
        }
        if (invalidFiles.length > 0) {
            alert('Hệ thống chỉ chấp nhận tải lên các tệp tin dạng HÌNH ẢNH (jpg, jpeg, png, gif, webp)!\\n\\nCác file không hợp lệ: ' + invalidFiles.join(', '));
            this.value = '';
        }
    });
JS;
$this->registerJs($js);
?>
