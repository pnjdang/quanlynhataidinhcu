<?php

use kartik\file\FileInput;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use yii\base\DynamicModel;
use yii\helpers\Html;

$this->title = 'Thêm mới Dự án đầu tư công';
$this->params['breadcrumbs'][] = ['label' => 'Danh sách dự án đầu tư công', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="block block-themed">
    <div class="block-header d-flex justify-content-between align-items-center">
        <h3 class="block-title"><i class="fa fa-building me-2"></i><?= Html::encode($this->title) ?></h3>
        <i class="fa fa-file-alt text-white-50"></i>
    </div>
    <div class="block-content">
        <?php $form = ActiveForm::begin([
            'id' => 'fake-create-form',
            'options' => ['enctype' => 'multipart/form-data']
        ]); ?>

        <div class="row mb-3">
            <div class="col-md-6">
                <?= $form->field(new DynamicModel(['project_name']), 'project_name')
                    ->textInput(['placeholder' => 'Nhập tên dự án'])
                    ->label('Tên dự án') ?>
            </div>
            <div class="col-md-6">
                <?= $form->field(new DynamicModel(['phuongxa']), 'phuongxa')->widget(Select2::class, [
                    'data' => $dsphuongxa,
                    'options' => [
                        'placeholder' => 'Chọn phường/xã',
                        'multiple' => true,
                    ],
                    'pluginOptions' => ['allowClear' => true],
                ])->label('Đi qua các phường/xã') ?>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <?= $form->field(new DynamicModel(['policy']), 'policy')
                    ->textInput(['placeholder' => 'Chủ trương'])
                    ->label('Chủ trương') ?>
            </div>
            <div class="col-md-6">
                <?= $form->field(new DynamicModel(['decision']), 'decision')
                    ->textInput(['placeholder' => 'Số quyết định phê duyệt'])
                    ->label('Quyết định phê duyệt') ?>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-lg-12">
                <?= $form->field(new DynamicModel(['attachment']), 'attachment', ['enableClientValidation' => false])
                    ->widget(FileInput::class, [
                        'options' => [
                            'accept' => 'application/pdf',
                        ],
                        'pluginOptions' => [
                            'showPreview' => true,
                            'showCaption' => false,
                            'showCancel' => false,
                            'showUpload' => false,
                            'maxFileSize' => 15360, // 15MB
                            'browseLabel' => 'Chọn tệp đính kèm',
                            'caption' => 'Chọn tệp',
                            'showRemove' => true,
                            'removeLabel' => 'Xóa',
                            'removeClass' => 'btn btn-danger',
                            'dropZoneTitle' => 'Kéo & thả tệp đính kèm tại đây',
                            'dropZoneClickTitle' => 'hoặc bấm để chọn tệp',
                            'msgSizeTooLarge' => 'Tệp vượt quá 15MB, vui lòng chọn tệp khác!',
                            'msgUploadBegin' => 'Vui lòng đợi, hệ thống đang tải tệp...',
                            'allowedFileExtensions' => ['pdf'],
                            'previewFileType' => 'pdf',
                            'initialPreviewAsData' => true,
                            'initialPreview' => [],
                            'initialPreviewConfig' => [],
                        ],
                    ])->label('Tài liệu đính kèm') ?>
            </div>
        </div>
        <div class="row form-group pb-3">
            <div class="col-lg-12">
                <a class="btn btn-outline-secondary float-right" href="javascript:window.history.back()">
                    Quay lại
                </a>
                <button type="submit" class="btn btn-primary float-right">Lưu</button>
            </div>
        </div>
        <?php ActiveForm::end(); ?>
    </div>
</div>