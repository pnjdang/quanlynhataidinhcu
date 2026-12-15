<?php

use yii\helpers\Html;
use kartik\form\ActiveForm;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\DotDangky */
/* @var $form kartik\form\ActiveForm */
/* @var $existingFiles app\modules\commons\models\SysFiles[] */
?>

<?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>
<div class="block block-themed">
    <div class="block-header">
        <h5 class="mb-0">Thông tin đợt đăng ký</h5>
    </div>
    <div class="block-content">
        <?php if ($model->duan_id): ?>
            <?php
                  $duan = $model->duanDtc;
            ?>
            <?php if ($duan): ?>
                <?= Html::activeHiddenInput($model, 'duan_id') ?>
                <div class="alert alert-info mb-3">
                    <h6 class="alert-heading fw-bold mb-1">Thông tin dự án</h6>
                    <p class="mb-0">
                        <strong>Tên dự án:</strong> <?= Html::encode($duan->ten) ?><br>
                        <strong>Mã dự án:</strong> <?= Html::encode($duan->ma) ?><br>
                        <strong>Chủ đầu tư:</strong> <?= Html::encode($duan->chudautu) ?>
                        <?php if ($duan->phuongxas): ?>
                        <br><strong>Các phường/xã bị ảnh hưởng:</strong> <?= Html::encode(implode(', ', \yii\helpers\ArrayHelper::getColumn($duan->phuongxas, 'ten'))) ?>
                        <?php endif; ?>
                    </p>
                </div>
            <?php endif; ?>
        <?php endif; ?>
        
        <div class="row mb-3">
            <div class="col-md-12 col-sm-12">
                <?= $form->field($model, 'ten')->textInput(['maxlength' => true]) ?>
            </div>
            <div class="col-md-4 col-sm-12">
                <?= $form->field($model, 'nhucau_canho')->textInput(['type' => 'number', 'step' => 'any']) ?>
            </div>
            <div class="col-md-4 col-sm-12">
                <?= $form->field($model, 'nhucau_nendat')->textInput(['type' => 'number', 'step' => 'any']) ?>
            </div>
            <div class="col-md-4 col-sm-12">
                <?= $form->field($model, 'thoihan')->textInput(['type' => 'date']) ?>
            </div>
            <div class="col-md-12">
                <div class="mb-3">
                    <label class="form-label">Tài liệu đính kèm</label>
                    <?= Html::fileInput('file_attach[]', null, ['class' => 'form-control', 'multiple' => true]) ?>
                    
                    <?php if (!empty($existingFiles)): ?>
                        <div class="mt-2">
                            <label class="form-label small text-muted">File đã tải lên:</label>
                            <ul class="list-group list-group-flush">
                                <?php foreach ($existingFiles as $file): ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-1" id="file-item-<?= $file->id ?>">
                                        <a href="<?= Url::to(['download-file', 'id' => $file->id]) ?>" target="_blank" class="text-decoration-none">
                                            <i class="fa fa-paperclip me-1"></i> <?= Html::encode($file->file_name) ?>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger border-0 btn-delete-file" data-id="<?= $file->id ?>" title="Xóa file">
                                            <i class="fa fa-times"></i>
                                        </button>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$backUrl = method_exists($this->context, 'getBackListUrl') ? $this->context->getBackListUrl() : ['index'];
$ctxParams = (!$model->isNewRecord && method_exists($this->context, 'withContextParams'))
    ? $this->context->withContextParams(['id' => $model->id])
    : ['id' => $model->id];
?>
<div class="dot-sticky-spacer"></div>
<div class="dot-sticky-action-bar">
    <div class="content py-0">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <a href="<?= Url::to($backUrl) ?>" class="btn btn-secondary">
                <i class="fa fa-arrow-left me-1"></i> Quay lại
            </a>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <?= Html::submitButton("<i class='fa fa-save me-1'></i>Lưu và thoát", ['class' => 'btn btn-primary', 'name' => 'save-and-exit', 'value' => '1']) ?>
                <?php if ($model->isNewRecord): ?>
                    <?= Html::submitButton("Tiếp tục Bước 2 <i class='fa fa-arrow-right ms-1'></i>", ['class' => 'btn btn-success', 'name' => 'save-and-continue', 'value' => '1']) ?>
                <?php else: ?>
                    <a href="<?= Url::to(array_merge(['select-ccktdc'], $ctxParams)) ?>" class="btn btn-success">
                        Tiếp tục Bước 2 <i class="fa fa-arrow-right ms-1"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<style>
    .dot-sticky-action-bar {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        z-index: 1030;
        background: rgba(255, 255, 255, 0.96);
        backdrop-filter: blur(8px);
        border-top: 1px solid #dee2e6;
        box-shadow: 0 -4px 16px rgba(15, 23, 42, 0.08);
        padding: 0.75rem 0;
    }
    .dot-sticky-spacer {
        height: 76px;
    }
</style>
<?php ActiveForm::end(); ?>

<?php
$this->registerJs(<<<JS
    $('.btn-delete-file').on('click', function() {
        var fileId = $(this).data('id');
        if(confirm('Bạn có chắc chắn muốn xóa file này?')) {
            $.post('delete-file?id=' + fileId, {_csrf: yii.getCsrfToken()}, function(data) {
                if(data.success) {
                    $('#file-item-' + fileId).remove();
                } else {
                    alert('Xóa thất bại: ' + (data.message || 'Lỗi không xác định'));
                }
            });
        }
    });
JS
);
?>
