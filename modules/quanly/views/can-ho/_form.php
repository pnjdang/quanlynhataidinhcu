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

                <!-- Card 1: Thông tin cơ bản & Vị trí -->
                <div class="card mb-4 border">
                    <div class="card-header bg-light py-2">
                        <h6 class="mb-0 fw-bold text-primary"><i class="fa fa-info-circle me-1"></i> 1. Thông tin cơ bản & Vị trí</h6>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-12">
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
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <?php 
                                    if ($model->trangthai_loai === null || $model->trangthai_loai === '') {
                                        $model->trangthai_loai = 0;
                                    }
                                ?>
                                <?= $form->field($model, 'trangthai_loai')->radioList([0 => 'Nhà ở Tái định cư', 1 => 'Đấu giá', 2 => 'Nhà ở xã hội'], ['inline' => true]) ?>
                            </div>
                            <div class="col-md-4">
                                <?php
                                if ($model->trangthai_dacbiet === true || $model->trangthai_dacbiet === 't' || $model->trangthai_dacbiet == 1) {
                                    $model->trangthai_dacbiet = 1;
                                } elseif ($model->trangthai_dacbiet === false || $model->trangthai_dacbiet === 'f' || $model->trangthai_dacbiet === 0 || $model->trangthai_dacbiet === '0') {
                                    $model->trangthai_dacbiet = 0;
                                }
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

                        <div class="row mb-3">
                            <div class="col-md-3">
                                <?= $form->field($model, 'ch_madinhdanh')->textInput(['maxlength' => true, 'placeholder' => 'Nhập mã định danh...'])->label('Mã định danh căn hộ') ?>
                            </div>
                            <div class="col-md-3">
                                <?= $form->field($model, 'khoi')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-3">
                                <?= $form->field($model, 'tang')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-3">
                                <?= $form->field($model, 'sohieu_can')->textInput(['maxlength' => true]) ?>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-3">
                                <?= $form->field($model, 'sophong_ngu')->textInput(['type' => 'number']) ?>
                            </div>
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
                                <?= $form->field($model, 'dv_quanly')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-3">
                                <?= $form->field($model, 'quyetdinh')->textInput(['maxlength' => true]) ?>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-3">
                                <?= $form->field($model, 'ngay_tiepnhan')->widget(DatePicker::class, [
                                    'options' => [
                                        'placeholder' => 'Chọn ngày...',
                                        'value' => $model::formatDateDisplay($model->ngay_tiepnhan)
                                    ],
                                    'pluginOptions' => ['autoclose' => true, 'format' => 'dd/mm/yyyy']
                                ]); ?>
                            </div>
                            <div class="col-md-3">
                                <?= $form->field($model, 'ngay_bangiao')->widget(DatePicker::class, [
                                    'options' => [
                                        'placeholder' => 'Chọn ngày...',
                                        'value' => $model::formatDateDisplay($model->ngay_bangiao)
                                    ],
                                    'pluginOptions' => ['autoclose' => true, 'format' => 'dd/mm/yyyy']
                                ]); ?>
                            </div>
                            <div class="col-md-6">
                                <?= $form->field($model, 'thoi_han_su_dung')->textInput(['maxlength' => true]) ?>
                            </div>
                        </div>

                        <div class="row mb-3">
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

                        <div class="row mb-3">
                            <div class="col-md-3">
                                <?= $form->field($model, 'hinhthucbotri_id')->widget(Select2::class, [
                                    'data' => ArrayHelper::map(DmHinhthucbotri::find()->where(['status' => 1])->all(), 'id', 'ten'),
                                    'options' => ['placeholder' => 'Chọn hình thức bố trí...'],
                                    'pluginOptions' => [
                                        'allowClear' => true
                                    ],
                                ]) ?>
                            </div>
                            <div class="col-md-3">
                                <?= $form->field($model, 'tinhtrangvatly_id')->widget(Select2::class, [
                                    'data' => ArrayHelper::map(DmTinhtrangVatly::find()->where(['status' => 1])->all(), 'id', 'ten'),
                                    'options' => ['placeholder' => 'Chọn tình trạng...'],
                                    'pluginOptions' => [
                                        'allowClear' => true
                                    ],
                                ]) ?>
                            </div>
                            <div class="col-md-3">
                                <?= $form->field($model, 'trangthaiphaply_id')->widget(Select2::class, [
                                    'data' => ArrayHelper::map(DmPhaply::find()->where(['status' => 1])->all(), 'id', 'ten'),
                                    'options' => ['placeholder' => 'Chọn pháp lý...'],
                                    'pluginOptions' => [
                                        'allowClear' => true
                                    ],
                                ]) ?>
                            </div>
                            <div class="col-md-3">
                                <?php 
                                $tiendoData = ArrayHelper::map(DmTiendobotri::find()->where(['status' => 1])->all(), 'id', 'ten');
                                if (!$model->tiendo_id && !empty($tiendoData)) {
                                    $model->tiendo_id = key($tiendoData);
                                }
                                ?>
                                <?= $form->field($model, 'tiendo_id')->widget(Select2::class, [
                                    'data' => $tiendoData,
                                    'options' => ['placeholder' => 'Chọn tiến độ...'],
                                ]) ?>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-3">
                                <?= $form->field($model, 'dv_bangiao')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-3">
                                <?= $form->field($model, 'phap_ly_giao_quan_ly')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-3">
                                <?= $form->field($model, 'don_vi_duoc_giao_quan_ly')->textInput(['maxlength' => true]) ?>
                            </div>
                            <!-- <div class="col-md-3">
                                <?php 
                                    if ($model->trangthai_capgiay === true || $model->trangthai_capgiay === 't' || $model->trangthai_capgiay == 1) {
                                        $model->trangthai_capgiay = 1;
                                    } elseif ($model->trangthai_capgiay === false || $model->trangthai_capgiay === 'f' || $model->trangthai_capgiay === 0 || $model->trangthai_capgiay === '0') {
                                        $model->trangthai_capgiay = 0;
                                    }
                                ?>
                                <?php $form->field($model, 'trangthai_capgiay')->widget(SwitchInput::class, [
                                    'options' => ['uncheck' => '0'],
                                    'pluginOptions' => [
                                        'onText' => 'Đã cấp',
                                        'offText' => 'Chưa cấp',
                                    ],
                                ]) ?>
                            </div> -->
                        </div>

                        <?= $form->field($model, 'ghichu')->textarea(['rows' => 3]) ?>

                        <div class="row mb-3 mt-3">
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
                                <?= $form->field($model, 'file_attach[]')->fileInput([
                                    'multiple' => true, 
                                    'accept' => 'image/png, image/jpeg, image/jpg, image/gif, image/webp',
                                    'id' => 'canho-file-attach-input'
                                ])->label(false) ?>
                            </div>
                        </div>

                        <!-- Tài liệu đính kèm -->
                        <div class="row mb-3 mt-3">
                            <div class="col-lg-12 mb-2">
                                <h6 class="fw-bold text-primary"><i class="fa fa-paperclip me-1"></i> Tài liệu đính kèm</h6>
                            </div>
                            <div class="col-lg-12">
                                <?= Html::fileInput('doc_file_attach[]', null, [
                                    'multiple' => true, 
                                    'class' => 'form-control',
                                    'accept' => '.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.zip,.rar,.7z,image/*'
                                ]) ?>
                                <div class="form-text text-muted">Hỗ trợ tải lên các tệp tài liệu: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, TXT, ZIP, RAR, 7Z...</div>
                                
                                <?php if (isset($existingDocFiles) && !empty($existingDocFiles)): ?>
                                    <div class="mt-3">
                                        <label class="form-label small text-muted fw-bold">Danh sách tài liệu đã tải lên:</label>
                                        <ul class="list-group">
                                            <?php foreach ($existingDocFiles as $docFile): ?>
                                                <li class="list-group-item d-flex justify-content-between align-items-center py-2" id="file-<?= $docFile->id ?>">
                                                    <div>
                                                        <i class="fa fa-file-alt text-primary me-2"></i>
                                                        <a href="<?= Url::to(['download-file', 'id' => $docFile->id]) ?>" target="_blank" class="fw-semibold text-decoration-none">
                                                            <?= Html::encode($docFile->file_name) ?>
                                                        </a>
                                                        <small class="text-muted ms-2">(<?= Yii::$app->formatter->asShortSize($docFile->file_size ?: 0) ?>)</small>
                                                    </div>
                                                    <button type="button" class="btn btn-outline-danger btn-sm border-0 delete-file-btn" data-id="<?= $docFile->id ?>" title="Xóa tài liệu">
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

                <!-- Card 2: Quyết định bố trí -->
                <div class="card mb-4 border">
                    <div class="card-header bg-light py-2">
                        <h6 class="mb-0 fw-bold text-primary"><i class="fa fa-file-signature me-1"></i> 2. Quyết định bố trí</h6>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-3">
                                <?= $form->field($model, 'ma_qd_botri')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-3">
                                <?= $form->field($model, 'da_boithuong')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-3">
                                <?= $form->field($model, 'hinhthuc_botri')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-3">
                                <?= $form->field($model, 'thoihan_sudung')->textInput(['maxlength' => true]) ?>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <?= $form->field($model, 'soqd_botri_bandau')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-4">
                                <?= $form->field($model, 'ngayqd_botri_bandau')->widget(DatePicker::class, [
                                    'options' => [
                                        'placeholder' => 'Chọn ngày...',
                                        'value' => $model::formatDateDisplay($model->ngayqd_botri_bandau)
                                    ],
                                    'pluginOptions' => ['autoclose' => true, 'format' => 'dd/mm/yyyy']
                                ]); ?>
                            </div>
                            <div class="col-md-4">
                                <?= $form->field($model, 'noiqd_botri_bandau')->textInput(['maxlength' => true]) ?>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <?= $form->field($model, 'soqd_botri_dieuchinh')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-4">
                                <?= $form->field($model, 'ngayqd_botri_dieuchinh')->widget(DatePicker::class, [
                                    'options' => [
                                        'placeholder' => 'Chọn ngày...',
                                        'value' => $model::formatDateDisplay($model->ngayqd_botri_dieuchinh)
                                    ],
                                    'pluginOptions' => ['autoclose' => true, 'format' => 'dd/mm/yyyy']
                                ]); ?>
                            </div>
                            <div class="col-md-4">
                                <?= $form->field($model, 'noiqd_botri_dieuchinh')->textInput(['maxlength' => true]) ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <?= $form->field($model, 'ngay_hethan_botri')->widget(DatePicker::class, [
                                    'options' => [
                                        'placeholder' => 'Chọn ngày...',
                                        'value' => $model::formatDateDisplay($model->ngay_hethan_botri)
                                    ],
                                    'pluginOptions' => ['autoclose' => true, 'format' => 'dd/mm/yyyy']
                                ]); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Hợp đồng & Bàn giao -->
                <div class="card mb-4 border">
                    <div class="card-header bg-light py-2">
                        <h6 class="mb-0 fw-bold text-primary"><i class="fa fa-file-contract me-1"></i> 3. Hợp đồng & Bàn giao</h6>
                    </div>
                    <div class="card-body">
                        <?php
                            $model->banve_raso = in_array($model->banve_raso, [true, 't', 1, '1'], true) ? 1 : 0;
                            $model->hd_tragop = in_array($model->hd_tragop, [true, 't', 1, '1'], true) ? 1 : 0;
                        ?>
                        <div class="row mb-3">
                            <div class="col-md-3">
                                <?= $form->field($model, 'so_hd')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-3">
                                <?= $form->field($model, 'ngay_hd')->widget(DatePicker::class, [
                                    'options' => [
                                        'placeholder' => 'Chọn ngày...',
                                        'value' => $model::formatDateDisplay($model->ngay_hd)
                                    ],
                                    'pluginOptions' => ['autoclose' => true, 'format' => 'dd/mm/yyyy']
                                ]); ?>
                            </div>
                            <div class="col-md-3">
                                <?= $form->field($model, 'banve_raso')->widget(SwitchInput::class, [
                                    'options' => ['uncheck' => '0'],
                                    'pluginOptions' => [
                                        'onText' => 'Đã nộp',
                                        'offText' => 'Chưa nộp',
                                    ],
                                ]) ?>
                            </div>
                            <div class="col-md-3">
                                <?= $form->field($model, 'hd_tragop')->widget(SwitchInput::class, [
                                    'options' => ['uncheck' => '0'],
                                    'pluginOptions' => [
                                        'onText' => 'Có',
                                        'offText' => 'Không',
                                    ],
                                ]) ?>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <?= $form->field($model, 'tong_hd_bandau')->widget(NumberControl::class, [
                                    'maskedInputOptions' => ['prefix' => 'đ ', 'groupSeparator' => '.', 'radixPoint' => ',', 'allowMinus' => false, 'rightAlign' => false],
                                ]) ?>
                            </div>
                            <div class="col-md-4">
                                <?= $form->field($model, 'tien_hd_landau')->widget(NumberControl::class, [
                                    'maskedInputOptions' => ['prefix' => 'đ ', 'groupSeparator' => '.', 'radixPoint' => ',', 'allowMinus' => false, 'rightAlign' => false],
                                ]) ?>
                            </div>
                            <div class="col-md-4">
                                <?= $form->field($model, 'tien_hd_conlai')->widget(NumberControl::class, [
                                    'maskedInputOptions' => ['prefix' => 'đ ', 'groupSeparator' => '.', 'radixPoint' => ',', 'allowMinus' => false, 'rightAlign' => false],
                                    'displayOptions' => ['readonly' => true],
                                ]) ?>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <?= $form->field($model, 'tong_hd_dieuchinh_goc')->widget(NumberControl::class, [
                                    'maskedInputOptions' => ['prefix' => 'đ ', 'groupSeparator' => '.', 'radixPoint' => ',', 'allowMinus' => false, 'rightAlign' => false],
                                ]) ?>
                            </div>
                            <div class="col-md-6">
                                <?= $form->field($model, 'tong_hd_dieuchinh_lai')->widget(NumberControl::class, [
                                    'maskedInputOptions' => ['prefix' => 'đ ', 'groupSeparator' => '.', 'radixPoint' => ',', 'allowMinus' => false, 'rightAlign' => false],
                                ]) ?>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <?= $form->field($model, 'so_plhd')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-4">
                                <?= $form->field($model, 'ngay_plhd')->widget(DatePicker::class, [
                                    'options' => [
                                        'placeholder' => 'Chọn ngày...',
                                        'value' => $model::formatDateDisplay($model->ngay_plhd)
                                    ],
                                    'pluginOptions' => ['autoclose' => true, 'format' => 'dd/mm/yyyy']
                                ]); ?>
                            </div>
                            <div class="col-md-4">
                                <?= $form->field($model, 'so_bbbg')->textInput(['maxlength' => true]) ?>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <?= $form->field($model, 'ngay_bbbg')->widget(DatePicker::class, [
                                    'options' => [
                                        'placeholder' => 'Chọn ngày...',
                                        'value' => $model::formatDateDisplay($model->ngay_bbbg)
                                    ],
                                    'pluginOptions' => ['autoclose' => true, 'format' => 'dd/mm/yyyy']
                                ]); ?>
                            </div>
                            <div class="col-md-4">
                                <?= $form->field($model, 'so_bbtl')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-4">
                                <?= $form->field($model, 'ngay_bbtl')->widget(DatePicker::class, [
                                    'options' => [
                                        'placeholder' => 'Chọn ngày...',
                                        'value' => $model::formatDateDisplay($model->ngay_bbtl)
                                    ],
                                    'pluginOptions' => ['autoclose' => true, 'format' => 'dd/mm/yyyy']
                                ]); ?>
                            </div>
                        </div>

                        <div class="row border-top pt-3 mt-3">
                            <div class="col-md-12">
                                <h6 class="text-danger fw-bold"><i class="fa fa-exclamation-triangle me-1"></i> Hợp đồng đã hủy / Thay thế</h6>
                            </div>
                            <div class="col-md-3">
                                <?= $form->field($model, 'so_hd_huy')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-3">
                                <?= $form->field($model, 'ngay_hd_huy')->widget(DatePicker::class, [
                                    'options' => [
                                        'placeholder' => 'Chọn ngày...',
                                        'value' => $model::formatDateDisplay($model->ngay_hd_huy)
                                    ],
                                    'pluginOptions' => ['autoclose' => true, 'format' => 'dd/mm/yyyy']
                                ]); ?>
                            </div>
                            <div class="col-md-3">
                                <?= $form->field($model, 'so_bbtl_huy')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-3">
                                <?= $form->field($model, 'ngay_bbtl_huy')->widget(DatePicker::class, [
                                    'options' => [
                                        'placeholder' => 'Chọn ngày...',
                                        'value' => $model::formatDateDisplay($model->ngay_bbtl_huy)
                                    ],
                                    'pluginOptions' => ['autoclose' => true, 'format' => 'dd/mm/yyyy']
                                ]); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 4: Chủ hộ & Ủy quyền -->
                <div class="card mb-4 border">
                    <div class="card-header bg-light py-2">
                        <h6 class="mb-0 fw-bold text-primary"><i class="fa fa-users me-1"></i> 4. Chủ hộ & Ủy quyền</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Chủ hộ 1 -->
                            <div class="col-md-6 border-end">
                                <h6 class="fw-bold text-primary mb-3"><i class="fa fa-user me-1"></i> Chủ hộ 1</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <?= $form->field($model, 'chuho_1')->textInput(['maxlength' => true]) ?>
                                    </div>
                                    <div class="col-md-6">
                                        <?= $form->field($model, 'sdt_ch1')->textInput(['maxlength' => true]) ?>
                                    </div>
                                    <div class="col-md-6">
                                        <?= $form->field($model, 'ngaysinh_ch1')->widget(DatePicker::class, [
                                            'options' => [
                                                'placeholder' => 'Chọn ngày...',
                                                'value' => $model::formatDateDisplay($model->ngaysinh_ch1)
                                            ],
                                            'pluginOptions' => ['autoclose' => true, 'format' => 'dd/mm/yyyy']
                                        ]); ?>
                                    </div>
                                    <div class="col-md-6">
                                        <?= $form->field($model, 'cccd_ch1')->textInput(['maxlength' => true]) ?>
                                    </div>
                                    <div class="col-md-6">
                                        <?= $form->field($model, 'cccd_ngaycap_ch1')->widget(DatePicker::class, [
                                            'options' => [
                                                'placeholder' => 'Chọn ngày...',
                                                'value' => $model::formatDateDisplay($model->cccd_ngaycap_ch1)
                                            ],
                                            'pluginOptions' => ['autoclose' => true, 'format' => 'dd/mm/yyyy']
                                        ]); ?>
                                    </div>
                                    <div class="col-md-6">
                                        <?= $form->field($model, 'cccd_noicap_ch1')->textInput(['maxlength' => true]) ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Chủ hộ 2 -->
                            <div class="col-md-6">
                                <h6 class="fw-bold text-primary mb-3"><i class="fa fa-user me-1"></i> Chủ hộ 2</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <?= $form->field($model, 'chuho_2')->textInput(['maxlength' => true]) ?>
                                    </div>
                                    <div class="col-md-6">
                                        &nbsp;
                                    </div>
                                    <div class="col-md-6">
                                        <?= $form->field($model, 'ngaysinh_ch2')->widget(DatePicker::class, [
                                            'options' => [
                                                'placeholder' => 'Chọn ngày...',
                                                'value' => $model::formatDateDisplay($model->ngaysinh_ch2)
                                            ],
                                            'pluginOptions' => ['autoclose' => true, 'format' => 'dd/mm/yyyy']
                                        ]); ?>
                                    </div>
                                    <div class="col-md-6">
                                        <?= $form->field($model, 'cccd_ch2')->textInput(['maxlength' => true]) ?>
                                    </div>
                                    <div class="col-md-6">
                                        <?= $form->field($model, 'cccd_ngaycap_ch2')->widget(DatePicker::class, [
                                            'options' => [
                                                'placeholder' => 'Chọn ngày...',
                                                'value' => $model::formatDateDisplay($model->cccd_ngaycap_ch2)
                                            ],
                                            'pluginOptions' => ['autoclose' => true, 'format' => 'dd/mm/yyyy']
                                        ]); ?>
                                    </div>
                                    <div class="col-md-6">
                                        <?= $form->field($model, 'cccd_noicap_ch2')->textInput(['maxlength' => true]) ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row border-top pt-3 mt-3">
                            <div class="col-md-12">
                                <h6 class="fw-bold text-success mb-3"><i class="fa fa-user-shield me-1"></i> Người được Ủy quyền</h6>
                            </div>
                            <div class="col-md-6">
                                <?= $form->field($model, 'nguoi_uyquyen')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-6">
                                <?= $form->field($model, 'sdt_uyquyen')->textInput(['maxlength' => true]) ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 5: Hồ sơ & Thụ lý -->
                <div class="card mb-4 border">
                    <div class="card-header bg-light py-2">
                        <h6 class="mb-0 fw-bold text-primary"><i class="fa fa-folder-open me-1"></i> 5. Hồ sơ & Thụ lý</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <?= $form->field($model, 'cv_thuly')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-4">
                                <?= $form->field($model, 'cv_giu_hs')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-4">
                                <?= $form->field($model, 'tinhtrang_hs')->textInput(['maxlength' => true]) ?>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if (!Yii::$app->request->isAjax){ ?>
                    <div class="form-group mb-3">
                        <?= Html::submitButton('<i class="fa fa-save me-1"></i> Lưu thông tin', ['class' => 'btn btn-primary']) ?>
                        <?= Html::a('<i class="fa fa-arrow-left me-1"></i> Quay lại danh sách', Url::to(['index']), ['class' => 'btn btn-outline-secondary ms-2']) ?>
                    </div>
                <?php } ?>

            </div>
        </div>
        <?php ActiveForm::end(); ?>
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
