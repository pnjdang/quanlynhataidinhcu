<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use kartik\form\ActiveForm;
use kartik\select2\Select2;
use kartik\number\NumberControl;
use kartik\date\DatePicker;
use kartik\switchinput\SwitchInput;
use app\modules\danhmuc\models\DmHinhthucbotri;
use app\modules\danhmuc\models\DmTiendobotri;

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\CanHo|app\modules\quanly\models\NenDat */
/* @var $type string */
/* @var $existingFiles app\modules\commons\models\SysFiles[] */

$isNenDat = ($type === 'nendat' || $model instanceof \app\modules\quanly\models\NenDat);
$unitName = !empty($model->sohieu_can) ? $model->sohieu_can : ('#' . $model->id);
$locationName = $isNenDat
    ? (($model->khuTdc->ten_khu ?? '-') . (($model->khuTdc && $model->khuTdc->phuongxa) ? ' — ' . $model->khuTdc->phuongxa->ten : ''))
    : (($model->chungcu->ten_chungcu ?? '-') . (($model->chungcu && $model->chungcu->phuongxa) ? ' — ' . $model->chungcu->phuongxa->ten : ''));

$model->banve_raso = in_array($model->banve_raso, [true, 't', 1, '1'], true) ? 1 : 0;
$model->hd_tragop = in_array($model->hd_tragop, [true, 't', 1, '1'], true) ? 1 : 0;

$tiendoData = ArrayHelper::map(DmTiendobotri::find()->where(['status' => 1])->orderBy(['id' => SORT_ASC])->all(), 'id', 'ten');
$tdId = (int) ($model->tiendo_id ?: 3);
$tdName = $tiendoData[$tdId] ?? 'Đã có quyết định bố trí tái định cư';
$tdBadgeClass = ($tdId === 2) ? 'bg-success text-white' : 'bg-primary text-white';

$moneyMask = ['prefix' => 'đ ', 'groupSeparator' => '.', 'radixPoint' => ',', 'allowMinus' => false, 'rightAlign' => false];
$dateOptions = function ($attribute) use ($model) {
    return [
        'options' => [
            'placeholder' => 'dd/mm/yyyy',
            'value' => $model::formatDateDisplay($model->$attribute),
            'id' => 'hd-' . $attribute,
        ],
        'pluginOptions' => ['autoclose' => true, 'format' => 'dd/mm/yyyy', 'todayHighlight' => true, 'container' => '#modal-hopdong'],
    ];
};
$switchOptions = function ($on, $off, $attr) {
    return [
        'options' => ['uncheck' => '0', 'id' => 'hd-' . $attr],
        'pluginOptions' => ['onText' => $on, 'offText' => $off],
    ];
};

$actionRoute = $isNenDat ? ['update-nendat', 'id' => $model->id] : ['update-canho', 'id' => $model->id];
$qds = $model->qdDieuChinhs ?? [];
$latestQd = !empty($qds) ? $qds[count($qds) - 1] : null;
$chuhoNames = !empty($model->chuHos)
    ? array_values(array_filter(ArrayHelper::getColumn($model->chuHos, 'hoten')))
    : (!empty($model->chuho_1) ? [$model->chuho_1] : []);
?>

<div class="modal-hopdong-wrapper">
    <?php $form = ActiveForm::begin([
        'id' => 'form-hopdong-modal',
        'action' => Url::to($actionRoute),
        'options' => ['enctype' => 'multipart/form-data'],
    ]); ?>

    <input type="hidden" name="handover_action" id="hd-handover-action" value="chuabangiao">

    <!-- Thông tin tóm tắt QĐ & Chủ hộ -->
    <div class="alert alert-light border d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <div class="fw-bold text-primary fs-6">
                <i class="fa <?= $isNenDat ? 'fa-map-marked-alt' : 'fa-building' ?> me-1"></i>
                <?= Html::encode(($isNenDat ? 'Nền đất ' : 'Căn hộ ') . $unitName) ?>
                <span class="text-muted fw-normal small ms-1">(<?= Html::encode($locationName) ?>)</span>
            </div>
            <div class="small text-dark mt-1">
                <strong>Chủ hộ:</strong> <?= !empty($chuhoNames) ? Html::encode(implode(', ', $chuhoNames)) : '<span class="text-muted">Chưa cập nhật</span>' ?>
                <?php if ($latestQd): ?>
                    <span class="mx-2 text-muted">|</span>
                    <strong>Số QĐ bố trí:</strong> <span class="text-primary fw-semibold"><?= Html::encode($latestQd->so_qd) ?></span>
                    <?= $latestQd->ngay_qd ? ' (' . Html::encode($latestQd->formatDisplayDate()) . ')' : '' ?>
                <?php endif; ?>
            </div>
        </div>
        <div class="text-end">
            <div class="small text-muted mb-1">Tiến độ hiện tại</div>
            <span class="badge <?= $tdBadgeClass ?> px-3 py-2"><?= Html::encode($tdName) ?></span>
        </div>
    </div>

    <!-- Cụm Hợp đồng & Bàn giao -->
    <div class="card border mb-3">
        <div class="card-header bg-light py-2">
            <h6 class="mb-0 fw-bold text-primary"><i class="fa fa-file-contract me-1"></i> Thông tin Hợp đồng &amp; Bàn giao</h6>
        </div>
        <div class="card-body">
            <div class="row g-3 mb-3">
                <?php if ($isNenDat): ?>
                    <div class="col-md-4">
                        <?= $form->field($model, 'hinhthuc_botri')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-4">
                        <?= $form->field($model, 'thoihan_sudung')->textInput(['maxlength' => true]) ?>
                    </div>
                <?php else: ?>
                    <div class="col-md-4">
                        <?= $form->field($model, 'hinhthucbotri_id')->widget(Select2::class, [
                            'data' => ArrayHelper::map(DmHinhthucbotri::find()->where(['status' => 1])->all(), 'id', 'ten'),
                            'options' => ['placeholder' => 'Chọn hình thức bố trí...', 'id' => 'hd-hinhthucbotri_id'],
                            'pluginOptions' => ['allowClear' => true, 'dropdownParent' => new \yii\web\JsExpression('$("#modal-hopdong")')],
                        ]) ?>
                    </div>
                    <div class="col-md-4">
                        <?= $form->field($model, 'thoi_han_su_dung')->textInput(['maxlength' => true]) ?>
                    </div>
                <?php endif; ?>
                <div class="col-md-4">
                    <?= $form->field($model, 'ngay_hethan_botri')->widget(DatePicker::class, $dateOptions('ngay_hethan_botri')) ?>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <?= $form->field($model, 'so_hd')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($model, 'ngay_hd')->widget(DatePicker::class, $dateOptions('ngay_hd')) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($model, 'banve_raso')->widget(SwitchInput::class, $switchOptions('Đã nộp', 'Chưa nộp', 'banve_raso')) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($model, 'hd_tragop')->widget(SwitchInput::class, $switchOptions('Có', 'Không', 'hd_tragop')) ?>
                </div>
            </div>

            <div class="border-top pt-3 mt-2 mb-2 text-uppercase small fw-bold text-muted">Giá trị &amp; thanh toán</div>
            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <?= $form->field($model, 'giatri_hd')->widget(NumberControl::class, [
                        'maskedInputOptions' => $moneyMask,
                        'displayOptions' => ['id' => 'hd-giatri_hd-disp'],
                        'options' => ['id' => 'hd-giatri_hd'],
                    ]) ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($model, 'd_sotien_thu')->widget(NumberControl::class, [
                        'maskedInputOptions' => $moneyMask,
                        'displayOptions' => ['id' => 'hd-d_sotien_thu-disp'],
                        'options' => ['id' => 'hd-d_sotien_thu'],
                    ]) ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($model, 'd_sotien_conlai')->widget(NumberControl::class, [
                        'maskedInputOptions' => $moneyMask,
                        'displayOptions' => ['readonly' => true, 'class' => 'form-control bg-light fw-semibold', 'id' => 'hd-d_sotien_conlai-disp'],
                        'options' => ['id' => 'hd-d_sotien_conlai'],
                    ]) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'tong_hd_dieuchinh_goc')->widget(NumberControl::class, [
                        'maskedInputOptions' => $moneyMask,
                        'displayOptions' => ['id' => 'hd-tong_hd_dieuchinh_goc-disp'],
                        'options' => ['id' => 'hd-tong_hd_dieuchinh_goc'],
                    ]) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'tong_hd_dieuchinh_lai')->widget(NumberControl::class, [
                        'maskedInputOptions' => $moneyMask,
                        'displayOptions' => ['id' => 'hd-tong_hd_dieuchinh_lai-disp'],
                        'options' => ['id' => 'hd-tong_hd_dieuchinh_lai'],
                    ]) ?>
                </div>
            </div>

            <div class="border-top pt-3 mt-2 mb-2 text-uppercase small fw-bold text-muted">Phụ lục, bàn giao &amp; thanh lý</div>
            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <?= $form->field($model, 'ngay_bangiao')->widget(DatePicker::class, $dateOptions('ngay_bangiao')) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($model, 'dv_bangiao')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($model, 'so_bbbg')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($model, 'ngay_bbbg')->widget(DatePicker::class, $dateOptions('ngay_bbbg')) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($model, 'so_plhd')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($model, 'ngay_plhd')->widget(DatePicker::class, $dateOptions('ngay_plhd')) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($model, 'so_bbtl')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($model, 'ngay_bbtl')->widget(DatePicker::class, $dateOptions('ngay_bbtl')) ?>
                </div>
            </div>

            <div class="border-top pt-3 mt-2 mb-2 text-uppercase small fw-bold text-danger"><i class="fa fa-exclamation-triangle me-1"></i> Hợp đồng đã hủy / Thay thế</div>
            <div class="row g-3">
                <div class="col-md-3">
                    <?= $form->field($model, 'so_hd_huy')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($model, 'ngay_hd_huy')->widget(DatePicker::class, $dateOptions('ngay_hd_huy')) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($model, 'so_bbtl_huy')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($model, 'ngay_bbtl_huy')->widget(DatePicker::class, $dateOptions('ngay_bbtl_huy')) ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Upload nhiều file hợp đồng đính kèm -->
    <div class="card border mb-3">
        <div class="card-header bg-light py-2">
            <h6 class="mb-0 fw-bold text-primary"><i class="fa fa-paperclip me-1"></i> File Hợp đồng &amp; Biên bản bàn giao đính kèm</h6>
        </div>
        <div class="card-body">
            <?= Html::fileInput('hopdong_files[]', null, [
                'multiple' => true,
                'class' => 'form-control',
                'accept' => '.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.zip,.rar,.7z,image/*',
            ]) ?>
            <div class="form-text text-muted mb-2">Có thể chọn nhiều file cùng lúc (Hợp đồng, Phụ lục, Biên bản bàn giao, Phiếu thu/Biên lai...).</div>

            <?php if (!empty($existingFiles)): ?>
                <div class="mt-2">
                    <div class="small fw-semibold text-muted mb-1">Danh sách file hợp đồng đã tải lên (<?= count($existingFiles) ?>):</div>
                    <ul class="list-group list-group-flush border rounded">
                        <?php foreach ($existingFiles as $hf): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center py-2 hd-file-row">
                                <a href="<?= Url::to(['download-file', 'id' => $hf->id]) ?>" target="_blank" class="text-decoration-none fw-semibold text-truncate" style="max-width: 75%;">
                                    <i class="fa fa-file-contract text-primary me-2"></i><?= Html::encode($hf->file_name) ?>
                                    <small class="text-muted ms-1">(<?= Yii::$app->formatter->asShortSize($hf->file_size ?: 0) ?>)</small>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger border-0 btn-rm-hd-file" data-file-id="<?= (int) $hf->id ?>" title="Gỡ file này khi lưu">
                                    <i class="fa fa-times"></i>
                                </button>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            <div id="hd-deleted-files-bag"></div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center pt-2 border-top flex-wrap gap-2">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Đóng</button>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-warning px-3 btn-hd-submit" data-action="chuabangiao" title="Lưu thông tin và giữ/trả tiến độ về Đã có QĐ bố trí TĐC">
                <i class="fa fa-clock me-1"></i> Chưa bàn giao
            </button>
            <button type="submit" class="btn btn-success px-4 btn-hd-submit" data-action="bangiao" title="Lưu thông tin và chuyển tiến độ sang Đã bàn giao cho người dân">
                <i class="fa fa-check-circle me-1"></i> Bàn giao
            </button>
        </div>
    </div>

    <?php ActiveForm::end(); ?>
</div>

<?php
$js = <<<JS
(function($) {
    function recalcConLai() {
        var giatri = parseFloat($('#hd-giatri_hd').val()) || 0;
        var thu = parseFloat($('#hd-d_sotien_thu').val()) || 0;
        var conlai = giatri - thu;
        if (conlai < 0) conlai = 0;
        $('#hd-d_sotien_conlai-disp').val(conlai).trigger('change');
    }
    $('#hd-giatri_hd-disp, #hd-d_sotien_thu-disp').off('.hdcalc').on('change.hdcalc keyup.hdcalc input.hdcalc', recalcConLai);

    $(document).off('click.hdfile', '.btn-rm-hd-file').on('click.hdfile', '.btn-rm-hd-file', function() {
        var fid = $(this).data('file-id');
        if (fid && confirm('Gỡ file hợp đồng này khi bấm Lưu?')) {
            $('#hd-deleted-files-bag').append('<input type="hidden" name="delete_hd_file_ids[]" value="' + fid + '">');
            $(this).closest('.hd-file-row').remove();
        }
    });
})(jQuery);
JS;
$this->registerJs($js);
?>
