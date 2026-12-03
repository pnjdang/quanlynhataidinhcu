<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use kartik\form\ActiveForm;
use kartik\select2\Select2;
use app\modules\danhmuc\models\DmTiendobotri;

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\CanHo|app\modules\quanly\models\NenDat */
/* @var $dot app\modules\quanly\models\DotDangky */
/* @var $type string */

$isNenDat = ($type === 'nendat' || $model instanceof \app\modules\quanly\models\NenDat);
$unitName = !empty($model->sohieu_can) ? $model->sohieu_can : ('#' . $model->id);
$locationName = $isNenDat
    ? (($model->khuTdc->ten_khu ?? '-') . (($model->khuTdc && $model->khuTdc->phuongxa) ? ' — ' . $model->khuTdc->phuongxa->ten : ''))
    : (($model->chungcu->ten_chungcu ?? '-') . (($model->chungcu && $model->chungcu->phuongxa) ? ' — ' . $model->chungcu->phuongxa->ten : ''));

// Mặc định gắn Dự án bồi thường từ Đợt đăng ký nếu căn/nền chưa có
if (empty($model->da_boithuong_id) && $dot && !empty($dot->duan_id)) {
    $model->da_boithuong_id = $dot->duan_id;
}

$cleanText = function ($text) {
    return str_replace(["\r", "\n", "'", '"'], [' ', ' ', '’', '”'], (string) $text);
};
$initDaText = $model->duanBoithuong
    ? $cleanText($model->duanBoithuong->ten . ($model->duanBoithuong->ma ? ' (' . $model->duanBoithuong->ma . ')' : ''))
    : ($dot && $dot->duanDtc ? $cleanText($dot->duanDtc->ten . ($dot->duanDtc->ma ? ' (' . $dot->duanDtc->ma . ')' : '')) : $cleanText($model->da_boithuong));

$tiendoData = ArrayHelper::map(DmTiendobotri::find()->where(['status' => 1])->orderBy(['id' => SORT_ASC])->all(), 'id', 'ten');
$tdId = (int) ($model->tiendo_id ?: 1);
$tdName = $tiendoData[$tdId] ?? 'Chưa bố trí';
$tdBadgeClass = ($tdId === 2) ? 'bg-success text-white' : (($tdId === 3) ? 'bg-primary text-white' : 'bg-secondary text-white');
?>

<div class="modal-banhanh-qd-wrapper">
    <?php $form = ActiveForm::begin([
        'id' => 'form-banhanh-qd-modal',
        'action' => Url::to(['banhanh-qd-modal', 'id' => $model->id, 'dot_id' => $dot->id, 'type' => ($isNenDat ? 'nendat' : 'canho')]),
        'options' => ['enctype' => 'multipart/form-data'],
    ]); ?>

    <input type="hidden" name="submit_action" id="qd-submit-action-input" value="draft">

    <div class="alert alert-light border d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <div class="fw-bold text-primary fs-6">
                <i class="fa fa-file-signature me-1"></i>
                Ban hành Quyết định bố trí: <?= Html::encode(($isNenDat ? 'Nền đất ' : 'Căn hộ ') . $unitName) ?>
                <span class="text-muted fw-normal small ms-1">(<?= Html::encode($locationName) ?>)</span>
            </div>
            <div class="small text-muted mt-1">
                Khi bấm <strong>Lưu và chuyển HS</strong>, tiến độ sẽ tự động chuyển thành <strong>Đã có quyết định bố trí TĐC</strong> và chuyển sang trang Hợp đồng &amp; Bàn giao cho
                <strong><?= $isNenDat ? 'UBND Phường/Xã quản lý vị trí nền đất' : 'Trung tâm Quản lý nhà & Giám định XD' ?></strong>.
            </div>
        </div>
        <div class="text-end">
            <div class="small text-muted mb-1">Tiến độ hiện tại</div>
            <span class="badge <?= $tdBadgeClass ?> px-3 py-2"><?= Html::encode($tdName) ?></span>
        </div>
    </div>

    <div class="card border mb-3">
        <div class="card-header bg-light py-2">
            <h6 class="mb-0 fw-bold text-primary"><i class="fa fa-gavel me-1"></i> Cụm thông tin Quyết định bố trí tái định cư</h6>
        </div>
        <div class="card-body">
            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <?= $form->field($model, 'ma_qd_botri')->textInput(['maxlength' => true, 'placeholder' => 'Nhập mã căn/nền theo QĐ...']) ?>
                </div>
                <div class="col-md-8">
                    <?= $form->field($model, 'da_boithuong_id')->widget(Select2::class, [
                        'options' => ['placeholder' => 'Chọn dự án bồi thường...', 'id' => 'qd-da_boithuong_id'],
                        'pluginOptions' => [
                            'allowClear' => true,
                            'minimumInputLength' => 2,
                            'dropdownParent' => new \yii\web\JsExpression('$("#modal-boctham")'),
                            'ajax' => [
                                'url' => Url::to(['/quanly/duan-dtc/list']),
                                'dataType' => 'json',
                                'delay' => 250,
                                'data' => new \yii\web\JsExpression('function(params){return {q:params.term};}'),
                            ],
                            'escapeMarkup' => new \yii\web\JsExpression('function(markup){return markup;}'),
                            'templateResult' => new \yii\web\JsExpression('function(data){return data.text;}'),
                            'templateSelection' => new \yii\web\JsExpression('function(data){return data.text;}'),
                        ],
                        'initValueText' => $initDaText,
                    ]) ?>
                </div>
            </div>

            <div class="border-top pt-3">
                <label class="form-label fw-bold text-dark">Quyết định bố trí tái định cư (ban đầu và điều chỉnh/bổ sung)</label>
                <?= $this->render('@app/modules/quanly/views/common/_qd_dieuchinh_table', [
                    'models' => $model->qdDieuChinhs,
                    'canEdit' => true,
                ]) ?>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center pt-2 border-top flex-wrap gap-2">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Đóng</button>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-outline-primary px-3 btn-qd-submit" data-action="draft">
                <i class="fa fa-save me-1"></i> Lưu nháp
            </button>
            <button type="submit" class="btn btn-success px-4 btn-qd-submit" data-action="forward">
                <i class="fa fa-paper-plane me-1"></i> Lưu và chuyển HS
            </button>
        </div>
    </div>

    <?php ActiveForm::end(); ?>
</div>
