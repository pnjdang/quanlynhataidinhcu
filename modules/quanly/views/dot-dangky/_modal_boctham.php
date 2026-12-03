<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use kartik\form\ActiveForm;
use kartik\select2\Select2;
use app\modules\danhmuc\models\DmPhaply;
use app\modules\danhmuc\models\DmTinhtrangVatly;
use app\modules\danhmuc\models\DmTiendobotri;

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\CanHo|app\modules\quanly\models\NenDat */
/* @var $dot app\modules\quanly\models\DotDangky */
/* @var $type string */
/* @var $existingBtFiles app\modules\commons\models\SysFiles[] */

$isNenDat = ($type === 'nendat' || $model instanceof \app\modules\quanly\models\NenDat);
$unitName = !empty($model->sohieu_can) ? $model->sohieu_can : ('#' . $model->id);
$locationName = $isNenDat
    ? (($model->khuTdc->ten_khu ?? '-') . (($model->khuTdc && $model->khuTdc->phuongxa) ? ' — ' . $model->khuTdc->phuongxa->ten : ''))
    : (($model->chungcu->ten_chungcu ?? '-') . (($model->chungcu && $model->chungcu->phuongxa) ? ' — ' . $model->chungcu->phuongxa->ten : ''));

$tiendoData = ArrayHelper::map(DmTiendobotri::find()->where(['status' => 1])->orderBy(['id' => SORT_ASC])->all(), 'id', 'ten');
$tdId = (int) ($model->tiendo_id ?: 1);
$tdName = $tiendoData[$tdId] ?? 'Chưa bố trí';
$tdBadgeClass = ($tdId === 2) ? 'bg-success text-white' : (($tdId === 3) ? 'bg-primary text-white' : 'bg-secondary text-white');
$isBoctham = in_array($model->trangthai_boctham, [true, 1, '1', 't', 'true'], true);
?>

<div class="modal-boctham-wrapper">
    <?php $form = ActiveForm::begin([
        'id' => 'form-boctham-modal',
        'action' => Url::to(['boctham-modal', 'id' => $model->id, 'dot_id' => $dot->id, 'type' => ($isNenDat ? 'nendat' : 'canho')]),
        'options' => ['enctype' => 'multipart/form-data'],
    ]); ?>

    <!-- Thông tin định danh & tiến độ tự động -->
    <div class="alert alert-light border d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <div class="fw-bold text-primary fs-6">
                <i class="fa <?= $isNenDat ? 'fa-map-marked-alt' : 'fa-building' ?> me-1"></i>
                <?= Html::encode(($isNenDat ? 'Nền đất ' : 'Căn hộ ') . $unitName) ?>
                <span class="text-muted fw-normal small ms-1">(<?= Html::encode($locationName) ?>)</span>
            </div>
            <?php if (!empty($model->ngay_boctham)): ?>
                <div class="small text-success mt-1">
                    <i class="fa fa-check-circle me-1"></i> Thời điểm ghi nhận bốc thăm:
                    <strong><?= Yii::$app->formatter->asDatetime($model->ngay_boctham, 'php:d/m/Y H:i') ?></strong>
                </div>
            <?php endif; ?>
        </div>
        <div class="text-end">
            <div class="small text-muted mb-1">Tiến độ hiện tại (tự động)</div>
            <span class="badge <?= $tdBadgeClass ?> px-3 py-2"><?= Html::encode($tdName) ?></span>
            <?php if ($isBoctham): ?>
                <span class="badge bg-success text-white px-2 py-2 ms-1"><i class="fa fa-dice me-1"></i>Đã bốc thăm</span>
            <?php endif; ?>
        </div>
    </div>

    <!-- 1. Trạng thái pháp lý & Tình trạng -->
    <div class="card border mb-3">
        <div class="card-header bg-light py-2">
            <h6 class="mb-0 fw-bold text-primary"><i class="fa fa-clipboard-check me-1"></i> 1. Tình trạng pháp lý &amp; hiện trạng</h6>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="<?= $isNenDat ? 'col-md-12' : 'col-md-6' ?>">
                    <?= $form->field($model, 'trangthaiphaply_id')->widget(Select2::class, [
                        'data' => ArrayHelper::map(DmPhaply::find()->where(['status' => 1])->all(), 'id', 'ten'),
                        'options' => ['placeholder' => 'Chọn trạng thái pháp lý...', 'id' => 'bt-trangthaiphaply_id'],
                        'pluginOptions' => ['allowClear' => true, 'dropdownParent' => new \yii\web\JsExpression('$("#modal-boctham")')],
                    ]) ?>
                </div>
                <?php if (!$isNenDat): ?>
                    <div class="col-md-6">
                        <?= $form->field($model, 'tinhtrangvatly_id')->widget(Select2::class, [
                            'data' => ArrayHelper::map(DmTinhtrangVatly::find()->where(['status' => 1])->all(), 'id', 'ten'),
                            'options' => ['placeholder' => 'Chọn tình trạng vật lý...', 'id' => 'bt-tinhtrangvatly_id'],
                            'pluginOptions' => ['allowClear' => true, 'dropdownParent' => new \yii\web\JsExpression('$("#modal-boctham")')],
                        ]) ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- 2. Chủ hộ & Ủy quyền -->
    <div class="card border mb-3">
        <div class="card-header bg-light py-2">
            <h6 class="mb-0 fw-bold text-primary"><i class="fa fa-users me-1"></i> 2. Chủ hộ &amp; Người được ủy quyền</h6>
        </div>
        <div class="card-body">
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <?= $form->field($model, 'nguoi_uyquyen')->textInput(['maxlength' => true, 'placeholder' => 'Họ và tên người được ủy quyền...']) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'sdt_uyquyen')->textInput(['maxlength' => true, 'placeholder' => 'Số điện thoại liên hệ...']) ?>
                </div>
            </div>
            <div class="border-top pt-3">
                <?= $this->render('@app/modules/quanly/views/common/_chuho_table', ['model' => $model]) ?>
            </div>
        </div>
    </div>

    <!-- 3. File minh chứng bốc thăm -->
    <div class="card border mb-3">
        <div class="card-header bg-light py-2">
            <h6 class="mb-0 fw-bold text-primary"><i class="fa fa-paperclip me-1"></i> 3. Tài liệu / Biên bản minh chứng bốc thăm</h6>
        </div>
        <div class="card-body">
            <?= Html::fileInput('boctham_files[]', null, [
                'multiple' => true,
                'class' => 'form-control',
                'accept' => '.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.zip,.rar,.7z,image/*',
            ]) ?>
            <div class="form-text text-muted mb-2">Có thể chọn nhiều file cùng lúc (Biên bản bốc thăm, phiếu bốc thăm, ảnh chụp... — PDF, Word, Excel, Ảnh).</div>

            <?php if (!empty($existingBtFiles)): ?>
                <div class="mt-2">
                    <div class="small fw-semibold text-muted mb-1">File minh chứng đã tải lên (<?= count($existingBtFiles) ?>):</div>
                    <ul class="list-group list-group-flush border rounded">
                        <?php foreach ($existingBtFiles as $bf): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center py-2 bt-file-row">
                                <a href="<?= Url::to(['/quanly/' . ($isNenDat ? 'nen-dat' : 'can-ho') . '/download-file', 'id' => $bf->id]) ?>" target="_blank" class="text-decoration-none fw-semibold text-truncate" style="max-width: 75%;">
                                    <i class="fa fa-file-alt text-primary me-2"></i><?= Html::encode($bf->file_name) ?>
                                    <small class="text-muted ms-1">(<?= Yii::$app->formatter->asShortSize($bf->file_size ?: 0) ?>)</small>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger border-0 btn-rm-bt-file" data-file-id="<?= (int) $bf->id ?>" title="Gỡ file này khi lưu">
                                    <i class="fa fa-times"></i>
                                </button>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            <div id="bt-deleted-files-bag"></div>
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2 pt-2 border-top">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Đóng</button>
        <button type="submit" class="btn btn-success px-4" id="btn-confirm-boctham">
            <i class="fa fa-check-circle me-1"></i> Lưu &amp; Xác nhận Đã bốc thăm
        </button>
    </div>

    <?php ActiveForm::end(); ?>
</div>

<?php
$js = <<<JS
(function($) {
    $(document).off('click.btfile', '.btn-rm-bt-file').on('click.btfile', '.btn-rm-bt-file', function() {
        var fid = $(this).data('file-id');
        if (fid && confirm('Gỡ file minh chứng này khi bấm Lưu?')) {
            $('#bt-deleted-files-bag').append('<input type="hidden" name="delete_bt_file_ids[]" value="' + fid + '">');
            $(this).closest('.bt-file-row').remove();
        }
    });
})(jQuery);
JS;
$this->registerJs($js);
?>
