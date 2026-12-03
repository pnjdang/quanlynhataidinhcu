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
use app\modules\quanly\models\KhuTdc;
use app\modules\quanly\models\NenDat;
use kartik\switchinput\SwitchInput;
use app\modules\services\AuthService;

LeafletAsset::register($this);

$canEditCore = isset($canEditCore) ? (bool) $canEditCore : AuthService::canEditNenDatCore($model);
$canEditQd = isset($canEditQd) ? (bool) $canEditQd : AuthService::canEditNenDatQdBotri($model);
$requestedAction = Yii::$app->requestedAction;
$controller = $requestedAction->controller;
$label = $controller->label;

$this->title = $label[$requestedAction->id] . ' ' . $controller->title;
$this->params['breadcrumbs'][] = ['label' => $label['index'] . ' ' . $controller->title, 'url' => Url::to(['index'])];
$this->params['breadcrumbs'][] = $this->title;

$isDacBiet = ($model->trangthai_dacbiet === true || $model->trangthai_dacbiet === 't' || $model->trangthai_dacbiet == 1 || $model->trangthai_dacbiet === '1');

$tiendoData = ArrayHelper::map(app\modules\danhmuc\models\DmTiendobotri::find()->where(['status' => 1])->orderBy(['id' => SORT_ASC])->all(), 'id', 'ten');
if (!$model->tiendo_id && !empty($tiendoData)) {
    $model->tiendo_id = key($tiendoData);
}
?>

<div class="row">
    <div class="col-lg-12">
        <?php $form = ActiveForm::begin(['id' => 'dynamic-form','options' => ['enctype' => 'multipart/form-data']]); ?>

        <div class="block block-themed <?= $isDacBiet ? 'border border-warning' : '' ?>">
            <div class="block-header <?= $isDacBiet ? 'bg-warning bg-opacity-25 text-dark' : '' ?>">
                <h5 class="mb-0 <?= $isDacBiet ? 'text-dark fw-bold' : '' ?>">
                    <?= $label[$requestedAction->id] ?> <?= $controller->title ?>
                    <?php if ($isDacBiet): ?>
                        <span class="badge bg-warning text-dark border ms-2 fs-6"><i class="fa fa-star me-1 text-danger"></i>Trường hợp đặc biệt</span>
                    <?php endif; ?>
                </h5>
            </div>
            <div class="block-content">

                <?php if (!$canEditCore || !$canEditQd): ?>
                    <div class="alert alert-info border-start border-info border-4 shadow-sm mb-3">
                        <i class="fa fa-user-lock me-2"></i>
                        <?php if (!$canEditCore && $canEditQd): ?>
                            <strong>Phạm vi cập nhật của UBND Phường/Xã (Nền đất ngoài địa bàn):</strong> Tài khoản của bạn chỉ được phép cập nhật thông tin tại mục <strong>2. Quyết định bố trí</strong> (bao gồm Quyết định bố trí điều chỉnh). Thông tin cơ bản, hiện trạng tiếp nhận và hợp đồng do UBND Phường/Xã nơi có nền đất cập nhật.
                        <?php elseif ($canEditCore && !$canEditQd): ?>
                            <strong>Phạm vi cập nhật:</strong> Tài khoản của bạn cập nhật thông tin cơ bản, tiếp nhận, tiến độ và hợp đồng nền đất. Mục <strong>2. Quyết định bố trí</strong> do UBND Phường/Xã quản lý.
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if ($isDacBiet): ?>
                    <div class="alert alert-warning border-start border-warning border-4 shadow-sm mb-3 d-flex align-items-center">
                        <div class="me-3 fs-3 text-warning">
                            <i class="fa fa-star"></i>
                        </div>
                        <div>
                            <h6 class="alert-heading mb-1 fw-bold text-dark"><i class="fa fa-exclamation-triangle text-warning me-1"></i> Nền đất thuộc trường hợp ĐẶC BIỆT</h6>
                            <p class="mb-0 text-muted small">Nền đất này đã được chọn phục vụ cho dự án tái định cư đặc biệt. Trạng thái đặc biệt được quản lý tự động theo quy trình đợt đăng ký.</p>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Card 1: Thông tin cơ bản & Vị trí -->
                <?php if (!$canEditCore): ?><fieldset disabled><?php endif; ?>
                <div class="card mb-4 border">
                    <div class="card-header bg-light py-2">
                        <h6 class="mb-0 fw-bold text-primary"><i class="fa fa-info-circle me-1"></i> 1. Thông tin cơ bản & Vị trí</h6>
                    </div>
                    <div class="card-body">
                        <!-- Bản đồ Leaflet -->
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
                                <?php
                                    $ownPxId = AuthService::getPhuongxaId();
                                    $isWardScopedCreate = $model->isNewRecord
                                        && (AuthService::isPhuongxa() || AuthService::isPhuongxaNendat())
                                        && !AuthService::isAdmin()
                                        && !empty($ownPxId);
                                    if ($isWardScopedCreate):
                                        $wardKhus = ArrayHelper::map(
                                            KhuTdc::find()->where(['status' => 1, 'phuongxa_id' => $ownPxId])->orderBy(['ten_khu' => SORT_ASC])->all(),
                                            'id',
                                            'ten_khu'
                                        );
                                        if (count($wardKhus) === 1 && empty($model->khu_tdc_id)) {
                                            $model->khu_tdc_id = array_key_first($wardKhus);
                                        }
                                        $khuField = $form->field($model, 'khu_tdc_id')->widget(Select2::class, [
                                            'data' => $wardKhus,
                                            'options' => ['placeholder' => 'Chọn khu hạ tầng kỹ thuật thuộc địa bàn...'],
                                            'pluginOptions' => ['allowClear' => true],
                                        ]);
                                        if (empty($wardKhus)) {
                                            $khuField->hint('<span class="text-warning"><i class="fa fa-exclamation-triangle me-1"></i>Địa bàn Phường/Xã của bạn hiện chưa có Khu hạ tầng kỹ thuật nào. Vui lòng tạo Khu HTKT trước hoặc liên hệ Sở Xây dựng.</span>');
                                        }
                                        echo $khuField;
                                    else:
                                ?>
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
                                <?php endif; ?>
                            </div>
                            <div class="col-lg-3">
                                <?= $form->field($model, 'nd_madinhdanh')->textInput(['maxlength' => true, 'placeholder' => 'Nhập mã định danh...'])->label('Mã định danh nền đất') ?>
                            </div>
                            <div class="col-lg-3">
                                <?= $form->field($model, 'sohieu_can')->textInput(['maxlength' => true]) ?>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-3">
                                <?= $form->field($model, 'trangthaiphaply_id')->widget(Select2::class, [
                                    'data' => ArrayHelper::map(DmPhaply::find()->where(['status' => 1])->all(), 'id', 'ten'),
                                    'options' => ['placeholder' => 'Chọn pháp lý...'],
                                    'pluginOptions' => [
                                        'allowClear' => true
                                    ],
                                ]) ?>
                            </div>
                            <div class="col-md-5">
                                <div class="mb-3">
                                    <label class="form-label">Tiến độ bố trí</label>
                                    <?php
                                        $tdId = (int) ($model->tiendo_id ?: 1);
                                        $tdName = $tiendoData[$tdId] ?? 'Chưa bố trí';
                                        $tdClass = ($tdId === 2) ? 'bg-success text-white' : (($tdId === 3) ? 'bg-primary text-white' : 'bg-secondary text-white');
                                    ?>
                                    <div class="form-control bg-light d-flex align-items-center justify-content-between">
                                        <span class="badge <?= $tdClass ?> px-2 py-1"><?= Html::encode($tdName) ?></span>
                                        <small class="text-muted fst-italic">Tự động cập nhật theo quy trình</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-lg-12">
                                <?= $form->field($model, 'diachi')->input('text') ?>
                            </div>
                        </div>

                        <div class="row mb-3">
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
                            <div class="col-md-3">
                                <?= $form->field($model, 'quyetdinh')->textInput(['maxlength' => true]) ?>
                            </div>
                        </div>

                        <?php
                            $model->da_tiepnhan = (in_array($model->da_tiepnhan, [true, 't', 1, '1'], true) || !empty($model->ngay_tiepnhan)) ? 1 : 0;
                        ?>
                        <div class="row mb-3">
                            <div class="col-md-3">
                                <?= $form->field($model, 'da_tiepnhan')->widget(SwitchInput::class, [
                                    'disabled' => !$canEditCore,
                                    'options' => ['uncheck' => '0', 'disabled' => !$canEditCore],
                                    'pluginOptions' => ['onText' => 'Đã nhận', 'offText' => 'Chưa nhận', 'disabled' => !$canEditCore],
                                ]) ?>
                            </div>
                            <div class="col-md-3">
                                <?= $form->field($model, 'ngay_tiepnhan')->widget(DatePicker::class, [
                                    'options' => [
                                        'placeholder' => 'Chọn ngày...',
                                        'value' => $model::formatDateDisplay($model->ngay_tiepnhan)
                                    ],
                                    'pluginOptions' => ['autoclose' => true, 'format' => 'dd/mm/yyyy']
                                ]); ?>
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

                        <?= $form->field($model, 'ghichu')->textarea(['rows' => 3]) ?>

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
                                <?= Html::fileInput('file_attach[]', null, ['multiple' => true, 'accept' => 'image/png, image/jpeg, image/jpg, image/gif, image/webp', 'class' => 'form-control']) ?>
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
                <?php if (!$canEditCore): ?></fieldset><?php endif; ?>

                <!-- Card 2: Quyết định bố trí -->
                <?php if (!$canEditQd): ?><fieldset disabled><?php endif; ?>
                <div class="card mb-4 border">
                    <div class="card-header bg-light py-2">
                        <h6 class="mb-0 fw-bold text-primary"><i class="fa fa-file-signature me-1"></i> 2. Quyết định bố trí</h6>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-4 col-lg-3">
                                <?= $form->field($model, 'ma_qd_botri')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-8 col-lg-9">
                                <?php
                                    $cleanDaText = function ($text) {
                                        return str_replace(["\r", "\n", "'", '"'], [' ', ' ', '’', '”'], (string) $text);
                                    };
                                    $initDaText = $model->duanBoithuong
                                        ? $cleanDaText($model->duanBoithuong->ten . ($model->duanBoithuong->ma ? ' (' . $model->duanBoithuong->ma . ')' : ''))
                                        : $cleanDaText($model->da_boithuong);
                                ?>
                                <?= $form->field($model, 'da_boithuong_id')->widget(Select2::class, [
                                    'options' => ['placeholder' => 'Chọn dự án bồi thường...'],
                                    'pluginOptions' => [
                                        'allowClear' => true,
                                        'minimumInputLength' => 2,
                                        'ajax' => [
                                            'url' => Url::to(['duan-dtc/list']),
                                            'dataType' => 'json',
                                            'delay' => 250,
                                            'data' => new \yii\web\JsExpression('function(params){return {q:params.term};}')
                                        ],
                                        'escapeMarkup' => new \yii\web\JsExpression('function(markup){return markup;}'),
                                        'templateResult' => new \yii\web\JsExpression('function(data){return data.text;}'),
                                        'templateSelection' => new \yii\web\JsExpression('function(data){return data.text;}'),
                                    ],
                                    'initValueText' => $initDaText,
                                ]) ?>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-12">
                                <label class="form-label fw-bold text-dark">Quyết định bố trí tái định cư (ban đầu và điều chỉnh/bổ sung)</label>
                                <?= $this->render('/common/_qd_dieuchinh_table', [
                                    'models' => $model->qdDieuChinhs,
                                    'canEdit' => $canEditQd,
                                ]) ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php if (!$canEditQd): ?></fieldset><?php endif; ?>

                <!-- Card 3: Hợp đồng & Bàn giao -->
                <?php if (!$canEditCore): ?><fieldset disabled><?php endif; ?>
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
                            <div class="col-md-4">
                                <?= $form->field($model, 'hinhthuc_botri')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-4">
                                <?= $form->field($model, 'thoihan_sudung')->textInput(['maxlength' => true]) ?>
                            </div>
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
                        <div class="row mb-3">
                            <div class="col-md-2">
                                <?= $form->field($model, 'so_hd')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-2">
                                <?= $form->field($model, 'ngay_hd')->widget(DatePicker::class, [
                                    'options' => [
                                        'placeholder' => 'Chọn ngày...',
                                        'value' => $model::formatDateDisplay($model->ngay_hd)
                                    ],
                                    'pluginOptions' => ['autoclose' => true, 'format' => 'dd/mm/yyyy']
                                ]); ?>
                            </div>
                             <div class="col-md-2">
                                <?= $form->field($model, 'ngay_bangiao')->widget(DatePicker::class, [
                                    'options' => [
                                        'placeholder' => 'Chọn ngày...',
                                        'value' => $model::formatDateDisplay($model->ngay_bangiao)
                                    ],
                                    'pluginOptions' => ['autoclose' => true, 'format' => 'dd/mm/yyyy']
                                ]); ?>
                            </div>
                            <div class="col-md-3">
                                <?= $form->field($model, 'banve_raso')->widget(SwitchInput::class, [
                                    'disabled' => !$canEditCore,
                                    'options' => ['uncheck' => '0', 'disabled' => !$canEditCore],
                                    'pluginOptions' => [
                                        'onText' => 'Đã nộp',
                                        'offText' => 'Chưa nộp',
                                        'disabled' => !$canEditCore,
                                    ],
                                ]) ?>
                            </div>
                            <div class="col-md-3">
                                <?= $form->field($model, 'hd_tragop')->widget(SwitchInput::class, [
                                    'disabled' => !$canEditCore,
                                    'options' => ['uncheck' => '0', 'disabled' => !$canEditCore],
                                    'pluginOptions' => [
                                        'onText' => 'Có',
                                        'offText' => 'Không',
                                        'disabled' => !$canEditCore,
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

                        <!-- Danh sách chủ hộ / thành viên trong hộ -->
                        <div class="mt-4 pt-3 border-top">
                            <?= $this->render('../common/_chuho_table', ['model' => $model]) ?>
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

                <!-- ============ Bảng dự án chọn & bốc thăm / bố trí ============ -->
                <?= $this->render('@app/modules/quanly/views/common/_duan_selection_table', [
                    'model' => $model,
                    'type' => 'nendat',
                    'isView' => false,
                ]) ?>
                <?php if (!$canEditCore): ?></fieldset><?php endif; ?>

                <div class="row mb-3">
                    <div class="col-lg-12">
                        <?= Html::submitButton(
                            "<i class='fa fa-save me-1'></i> Lưu thông tin",
                            ['class' => 'btn btn-primary float-start']
                        ) ?>
                        <?= Html::a(
                            "<i class='fa fa-arrow-left me-1'></i> Quay lại danh sách " . $controller->title,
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
        var marker = L.marker(defaultPos, {draggable: <?= $canEditCore ? 'true' : 'false' ?>}).addTo(map);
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
$this->registerCss(<<<CSS
fieldset[disabled] .bootstrap-switch,
fieldset[disabled] .select2-container,
fieldset[disabled] .kv-date-calendar,
fieldset[disabled] .kv-date-remove,
fieldset[disabled] .form-check { pointer-events: none; opacity: .65; cursor: not-allowed; }
CSS);

$deleteFileUrl = Url::to(['delete-file']);
$js = <<<JS
    $('fieldset[disabled] input').each(function() {
        var \$el = $(this);
        if (typeof \$el.bootstrapSwitch === 'function' && \$el.data('bootstrap-switch')) {
            \$el.bootstrapSwitch('disabled', true);
        }
    });

    function calculateSoTienConLai() {
        var giatri = parseFloat($('#nendat-giatri_hd').val()) || 0;
        var thu = parseFloat($('#nendat-d_sotien_thu').val()) || 0;
        var conlai = giatri - thu;
        if (conlai < 0) conlai = 0; // Tránh hiển thị số âm nếu tiền thu > tổng
        
        $('#nendat-d_sotien_conlai-disp').val(conlai).trigger('change');
    }

    function calculateTienHdConLai() {
        var total = parseFloat($('#nendat-tong_hd_bandau').val()) || 0;
        var landau = parseFloat($('#nendat-tien_hd_landau').val()) || 0;
        var conlai = total - landau;
        if (conlai < 0) conlai = 0;
        
        $('#nendat-tien_hd_conlai-disp').val(conlai).trigger('change');
    }

    $('#nendat-giatri_hd-disp, #nendat-d_sotien_thu-disp').on('change keyup input', function() {
        calculateSoTienConLai();
    });

    $('#nendat-tong_hd_bandau-disp, #nendat-tien_hd_landau-disp').on('change keyup input', function() {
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

    $('#nendat-ngay_tiepnhan').on('change', function() {
        if ($(this).val() && $(this).val().trim() !== '') {
            var sw = $('#nendat-da_tiepnhan');
            if (sw.length && !sw.prop('checked')) {
                if (typeof sw.bootstrapSwitch === 'function') {
                    sw.bootstrapSwitch('state', true);
                } else {
                    sw.prop('checked', true).trigger('change');
                }
            }
        }
    });
JS;
$this->registerJs($js);
?>
