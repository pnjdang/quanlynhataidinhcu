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
if ($model->trangthai_loai === null || $model->trangthai_loai === '') {
    $model->trangthai_loai = 0;
}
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
        <?php $form = ActiveForm::begin(['id' => 'dynamic-form', 'options' => ['enctype' => 'multipart/form-data']]); ?>

        <div class="block block-themed">
            <div class="block-header">
                <h5 class="mb-0"><?= $this->title ?></h5>
            </div>
            <div class="block-content pb-0">

                <!-- ============ 1. Thông tin căn hộ ============ -->
                <div class="card form-card">
                    <div class="card-header">
                        <h6><span class="step">1</span> Thông tin căn hộ</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-6">
                                <?= $form->field($model, 'chungcu_id')->widget(Select2::class, [
                                    'options' => array_merge(
                                        ['placeholder' => 'Chọn chung cư...'],
                                        $model->chungcu_id ? ['disabled' => true] : []
                                    ),
                                    'pluginOptions' => array_merge($select2Ajax('chung-cu/list'), [
                                        'allowClear' => !$model->chungcu_id,
                                    ]),
                                    'initValueText' => $model->chungcu ? $cleanText($model->chungcu->ten_chungcu . ($model->chungcu->phuongxa ? ' (' . $model->chungcu->phuongxa->ten . ')' : '')) : ''
                                ]) ?>
                            </div>
                            <div class="col-lg-6">
                                <?= $form->field($model, 'trangthai_loai')->radioList([0 => 'Nhà ở Tái định cư', 1 => 'Đấu giá', 2 => 'Nhà ở xã hội'], ['inline' => true]) ?>
                            </div>
                        </div>

                        <div class="form-subtitle">Vị trí &amp; thông số</div>
                        <div class="row">
                            <div class="col-md-4 col-lg-2">
                                <?= $form->field($model, 'ch_madinhdanh')->textInput(['maxlength' => true, 'placeholder' => 'Nhập mã định danh...'])->label('Mã định danh căn hộ') ?>
                            </div>
                            <div class="col-md-4 col-lg-2">
                                <?= $form->field($model, 'khoi')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-4 col-lg-2">
                                <?= $form->field($model, 'tang')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-4 col-lg-2">
                                <?= $form->field($model, 'sohieu_can')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-4 col-lg-2">
                                <?= $form->field($model, 'sophong_ngu')->textInput(['type' => 'number', 'min' => 0]) ?>
                            </div>
                            <div class="col-md-4 col-lg-2">
                                <?= $form->field($model, 'dientich')->widget(NumberControl::class, [
                                    'maskedInputOptions' => [
                                        'suffix' => ' m²',
                                        'allowMinus' => false,
                                        'rightAlign' => false,
                                    ],
                                ]) ?>
                            </div>
                        </div>

                        <div class="form-subtitle">Tình trạng</div>
                        <div class="row">
                            <div class="col-md-4 col-lg-3">
                                <?= $form->field($model, 'tinhtrangvatly_id')->widget(Select2::class, [
                                    'data' => ArrayHelper::map(DmTinhtrangVatly::find()->where(['status' => 1])->all(), 'id', 'ten'),
                                    'options' => ['placeholder' => 'Chọn tình trạng...'],
                                    'pluginOptions' => ['allowClear' => true],
                                ]) ?>
                            </div>
                            <div class="col-md-4 col-lg-3">
                                <?= $form->field($model, 'trangthaiphaply_id')->widget(Select2::class, [
                                    'data' => ArrayHelper::map(DmPhaply::find()->where(['status' => 1])->all(), 'id', 'ten'),
                                    'options' => ['placeholder' => 'Chọn pháp lý...'],
                                    'pluginOptions' => ['allowClear' => true],
                                ]) ?>
                            </div>
                            <div class="col-md-4 col-lg-2">
                                <?= $form->field($model, 'tiendo_id')->widget(Select2::class, [
                                    'data' => $tiendoData,
                                    'options' => ['placeholder' => 'Chọn tiến độ...'],
                                ]) ?>
                            </div>
                            <div class="col-md-6 col-lg-2">
                                <?= $form->field($model, 'trangthai_dacbiet')->widget(SwitchInput::class, $switchOptions('Có', 'Không')) ?>
                            </div>
                            <div class="col-md-6 col-lg-2">
                                <?= $form->field($model, 'trangthai_boctham')->widget(SwitchInput::class, $switchOptions('Đã bốc thăm', 'Chưa bốc thăm')) ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ============ 2. Quản lý & Tiếp nhận ============ -->
                <div class="card form-card">
                    <div class="card-header">
                        <h6><span class="step">2</span> Quản lý &amp; Tiếp nhận</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 col-lg-3">
                                <?= $form->field($model, 'dv_quanly')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-6 col-lg-3">
                                <?= $form->field($model, 'ngay_tiepnhan')->widget(DatePicker::class, $dateOptions('ngay_tiepnhan')) ?>
                            </div>
                            <div class="col-md-6 col-lg-3">
                                <?= $form->field($model, 'dv_bangiao')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-6 col-lg-3">
                                <?= $form->field($model, 'ngay_bangiao')->widget(DatePicker::class, $dateOptions('ngay_bangiao')) ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <?= $form->field($model, 'phap_ly_giao_quan_ly')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-6">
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
                    </div>
                </div>

                <!-- ============ 3. Quyết định bố trí ============ -->
                <div class="card form-card">
                    <div class="card-header">
                        <h6><span class="step">3</span> Quyết định bố trí</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 col-lg-3">
                                <?= $form->field($model, 'ma_qd_botri')->textInput(['maxlength' => true]) ?>
                            </div>
                            
                            <div class="col-lg-9">
                                <?= $form->field($model, 'da_boithuong_id')->widget(Select2::class, [
                                    'options' => ['placeholder' => 'Chọn dự án bồi thường...'],
                                    'pluginOptions' => $select2Ajax('duan-dtc/list'),
                                    'initValueText' => $model->duanBoithuong ? $cleanText($model->duanBoithuong->ten . ($model->duanBoithuong->ma ? ' (' . $model->duanBoithuong->ma . ')' : '')) : ''
                                ]) ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 col-lg-3">
                                <?= $form->field($model, 'hinhthucbotri_id')->widget(Select2::class, [
                                    'data' => ArrayHelper::map(DmHinhthucbotri::find()->where(['status' => 1])->all(), 'id', 'ten'),
                                    'options' => ['placeholder' => 'Chọn hình thức bố trí...'],
                                    'pluginOptions' => ['allowClear' => true],
                                ]) ?>
                            </div>
                            <div class="col-md-4 col-lg-3">
                                <?= $form->field($model, 'thoi_han_su_dung')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-4 col-lg-3">
                                <?= $form->field($model, 'ngay_hethan_botri')->widget(DatePicker::class, $dateOptions('ngay_hethan_botri')) ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-subtitle">Quyết định bố trí ban đầu</div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <?= $form->field($model, 'quyetdinh')->textInput(['maxlength' => true]) ?>
                                    </div>
                                    <div class="col-md-6">
                                        <?= $form->field($model, 'ngayqd_botri_bandau')->widget(DatePicker::class, $dateOptions('ngayqd_botri_bandau')) ?>
                                    </div>
                                    <div class="col-12">
                                        <?= $form->field($model, 'noiqd_botri_bandau')->textInput(['maxlength' => true]) ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-subtitle">Quyết định bố trí điều chỉnh</div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <?= $form->field($model, 'soqd_botri_dieuchinh')->textInput(['maxlength' => true]) ?>
                                    </div>
                                    <div class="col-md-6">
                                        <?= $form->field($model, 'ngayqd_botri_dieuchinh')->widget(DatePicker::class, $dateOptions('ngayqd_botri_dieuchinh')) ?>
                                    </div>
                                    <div class="col-12">
                                        <?= $form->field($model, 'noiqd_botri_dieuchinh')->textInput(['maxlength' => true]) ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ============ 4. Hợp đồng & Bàn giao ============ -->
                <div class="card form-card">
                    <div class="card-header">
                        <h6><span class="step">4</span> Hợp đồng &amp; Bàn giao</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 col-lg-3">
                                <?= $form->field($model, 'so_hd')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-6 col-lg-3">
                                <?= $form->field($model, 'ngay_hd')->widget(DatePicker::class, $dateOptions('ngay_hd')) ?>
                            </div>
                            <div class="col-md-6 col-lg-3">
                                <?= $form->field($model, 'banve_raso')->widget(SwitchInput::class, $switchOptions('Đã nộp', 'Chưa nộp')) ?>
                            </div>
                            <div class="col-md-6 col-lg-3">
                                <?= $form->field($model, 'hd_tragop')->widget(SwitchInput::class, $switchOptions('Có', 'Không')) ?>
                            </div>
                        </div>

                        <div class="form-subtitle">Giá trị &amp; thanh toán</div>
                        <div class="row">
                            <div class="col-md-4">
                                <?= $form->field($model, 'giatri_hd')->widget(NumberControl::class, ['maskedInputOptions' => $moneyMask]) ?>
                            </div>
                            <div class="col-md-4">
                                <?= $form->field($model, 'd_sotien_thu')->widget(NumberControl::class, ['maskedInputOptions' => $moneyMask]) ?>
                            </div>
                            <div class="col-md-4">
                                <?= $form->field($model, 'd_sotien_conlai')->widget(NumberControl::class, [
                                    'maskedInputOptions' => $moneyMask,
                                    'displayOptions' => ['readonly' => true, 'class' => 'form-control bg-light fw-semibold'],
                                ]) ?>
                            </div>
                            <div class="col-md-6">
                                <?= $form->field($model, 'tong_hd_dieuchinh_goc')->widget(NumberControl::class, ['maskedInputOptions' => $moneyMask]) ?>
                            </div>
                            <div class="col-md-6">
                                <?= $form->field($model, 'tong_hd_dieuchinh_lai')->widget(NumberControl::class, ['maskedInputOptions' => $moneyMask]) ?>
                            </div>
                        </div>

                        <div class="form-subtitle">Phụ lục, bàn giao &amp; thanh lý</div>
                        <div class="row">
                            <div class="col-md-6 col-lg-2">
                                <?= $form->field($model, 'so_plhd')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-6 col-lg-2">
                                <?= $form->field($model, 'ngay_plhd')->widget(DatePicker::class, $dateOptions('ngay_plhd')) ?>
                            </div>
                            <div class="col-md-6 col-lg-2">
                                <?= $form->field($model, 'so_bbbg')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-6 col-lg-2">
                                <?= $form->field($model, 'ngay_bbbg')->widget(DatePicker::class, $dateOptions('ngay_bbbg')) ?>
                            </div>
                            <div class="col-md-6 col-lg-2">
                                <?= $form->field($model, 'so_bbtl')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-6 col-lg-2">
                                <?= $form->field($model, 'ngay_bbtl')->widget(DatePicker::class, $dateOptions('ngay_bbtl')) ?>
                            </div>
                        </div>

                        <div class="form-subtitle text-danger"><i class="fa fa-exclamation-triangle me-1"></i> Hợp đồng đã hủy / Thay thế</div>
                        <div class="row">
                            <div class="col-md-6 col-lg-3">
                                <?= $form->field($model, 'so_hd_huy')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-6 col-lg-3">
                                <?= $form->field($model, 'ngay_hd_huy')->widget(DatePicker::class, $dateOptions('ngay_hd_huy')) ?>
                            </div>
                            <div class="col-md-6 col-lg-3">
                                <?= $form->field($model, 'so_bbtl_huy')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-6 col-lg-3">
                                <?= $form->field($model, 'ngay_bbtl_huy')->widget(DatePicker::class, $dateOptions('ngay_bbtl_huy')) ?>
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
                        <div class="row">
                            <!-- Chủ hộ 1 -->
                            <div class="col-lg-6 col-divider">
                                <div class="form-subtitle mt-0"><i class="fa fa-user me-1"></i> Chủ hộ 1</div>
                                <div class="row">
                                    <div class="col-md-7">
                                        <?= $form->field($model, 'chuho_1')->textInput(['maxlength' => true]) ?>
                                    </div>
                                    <div class="col-md-5">
                                        <?= $form->field($model, 'ngaysinh_ch1')->widget(DatePicker::class, $dateOptions('ngaysinh_ch1')) ?>
                                    </div>
                                    <div class="col-md-7">
                                        <?= $form->field($model, 'cccd_ch1')->textInput(['maxlength' => true]) ?>
                                    </div>
                                    <div class="col-md-5">
                                        <?= $form->field($model, 'cccd_ngaycap_ch1')->widget(DatePicker::class, $dateOptions('cccd_ngaycap_ch1')) ?>
                                    </div>
                                    <div class="col-md-7">
                                        <?= $form->field($model, 'cccd_noicap_ch1')->textInput(['maxlength' => true]) ?>
                                    </div>
                                    <div class="col-md-5">
                                        <?= $form->field($model, 'sdt_ch1')->textInput(['maxlength' => true]) ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Chủ hộ 2 -->
                            <div class="col-lg-6">
                                <div class="form-subtitle mt-0"><i class="fa fa-user me-1"></i> Chủ hộ 2</div>
                                <div class="row">
                                    <div class="col-md-7">
                                        <?= $form->field($model, 'chuho_2')->textInput(['maxlength' => true]) ?>
                                    </div>
                                    <div class="col-md-5">
                                        <?= $form->field($model, 'ngaysinh_ch2')->widget(DatePicker::class, $dateOptions('ngaysinh_ch2')) ?>
                                    </div>
                                    <div class="col-md-7">
                                        <?= $form->field($model, 'cccd_ch2')->textInput(['maxlength' => true]) ?>
                                    </div>
                                    <div class="col-md-5">
                                        <?= $form->field($model, 'cccd_ngaycap_ch2')->widget(DatePicker::class, $dateOptions('cccd_ngaycap_ch2')) ?>
                                    </div>
                                    <div class="col-md-7">
                                        <?= $form->field($model, 'cccd_noicap_ch2')->textInput(['maxlength' => true]) ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-subtitle text-success"><i class="fa fa-user-shield me-1"></i> Người được ủy quyền</div>
                        <div class="row">
                            <div class="col-md-6">
                                <?= $form->field($model, 'nguoi_uyquyen')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-6">
                                <?= $form->field($model, 'sdt_uyquyen')->textInput(['maxlength' => true]) ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ============ 6. Hồ sơ & Thụ lý ============ -->
                <div class="card form-card">
                    <div class="card-header">
                        <h6><span class="step">6</span> Hồ sơ &amp; Thụ lý</h6>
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
                            <div class="col-12">
                                <?= $form->field($model, 'ghichu')->textarea(['rows' => 3]) ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ============ 7. Hình ảnh & Tài liệu ============ -->
                <div class="card form-card">
                    <div class="card-header">
                        <h6><span class="step">7</span> Hình ảnh &amp; Tài liệu đính kèm</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Hình ảnh thực tế -->
                            <div class="col-lg-6 col-divider">
                                <div class="form-subtitle mt-0"><i class="fa fa-image me-1"></i> Hình ảnh thực tế</div>
                                <?= $form->field($model, 'file_attach[]')->fileInput([
                                    'multiple' => true,
                                    'class' => 'form-control',
                                    'accept' => 'image/png, image/jpeg, image/jpg, image/gif, image/webp',
                                    'id' => 'canho-file-attach-input'
                                ])->label(false)->hint('Chấp nhận: JPG, JPEG, PNG, GIF, WEBP') ?>

                                <?php if (isset($existingFiles) && !empty($existingFiles)): ?>
                                    <div class="d-flex flex-wrap gap-2 mb-3">
                                        <?php foreach ($existingFiles as $file): ?>
                                            <div class="position-relative thumb-item" id="file-<?= $file->id ?>">
                                                <?= Html::img(Url::to('@web/' . $file->file_path), ['class' => 'img-thumbnail w-100']) ?>
                                                <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1 delete-file-btn" data-id="<?= $file->id ?>" title="Xóa">
                                                    <i class="fa fa-times"></i>
                                                </button>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Tài liệu đính kèm -->
                            <div class="col-lg-6">
                                <div class="form-subtitle mt-0"><i class="fa fa-paperclip me-1"></i> Tài liệu đính kèm</div>
                                <?= Html::fileInput('doc_file_attach[]', null, [
                                    'multiple' => true,
                                    'class' => 'form-control',
                                    'accept' => '.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.zip,.rar,.7z,image/*'
                                ]) ?>
                                <div class="form-text text-muted mb-3">Hỗ trợ: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, TXT, ZIP, RAR, 7Z...</div>

                                <?php if (isset($existingDocFiles) && !empty($existingDocFiles)): ?>
                                    <label class="form-label small text-muted fw-bold">Danh sách tài liệu đã tải lên:</label>
                                    <ul class="list-group mb-3">
                                        <?php foreach ($existingDocFiles as $docFile): ?>
                                            <li class="list-group-item d-flex justify-content-between align-items-center py-2" id="file-<?= $docFile->id ?>">
                                                <div class="text-truncate">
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
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if (!Yii::$app->request->isAjax){ ?>
                    <div class="form-actions">
                        <?= Html::a('<i class="fa fa-arrow-left me-1"></i> Quay lại danh sách', Url::to(['index']), ['class' => 'btn btn-outline-secondary']) ?>
                        <?= Html::submitButton('<i class="fa fa-save me-1"></i> Lưu thông tin', ['class' => 'btn btn-primary px-4']) ?>
                    </div>
                <?php } ?>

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
