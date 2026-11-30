<?php

use app\modules\services\AuthService;
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap5\Modal;
use app\widgets\crud\CrudAsset;
use app\widgets\export\ExportMenu;
use app\widgets\gridview\GridView;
use kartik\select2\Select2;
use kartik\date\DatePicker;
use yii\widgets\ActiveForm;
use app\modules\danhmuc\models\DmTiendobotri;
use yii\helpers\ArrayHelper;
use app\modules\services\DanhmucServices;
use yii\web\View;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\quanly\models\NenDatSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = (isset($const['title'])) ? $const['title'] : 'Nền đất';
$this->params['breadcrumbs'][] = $this->title;

CrudAsset::register($this);

// Get options from DanhmucServices
$danhmuc = DanhmucServices::getDanhmuc();
$tiendoList = ArrayHelper::map($danhmuc['tiendo_botri'], 'id', 'ten');
$tiendoList['__NULL__'] = 'Chưa cập nhật tiến độ (cần bổ sung)';
$phuongxaList = ArrayHelper::map($danhmuc['phuongxa'], 'id', 'ten');
$phaplyList = ArrayHelper::map($danhmuc['phaply'], 'id', 'ten');
$trangthaisudungList = ArrayHelper::map($danhmuc['trangthaisudung'], 'id', 'ten');
$duanDtcList = ArrayHelper::map(app\modules\quanly\models\DuanDtc::find()->where(['status' => 1])->orderBy(['ten' => SORT_ASC])->all(), 'id', 'ten');
$dmHinhThuc = ArrayHelper::map(app\modules\danhmuc\models\DmHinhthucbotri::find()->where(['status' => 1])->orderBy('id')->all(), 'ten', 'ten');
$existingHinhThuc = (new \yii\db\Query())->select('hinhthuc_botri')->from('nen_dat')->where(['and', ['not', ['hinhthuc_botri' => null]], ['!=', 'hinhthuc_botri', '']])->distinct()->column();
foreach ($existingHinhThuc as $val) {
    $val = trim($val);
    if (!empty($val) && !isset($dmHinhThuc[$val])) {
        $dmHinhThuc[$val] = $val;
    }
}

?>
<div class="nen-dat-index block">
    <?php if (!empty($countNullTiendo) && $searchModel->tiendo_id !== '__NULL__'): ?>
        <div class="alert alert-warning d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 shadow-sm">
            <div class="small">
                <i class="fa fa-info-circle me-1"></i>
                Hiện có <strong><?= number_format($countNullTiendo) ?></strong> nền đất chưa cập nhật Tiến độ bố trí (đang được tạm loại trừ khỏi số liệu thống kê &amp; danh sách đợt đăng ký theo Mục 2.3).
            </div>
            <?= Html::a('<i class="fa fa-filter me-1"></i> Xem để bổ sung tiến độ', ['index', 'NenDatSearch[tiendo_id]' => '__NULL__'], ['class' => 'btn btn-sm btn-warning fw-bold']) ?>
        </div>
    <?php endif; ?>
    <div class="block block-themed mb-4">
        <div class="block-header bg-primary-dark d-flex align-items-center justify-content-between">
            <h3 class="block-title m-0">
                <i class="fa fa-search me-2"></i> Tìm kiếm
            </h3>
            <div>
                <button type="button" class="btn btn-sm btn-light text-dark" data-bs-toggle="modal" data-bs-target="#searchFieldsModal">
                    <i class="fa fa-sliders-h me-1 text-primary"></i> Tùy chọn trường tìm kiếm (Nâng cao)
                </button>
            </div>
        </div>
        <div class="block-content py-3">
            <?php $form = ActiveForm::begin([
                'action' => ['index'],
                'method' => 'get',
                'options' => [
                    'data-pjax' => 1,
                    'id' => 'nen-dat-search-form'
                ],
            ]); ?>

            <!-- CARD 1: TÌM KIẾM CƠ BẢN -->
            <div class="card mb-3 search-card-block border-top border-3 border-primary shadow-sm">
                <div class="card-header bg-light py-2">
                    <h6 class="card-title m-0 fw-bold text-primary">
                        <i class="fa fa-map-marker-alt me-1"></i> Tìm kiếm cơ bản
                    </h6>
                </div>
                <div class="card-body pb-0 pt-3">
                    <div class="row">
                        <!-- Khu hạ tầng kỹ thuật (Default) -->
                        <div class="col-md-6 mb-3 search-field-col" data-field-key="khu_tdc_name">
                            <?= $form->field($searchModel, 'khu_tdc_name')->textInput(['placeholder' => 'Tên khu hạ tầng kỹ thuật...']) ?>
                        </div>

                        <!-- Dự án có nhu cầu tái định cư (Multi-Select) (Default) -->
                        <div class="col-md-6 mb-3 search-field-col" data-field-key="duan_dtc_ids">
                            <?= $form->field($searchModel, 'duan_dtc_ids')->widget(Select2::class, [
                                'data' => $duanDtcList,
                                'options' => [
                                    'placeholder' => '-- Chọn dự án có nhu cầu tái định cư --',
                                    'multiple' => true,
                                ],
                                'pluginOptions' => [
                                    'allowClear' => true,
                                ],
                            ]) ?>
                        </div>

                        <!-- Mã định danh nền đất (Default) -->
                        <div class="col-md-3 mb-3 search-field-col" data-field-key="nd_madinhdanh">
                            <?= $form->field($searchModel, 'nd_madinhdanh')->textInput(['placeholder' => 'Mã định danh nền đất...']) ?>
                        </div>

                        <!-- Mã định danh khu TĐC (Default) -->
                        <div class="col-md-3 mb-3 search-field-col" data-field-key="nendat_ma_dinhdanh">
                            <?= $form->field($searchModel, 'nendat_ma_dinhdanh')->textInput(['placeholder' => 'Mã định danh...']) ?>
                        </div>

                        <!-- Mã nền đất (Default) -->
                        <div class="col-md-3 mb-3 search-field-col" data-field-key="sohieu_can">
                            <?= $form->field($searchModel, 'sohieu_can')->textInput(['placeholder' => 'Mã nền đất...']) ?>
                        </div>

                        <!-- Phường/Xã (Default) -->
                        <div class="col-md-3 mb-3 search-field-col" data-field-key="phuongxa_id">
                            <?= $form->field($searchModel, 'phuongxa_id')->widget(Select2::class, [
                                'data' => $phuongxaList,
                                'options' => ['placeholder' => '-- Chọn phường/xã --'],
                                'pluginOptions' => ['allowClear' => true],
                            ]) ?>
                        </div>

                        <!-- Tiến độ bố trí (Default) -->
                        <div class="col-md-3 mb-3 search-field-col" data-field-key="tiendo_id">
                            <?= $form->field($searchModel, 'tiendo_id')->widget(Select2::class, [
                                'data' => $tiendoList,
                                'options' => ['placeholder' => '-- Chọn tiến độ --'],
                                'pluginOptions' => ['allowClear' => true],
                            ]) ?>
                        </div>

                        <!-- Diện tích (Default) -->
                        <div class="col-md-3 mb-3 search-field-col" data-field-key="dientich">
                            <label class="control-label fw-bold small mb-2"><?= $searchModel->getAttributeLabel('dientich') ?></label>
                            <div class="input-group">
                                <?= Html::activeTextInput($searchModel, 'dientich_from', ['class' => 'form-control', 'type' => 'number', 'placeholder' => 'Từ']) ?>
                                <span class="input-group-text">-</span>
                                <?= Html::activeTextInput($searchModel, 'dientich_to', ['class' => 'form-control', 'type' => 'number', 'placeholder' => 'Đến']) ?>
                            </div>
                        </div>

                        <!-- Trường hợp đặc biệt (Default) -->
                        <div class="col-md-3 mb-3 search-field-col" data-field-key="trangthai_dacbiet">
                            <?= $form->field($searchModel, 'trangthai_dacbiet')->widget(Select2::class, [
                                'data' => [1 => 'Có', 0 => 'Không'],
                                'options' => ['placeholder' => '-- Chọn trường hợp --'],
                                'pluginOptions' => ['allowClear' => true],
                            ]) ?>
                        </div>

                        <?= Html::activeHiddenInput($searchModel, 'trong_only') ?>
                    </div>
                </div>
            </div>

            <!-- CARD 2: TÌM KIẾM NÂNG CAO (Gom toàn bộ các trường người dùng chọn) -->
            <div class="card mb-3 search-card-block border-top border-3 border-info shadow-sm d-none" id="advanced-search-card">
                <div class="card-header bg-light py-2">
                    <h6 class="card-title m-0 fw-bold text-info">
                        <i class="fa fa-sliders-h me-1"></i> Tìm kiếm nâng cao
                    </h6>
                </div>
                <div class="card-body pb-0 pt-3">
                    <div class="row">
                        <!-- Trạng thái pháp lý -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="trangthaiphaply_id">
                            <?= $form->field($searchModel, 'trangthaiphaply_id')->widget(Select2::class, [
                                'data' => $phaplyList,
                                'options' => ['placeholder' => '-- Chọn pháp lý --'],
                                'pluginOptions' => ['allowClear' => true],
                            ]) ?>
                        </div>

                        <!-- Trạng thái sử dụng -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="trangthaisudung_id">
                            <?= $form->field($searchModel, 'trangthaisudung_id')->widget(Select2::class, [
                                'data' => $trangthaisudungList,
                                'options' => ['placeholder' => '-- Chọn hình thức --'],
                                'pluginOptions' => ['allowClear' => true],
                            ]) ?>
                        </div>

                        <!-- Tình trạng nộp tiền -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="trangthai_noptien">
                            <?= $form->field($searchModel, 'trangthai_noptien')->widget(Select2::class, [
                                'data' => [1 => 'Đã nộp', 0 => 'Chưa nộp'],
                                'options' => ['placeholder' => '-- Chọn trạng thái --'],
                                'pluginOptions' => ['allowClear' => true],
                            ]) ?>
                        </div>

                        <!-- Tình trạng bốc thăm -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="trangthai_boctham">
                            <?= $form->field($searchModel, 'trangthai_boctham')->widget(Select2::class, [
                                'data' => [1 => 'Đã bốc thăm', 0 => 'Chưa bốc thăm'],
                                'options' => ['placeholder' => '-- Chọn trạng thái --'],
                                'pluginOptions' => ['allowClear' => true],
                            ]) ?>
                        </div>

                        <!-- UBND P-X tiếp nhận -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="da_tiepnhan">
                            <?= $form->field($searchModel, 'da_tiepnhan')->widget(Select2::class, [
                                'data' => ['1' => 'Đã nhận', '0' => 'Chưa nhận'],
                                'options' => ['placeholder' => '-- Tiếp nhận --'],
                                'pluginOptions' => ['allowClear' => true],
                            ]) ?>
                        </div>

                        <!-- UBND P-X chọn vào Đợt đăng ký -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="da_chon">
                            <?= $form->field($searchModel, 'da_chon')->widget(Select2::class, [
                                'data' => ['1' => 'UBND P-X đã chọn', '0' => 'UBND P-X chưa chọn'],
                                'options' => ['placeholder' => '-- Chọn vào đợt --'],
                                'pluginOptions' => ['allowClear' => true],
                            ]) ?>
                        </div>

                        <!-- QĐ bố trí không sử dụng nữa -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="qd_khong_sudung">
                            <?= $form->field($searchModel, 'qd_khong_sudung')->widget(Select2::class, [
                                'data' => ['1' => 'Có QĐ không sử dụng nữa', '0' => 'Bình thường'],
                                'options' => ['placeholder' => '-- QĐ không sử dụng --'],
                                'pluginOptions' => ['allowClear' => true],
                            ]) ?>
                        </div>

                        <!-- Đơn vị quản lý -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="dv_quanly">
                            <?= $form->field($searchModel, 'dv_quanly')->textInput(['placeholder' => 'Đơn vị hiện quản lý...']) ?>
                        </div>

                        <!-- Đơn vị bàn giao -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="dv_bangiao">
                            <?= $form->field($searchModel, 'dv_bangiao')->textInput(['placeholder' => 'Đơn vị bàn giao...']) ?>
                        </div>

                        <!-- Pháp lý giao quản lý -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="phap_ly_giao_quan_ly">
                            <?= $form->field($searchModel, 'phap_ly_giao_quan_ly')->textInput(['placeholder' => 'Pháp lý giao quản lý...']) ?>
                        </div>

                        <!-- Đơn vị được giao quản lý -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="don_vi_duoc_giao_quan_ly">
                            <?= $form->field($searchModel, 'don_vi_duoc_giao_quan_ly')->textInput(['placeholder' => 'Đơn vị được giao...']) ?>
                        </div>

                        <!-- Mã nền đất theo QĐ bố trí -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="ma_qd_botri">
                            <?= $form->field($searchModel, 'ma_qd_botri')->textInput(['placeholder' => 'Mã nền theo QĐ...']) ?>
                        </div>

                        <!-- Dự án bồi thường -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="da_boithuong">
                            <?= $form->field($searchModel, 'da_boithuong')->textInput(['placeholder' => 'Dự án bồi thường...']) ?>
                        </div>

                        <!-- Quyết định bố trí TĐC -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="quyetdinh">
                            <?= $form->field($searchModel, 'quyetdinh')->textInput(['placeholder' => 'Quyết định bố trí...']) ?>
                        </div>

                        <!-- Hình thức bố trí -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="hinhthuc_botri">
                            <?= $form->field($searchModel, 'hinhthuc_botri')->widget(Select2::class, [
                                'data' => $dmHinhThuc,
                                'options' => ['placeholder' => '-- Chọn hình thức bố trí --'],
                                'pluginOptions' => ['allowClear' => true],
                            ]) ?>
                        </div>

                        <!-- Thời hạn sử dụng -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="thoihan_sudung">
                            <?= $form->field($searchModel, 'thoihan_sudung')->textInput(['placeholder' => 'Thời hạn sử dụng...']) ?>
                        </div>

                        <!-- Số QĐ bố trí ban đầu -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="soqd_botri_bandau">
                            <?= $form->field($searchModel, 'soqd_botri_bandau')->textInput(['placeholder' => 'Số QĐ ban đầu...']) ?>
                        </div>

                        <!-- Ngày QĐ ban đầu -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="ngayqd_botri_bandau">
                            <?= $form->field($searchModel, 'ngayqd_botri_bandau')->widget(DatePicker::class, [
                                'options' => ['placeholder' => 'dd/mm/yyyy...'],
                                'pluginOptions' => ['autoclose' => true, 'format' => 'dd/mm/yyyy', 'todayHighlight' => true]
                            ]) ?>
                        </div>

                        <!-- Nơi QĐ ban đầu -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="noiqd_botri_bandau">
                            <?= $form->field($searchModel, 'noiqd_botri_bandau')->textInput(['placeholder' => 'Ủy ban/Nơi cấp...']) ?>
                        </div>

                        <!-- Số QĐ điều chỉnh -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="soqd_botri_dieuchinh">
                            <?= $form->field($searchModel, 'soqd_botri_dieuchinh')->textInput(['placeholder' => 'Số QĐ điều chỉnh...']) ?>
                        </div>

                        <!-- Ngày QĐ điều chỉnh -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="ngayqd_botri_dieuchinh">
                            <?= $form->field($searchModel, 'ngayqd_botri_dieuchinh')->widget(DatePicker::class, [
                                'options' => ['placeholder' => 'dd/mm/yyyy...'],
                                'pluginOptions' => ['autoclose' => true, 'format' => 'dd/mm/yyyy', 'todayHighlight' => true]
                            ]) ?>
                        </div>

                        <!-- Nơi QĐ điều chỉnh -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="noiqd_botri_dieuchinh">
                            <?= $form->field($searchModel, 'noiqd_botri_dieuchinh')->textInput(['placeholder' => 'Nơi QĐ điều chỉnh...']) ?>
                        </div>

                        <!-- Ngày hết hạn bố trí -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="ngay_hethan_botri">
                            <?= $form->field($searchModel, 'ngay_hethan_botri')->widget(DatePicker::class, [
                                'options' => ['placeholder' => 'dd/mm/yyyy...'],
                                'pluginOptions' => ['autoclose' => true, 'format' => 'dd/mm/yyyy', 'todayHighlight' => true]
                            ]) ?>
                        </div>

                        <!-- Số Hợp đồng -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="so_hd">
                            <?= $form->field($searchModel, 'so_hd')->textInput(['placeholder' => 'Số hợp đồng...']) ?>
                        </div>

                        <!-- Ngày ký Hợp đồng -->
                        <div class="col-md-6 mb-3 search-field-col d-none" data-field-key="ngay_hd">
                            <label class="form-label fw-semibold mb-1"><?= $searchModel->getAttributeLabel('ngay_hd') ?></label>
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <div class="form-check form-check-inline m-0">
                                    <input class="form-check-input ngay-hd-type-radio" type="radio" name="NenDatSearch[ngay_hd_type]" id="nendat_ngay_hd_type_1" value="1" <?= ($searchModel->ngay_hd_type == 1 || empty($searchModel->ngay_hd_type)) ? 'checked' : '' ?>>
                                    <label class="form-check-label small" for="nendat_ngay_hd_type_1">Theo ngày</label>
                                </div>
                                <div class="form-check form-check-inline m-0">
                                    <input class="form-check-input ngay-hd-type-radio" type="radio" name="NenDatSearch[ngay_hd_type]" id="nendat_ngay_hd_type_2" value="2" <?= ($searchModel->ngay_hd_type == 2) ? 'checked' : '' ?>>
                                    <label class="form-check-label small" for="nendat_ngay_hd_type_2">Theo quý</label>
                                </div>
                                <div class="form-check form-check-inline m-0">
                                    <input class="form-check-input ngay-hd-type-radio" type="radio" name="NenDatSearch[ngay_hd_type]" id="nendat_ngay_hd_type_3" value="3" <?= ($searchModel->ngay_hd_type == 3) ? 'checked' : '' ?>>
                                    <label class="form-check-label small" for="nendat_ngay_hd_type_3">Theo năm</label>
                                </div>
                            </div>

                            <!-- Mode 1: Theo ngày -->
                            <div class="ngay-hd-exact-block <?= ($searchModel->ngay_hd_type == 1 || empty($searchModel->ngay_hd_type)) ? '' : 'd-none' ?>">
                                <div class="input-group">
                                    <?= $form->field($searchModel, 'ngay_hd_from')->widget(DatePicker::class, [
                                        'options' => ['placeholder' => 'Từ ngày (dd/mm/yyyy)...'],
                                        'pluginOptions' => ['autoclose' => true, 'format' => 'dd/mm/yyyy', 'todayHighlight' => true]
                                    ])->label(false) ?>
                                    <span class="p-2">-</span>
                                    <?= $form->field($searchModel, 'ngay_hd_to')->widget(DatePicker::class, [
                                        'options' => ['placeholder' => 'Đến ngày (dd/mm/yyyy)...'],
                                        'pluginOptions' => ['autoclose' => true, 'format' => 'dd/mm/yyyy', 'todayHighlight' => true]
                                    ])->label(false) ?>
                                </div>
                            </div>

                            <!-- Mode 2: Theo quý -->
                            <div class="ngay-hd-quarter-block <?= ($searchModel->ngay_hd_type == 2) ? '' : 'd-none' ?>">
                                <div class="input-group">
                                    <?= Html::activeDropDownList($searchModel, 'ngay_hd_quarter', [
                                        1 => 'Quý 1 (Tháng 1-3)',
                                        2 => 'Quý 2 (Tháng 4-6)',
                                        3 => 'Quý 3 (Tháng 7-9)',
                                        4 => 'Quý 4 (Tháng 10-12)',
                                    ], ['class' => 'form-select', 'prompt' => '-- Chọn quý --']) ?>
                                    <?= Html::activeTextInput($searchModel, 'ngay_hd_quarter_year', ['class' => 'form-control', 'type' => 'number', 'placeholder' => 'Năm (VD: 2024)']) ?>
                                </div>
                            </div>

                            <!-- Mode 3: Theo năm -->
                            <div class="ngay-hd-year-block <?= ($searchModel->ngay_hd_type == 3) ? '' : 'd-none' ?>">
                                <div class="input-group">
                                    <?= Html::activeTextInput($searchModel, 'ngay_hd_year_from', ['class' => 'form-control', 'type' => 'number', 'placeholder' => 'Từ năm (VD: 2020)']) ?>
                                    <span class="input-group-text">-</span>
                                    <?= Html::activeTextInput($searchModel, 'ngay_hd_year_to', ['class' => 'form-control', 'type' => 'number', 'placeholder' => 'Đến năm (VD: 2025)']) ?>
                                </div>
                            </div>
                        </div>

                        <!-- Đã nộp bản vẽ ra sổ -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="banve_raso">
                            <?= $form->field($searchModel, 'banve_raso')->widget(Select2::class, [
                                'data' => [1 => 'Đã nộp', 0 => 'Chưa nộp'],
                                'options' => ['placeholder' => '-- Bản vẽ ra sổ --'],
                                'pluginOptions' => ['allowClear' => true],
                            ]) ?>
                        </div>

                        <!-- HĐ trả góp -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="hd_tragop">
                            <?= $form->field($searchModel, 'hd_tragop')->widget(Select2::class, [
                                'data' => [1 => 'Có', 0 => 'Không'],
                                'options' => ['placeholder' => '-- HĐ trả góp --'],
                                'pluginOptions' => ['allowClear' => true],
                            ]) ?>
                        </div>

                        <!-- Số phụ lục HĐ -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="so_plhd">
                            <?= $form->field($searchModel, 'so_plhd')->textInput(['placeholder' => 'Số phụ lục HĐ...']) ?>
                        </div>

                        <!-- Ngày ký phụ lục HĐ -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="ngay_plhd">
                            <?= $form->field($searchModel, 'ngay_plhd')->widget(DatePicker::class, [
                                'options' => ['placeholder' => 'dd/mm/yyyy...'],
                                'pluginOptions' => ['autoclose' => true, 'format' => 'dd/mm/yyyy', 'todayHighlight' => true]
                            ]) ?>
                        </div>

                        <!-- Số BB bàn giao -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="so_bbbg">
                            <?= $form->field($searchModel, 'so_bbbg')->textInput(['placeholder' => 'Số BB bàn giao...']) ?>
                        </div>

                        <!-- Ngày ký BBBG -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="ngay_bbbg">
                            <?= $form->field($searchModel, 'ngay_bbbg')->widget(DatePicker::class, [
                                'options' => ['placeholder' => 'dd/mm/yyyy...'],
                                'pluginOptions' => ['autoclose' => true, 'format' => 'dd/mm/yyyy', 'todayHighlight' => true]
                            ]) ?>
                        </div>

                        <!-- Số BB thanh lý -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="so_bbtl">
                            <?= $form->field($searchModel, 'so_bbtl')->textInput(['placeholder' => 'Số BB thanh lý...']) ?>
                        </div>

                        <!-- Ngày ký BBTL -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="ngay_bbtl">
                            <?= $form->field($searchModel, 'ngay_bbtl')->widget(DatePicker::class, [
                                'options' => ['placeholder' => 'dd/mm/yyyy...'],
                                'pluginOptions' => ['autoclose' => true, 'format' => 'dd/mm/yyyy', 'todayHighlight' => true]
                            ]) ?>
                        </div>

                        <!-- Số HĐ đã hủy -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="so_hd_huy">
                            <?= $form->field($searchModel, 'so_hd_huy')->textInput(['placeholder' => 'Số HĐ đã hủy...']) ?>
                        </div>

                        <!-- Ngày HĐ đã hủy -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="ngay_hd_huy">
                            <?= $form->field($searchModel, 'ngay_hd_huy')->widget(DatePicker::class, [
                                'options' => ['placeholder' => 'dd/mm/yyyy...'],
                                'pluginOptions' => ['autoclose' => true, 'format' => 'dd/mm/yyyy', 'todayHighlight' => true]
                            ]) ?>
                        </div>

                        <!-- Số BBTL đã hủy -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="so_bbtl_huy">
                            <?= $form->field($searchModel, 'so_bbtl_huy')->textInput(['placeholder' => 'Số BBTL đã hủy...']) ?>
                        </div>

                        <!-- Ngày BBTL đã hủy -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="ngay_bbtl_huy">
                            <?= $form->field($searchModel, 'ngay_bbtl_huy')->widget(DatePicker::class, [
                                'options' => ['placeholder' => 'dd/mm/yyyy...'],
                                'pluginOptions' => ['autoclose' => true, 'format' => 'dd/mm/yyyy', 'todayHighlight' => true]
                            ]) ?>
                        </div>

                        <!-- Chủ hộ / Thành viên trong hộ -->
                        <div class="col-md-6 mb-3 search-field-col d-none" data-field-key="chuho">
                            <?= $form->field($searchModel, 'chuho')->textInput(['placeholder' => 'Nhập họ tên chủ hộ hoặc thành viên trong hộ...']) ?>
                        </div>

                        <!-- Người được ủy quyền -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="nguoi_uyquyen">
                            <?= $form->field($searchModel, 'nguoi_uyquyen')->textInput(['placeholder' => 'Họ tên người ủy quyền...']) ?>
                        </div>

                        <!-- SĐT người ủy quyền -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="sdt_uyquyen">
                            <?= $form->field($searchModel, 'sdt_uyquyen')->textInput(['placeholder' => 'SĐT người ủy quyền...']) ?>
                        </div>

                        <!-- Chuyên viên thụ lý -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="cv_thuly">
                            <?= $form->field($searchModel, 'cv_thuly')->textInput(['placeholder' => 'Chuyên viên thụ lý...']) ?>
                        </div>

                        <!-- Chuyên viên giữ hồ sơ -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="cv_giu_hs">
                            <?= $form->field($searchModel, 'cv_giu_hs')->textInput(['placeholder' => 'Chuyên viên giữ hồ sơ...']) ?>
                        </div>

                        <!-- Tình trạng hồ sơ -->
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="tinhtrang_hs">
                            <?= $form->field($searchModel, 'tinhtrang_hs')->textInput(['placeholder' => 'Tình trạng hồ sơ...']) ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ACTIONS TOOLBAR -->
            <div class="row">
                <div class="col-md-12 pb-2">
                    <?= Html::submitButton('<i class="fa fa-search me-1"></i> Tìm kiếm', ['class' => 'btn btn-primary btn-sm me-1']) ?>
                    <?= Html::a('<i class="fa fa-sync me-1"></i> Làm mới', ['index'], ['class' => 'btn btn-secondary btn-sm me-1']) ?>
                    <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#searchFieldsModal">
                        <i class="fa fa-sliders-h me-1"></i> Tùy chọn trường (Nâng cao)
                    </button>
                </div>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>

    <!-- DATATABLE GRIDVIEW -->
    <div id="ajaxCrudDatatable">
        <?=GridView::widget([
            'id'=>'crud-datatable',
            'dataProvider' => $dataProvider,
            //'filterModel' => $searchModel,
            'pjax'=>true,
            'rowOptions' => function($model) {
                $isDacBiet = ($model->trangthai_dacbiet === true || $model->trangthai_dacbiet === 't' || $model->trangthai_dacbiet == 1 || $model->trangthai_dacbiet === '1');
                if ($isDacBiet) {
                    return ['class' => 'table-warning', 'title' => 'Nền đất thuộc trường hợp đặc biệt'];
                }
                return [];
            },
            'columns' => require(__DIR__.'/_columns.php'),
            'export' => false,
            'toolbar'=> [
                '<div class="btn-group me-2">
                    <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa fa-download me-1"></i> XUẤT DỮ LIỆU
                    </button>
                    <ul class="dropdown-menu shadow">
                        <li>
                            <a class="dropdown-item py-2" href="' . Url::to(array_merge(['export', 'type' => 'excel'], Yii::$app->request->queryParams)) . '" target="_blank" data-pjax="0">
                                <i class="fa fa-file-excel me-2 text-success"></i> Xuất tất cả (File Excel .xlsx)
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item py-2" href="' . Url::to(array_merge(['export', 'type' => 'csv'], Yii::$app->request->queryParams)) . '" target="_blank" data-pjax="0">
                                <i class="fa fa-file-csv me-2 text-primary"></i> Xuất tất cả (File CSV .csv)
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item py-2" href="#" data-bs-toggle="modal" data-bs-target="#exportColumnModal">
                                <i class="fa fa-sliders-h me-2 text-warning"></i> Tùy chọn định dạng & cột xuất...
                            </a>
                        </li>
                    </ul>
                </div>',
                AuthService::canEditNenDatCore() ? ['content'=>
                    Html::a('Thêm mới', ['create'], ['data-pjax'=>0,'title'=> 'Thêm mới','class'=>'btn btn-success'])
                ] : '',
            ],        
            'striped' => true,
            'condensed' => true,
            'responsive' => false,
            'summary' => 'Từ {begin} đến {end} trên tổng {totalCount} Nền đất',
            'emptyText' => '<div class="text-center text-muted">Không tìm thấy dữ liệu!</div>',
            'panelPrefix' => ' ',
            'panel' => [
                'type' => 'block block-themed',
                'headingOptions' => ['class' => 'block-header d-block'],
                'heading' => '<i class="fa fa-list"></i> ' .  $this->title,
                'titleOptions' => ['class' => 'text-white m-0'],
                'footerOptions' => ['class' => 'ps-4 pb-3'],
                'before' =>
                Html::beginForm(Url::current(), 'get', ['class' => 'd-inline']) .
                    Html::input('number', 'per-page', Yii::$app->request->get('per-page', 20), [
                        'min' => 1,
                        'max' => 200,
                        'class' => 'form-control d-inline-block',
                        'style' => 'width:80px;',
                        'title' => 'Số dòng/trang',
                        'placeholder' => 'Số dòng'
                    ]) .
                    Html::endForm()
            ]
        ])?>
    </div>
</div>

<!-- Modal chọn trường tìm kiếm nâng cao -->
<?php Modal::begin([
    'id' => 'searchFieldsModal',
    'title' => '<h5 class="modal-title m-0 fw-bold text-primary"><i class="fa fa-sliders-h me-2"></i>Chọn các trường tìm kiếm nâng cao (Nền đất)</h5>',
    'size' => Modal::SIZE_LARGE,
    'footer' => '
        <button type="button" class="btn btn-primary btn-sm" id="btn-apply-search-fields"><i class="fa fa-check me-1"></i> Áp dụng</button>
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Đóng</button>
    ',
]); ?>
<div class="mb-3 d-flex flex-wrap gap-2 align-items-center justify-content-between border-bottom pb-2">
    <div class="text-muted small">Tích chọn các trường thông tin bạn muốn hiển thị để tìm kiếm (phân loại theo Nhóm tương ứng):</div>
    <div>
        <button type="button" class="btn btn-sm btn-outline-primary me-1 py-1 px-2" id="btn-select-all-fields">
            <i class="fa fa-check-square me-1"></i> Chọn tất cả
        </button>
        <button type="button" class="btn btn-sm btn-outline-secondary me-1 py-1 px-2" id="btn-deselect-all-fields">
            <i class="fa fa-square me-1"></i> Bỏ chọn tùy chỉnh
        </button>
        <button type="button" class="btn btn-sm btn-outline-info py-1 px-2" id="btn-reset-default-fields">
            <i class="fa fa-undo me-1"></i> Mặc định
        </button>
    </div>
</div>

<div class="row g-3">
    <!-- Card 1 Modal Checkboxes -->
    <div class="col-md-6">
        <div class="card h-100 border-0 shadow-sm bg-light">
            <div class="card-header bg-transparent fw-bold text-primary py-2 border-bottom">
                <i class="fa fa-map-marker-alt me-1"></i> 1. Thông tin cơ bản & Vị trí
            </div>
            <div class="card-body py-2">
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_nd_madinhdanh" data-field-key="nd_madinhdanh" data-default="1" checked>
                    <label class="form-check-label fw-semibold" for="chk_nd_madinhdanh"><?= $searchModel->getAttributeLabel('nd_madinhdanh') ?> <span class="badge bg-secondary ms-1">Mặc định</span></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_khu_tdc_name" data-field-key="khu_tdc_name" data-default="1" checked>
                    <label class="form-check-label fw-semibold" for="chk_khu_tdc_name"><?= $searchModel->getAttributeLabel('khu_tdc_name') ?> <span class="badge bg-secondary ms-1">Mặc định</span></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_duan_dtc_ids" data-field-key="duan_dtc_ids" data-default="1" checked>
                    <label class="form-check-label fw-semibold" for="chk_duan_dtc_ids"><?= $searchModel->getAttributeLabel('duan_dtc_ids') ?> <span class="badge bg-secondary ms-1">Mặc định</span></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_nendat_ma_dinhdanh" data-field-key="nendat_ma_dinhdanh" data-default="1" checked>
                    <label class="form-check-label fw-semibold" for="chk_nendat_ma_dinhdanh"><?= $searchModel->getAttributeLabel('nendat_ma_dinhdanh') ?> <span class="badge bg-secondary ms-1">Mặc định</span></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_sohieu_can" data-field-key="sohieu_can" data-default="1" checked>
                    <label class="form-check-label fw-semibold" for="chk_sohieu_can"><?= $searchModel->getAttributeLabel('sohieu_can') ?> <span class="badge bg-secondary ms-1">Mặc định</span></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_phuongxa_id" data-field-key="phuongxa_id" data-default="1" checked>
                    <label class="form-check-label fw-semibold" for="chk_phuongxa_id"><?= $searchModel->getAttributeLabel('phuongxa_id') ?> <span class="badge bg-secondary ms-1">Mặc định</span></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_tiendo_id" data-field-key="tiendo_id" data-default="1" checked>
                    <label class="form-check-label fw-semibold" for="chk_tiendo_id"><?= $searchModel->getAttributeLabel('tiendo_id') ?> <span class="badge bg-secondary ms-1">Mặc định</span></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_dientich" data-field-key="dientich" data-default="1" checked>
                    <label class="form-check-label fw-semibold" for="chk_dientich"><?= $searchModel->getAttributeLabel('dientich') ?> <span class="badge bg-secondary ms-1">Mặc định</span></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_trangthai_dacbiet" data-field-key="trangthai_dacbiet" data-default="1" checked>
                    <label class="form-check-label fw-semibold" for="chk_trangthai_dacbiet"><?= $searchModel->getAttributeLabel('trangthai_dacbiet') ?> <span class="badge bg-secondary ms-1">Mặc định</span></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_trangthaiphaply_id" data-field-key="trangthaiphaply_id">
                    <label class="form-check-label" for="chk_trangthaiphaply_id"><?= $searchModel->getAttributeLabel('trangthaiphaply_id') ?></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_trangthaisudung_id" data-field-key="trangthaisudung_id">
                    <label class="form-check-label" for="chk_trangthaisudung_id"><?= $searchModel->getAttributeLabel('trangthaisudung_id') ?></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_trangthai_noptien" data-field-key="trangthai_noptien">
                    <label class="form-check-label" for="chk_trangthai_noptien"><?= $searchModel->getAttributeLabel('trangthai_noptien') ?></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_trangthai_boctham" data-field-key="trangthai_boctham">
                    <label class="form-check-label" for="chk_trangthai_boctham"><?= $searchModel->getAttributeLabel('trangthai_boctham') ?></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_da_tiepnhan" data-field-key="da_tiepnhan">
                    <label class="form-check-label" for="chk_da_tiepnhan"><?= $searchModel->getAttributeLabel('da_tiepnhan') ?></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_da_chon" data-field-key="da_chon">
                    <label class="form-check-label" for="chk_da_chon"><?= $searchModel->getAttributeLabel('da_chon') ?></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_qd_khong_sudung" data-field-key="qd_khong_sudung">
                    <label class="form-check-label" for="chk_qd_khong_sudung"><?= $searchModel->getAttributeLabel('qd_khong_sudung') ?></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_dv_quanly" data-field-key="dv_quanly">
                    <label class="form-check-label" for="chk_dv_quanly"><?= $searchModel->getAttributeLabel('dv_quanly') ?></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_dv_bangiao" data-field-key="dv_bangiao">
                    <label class="form-check-label" for="chk_dv_bangiao"><?= $searchModel->getAttributeLabel('dv_bangiao') ?></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_phap_ly_giao_quan_ly" data-field-key="phap_ly_giao_quan_ly">
                    <label class="form-check-label" for="chk_phap_ly_giao_quan_ly"><?= $searchModel->getAttributeLabel('phap_ly_giao_quan_ly') ?></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_don_vi_duoc_giao_quan_ly" data-field-key="don_vi_duoc_giao_quan_ly">
                    <label class="form-check-label" for="chk_don_vi_duoc_giao_quan_ly"><?= $searchModel->getAttributeLabel('don_vi_duoc_giao_quan_ly') ?></label>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 2 Modal Checkboxes -->
    <div class="col-md-6">
        <div class="card h-100 border-0 shadow-sm bg-light">
            <div class="card-header bg-transparent fw-bold text-info py-2 border-bottom">
                <i class="fa fa-file-signature me-1"></i> 2. Quyết định bố trí
            </div>
            <div class="card-body py-2">
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_ma_qd_botri" data-field-key="ma_qd_botri">
                    <label class="form-check-label" for="chk_ma_qd_botri"><?= $searchModel->getAttributeLabel('ma_qd_botri') ?></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_da_boithuong" data-field-key="da_boithuong">
                    <label class="form-check-label" for="chk_da_boithuong"><?= $searchModel->getAttributeLabel('da_boithuong') ?></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_quyetdinh" data-field-key="quyetdinh">
                    <label class="form-check-label" for="chk_quyetdinh"><?= $searchModel->getAttributeLabel('quyetdinh') ?></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_hinhthuc_botri" data-field-key="hinhthuc_botri">
                    <label class="form-check-label" for="chk_hinhthuc_botri"><?= $searchModel->getAttributeLabel('hinhthuc_botri') ?></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_thoihan_sudung" data-field-key="thoihan_sudung">
                    <label class="form-check-label" for="chk_thoihan_sudung"><?= $searchModel->getAttributeLabel('thoihan_sudung') ?></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_soqd_botri_bandau" data-field-key="soqd_botri_bandau">
                    <label class="form-check-label" for="chk_soqd_botri_bandau"><?= $searchModel->getAttributeLabel('soqd_botri_bandau') ?></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_ngayqd_botri_bandau" data-field-key="ngayqd_botri_bandau">
                    <label class="form-check-label" for="chk_ngayqd_botri_bandau"><?= $searchModel->getAttributeLabel('ngayqd_botri_bandau') ?></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_noiqd_botri_bandau" data-field-key="noiqd_botri_bandau">
                    <label class="form-check-label" for="chk_noiqd_botri_bandau"><?= $searchModel->getAttributeLabel('noiqd_botri_bandau') ?></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_soqd_botri_dieuchinh" data-field-key="soqd_botri_dieuchinh">
                    <label class="form-check-label" for="chk_soqd_botri_dieuchinh"><?= $searchModel->getAttributeLabel('soqd_botri_dieuchinh') ?></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_ngayqd_botri_dieuchinh" data-field-key="ngayqd_botri_dieuchinh">
                    <label class="form-check-label" for="chk_ngayqd_botri_dieuchinh"><?= $searchModel->getAttributeLabel('ngayqd_botri_dieuchinh') ?></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_noiqd_botri_dieuchinh" data-field-key="noiqd_botri_dieuchinh">
                    <label class="form-check-label" for="chk_noiqd_botri_dieuchinh"><?= $searchModel->getAttributeLabel('noiqd_botri_dieuchinh') ?></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_ngay_hethan_botri" data-field-key="ngay_hethan_botri">
                    <label class="form-check-label" for="chk_ngay_hethan_botri"><?= $searchModel->getAttributeLabel('ngay_hethan_botri') ?></label>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 3 Modal Checkboxes -->
    <div class="col-md-6">
        <div class="card h-100 border-0 shadow-sm bg-light">
            <div class="card-header bg-transparent fw-bold text-success py-2 border-bottom">
                <i class="fa fa-file-contract me-1"></i> 3. Hợp đồng & Bàn giao
            </div>
            <div class="card-body py-2">
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_so_hd" data-field-key="so_hd">
                    <label class="form-check-label" for="chk_so_hd"><?= $searchModel->getAttributeLabel('so_hd') ?></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_ngay_hd" data-field-key="ngay_hd">
                    <label class="form-check-label" for="chk_ngay_hd"><?= $searchModel->getAttributeLabel('ngay_hd') ?></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_banve_raso" data-field-key="banve_raso">
                    <label class="form-check-label" for="chk_banve_raso"><?= $searchModel->getAttributeLabel('banve_raso') ?></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_hd_tragop" data-field-key="hd_tragop">
                    <label class="form-check-label" for="chk_hd_tragop"><?= $searchModel->getAttributeLabel('hd_tragop') ?></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_so_plhd" data-field-key="so_plhd">
                    <label class="form-check-label" for="chk_so_plhd"><?= $searchModel->getAttributeLabel('so_plhd') ?></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_ngay_plhd" data-field-key="ngay_plhd">
                    <label class="form-check-label" for="chk_ngay_plhd"><?= $searchModel->getAttributeLabel('ngay_plhd') ?></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_so_bbbg" data-field-key="so_bbbg">
                    <label class="form-check-label" for="chk_so_bbbg"><?= $searchModel->getAttributeLabel('so_bbbg') ?></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_ngay_bbbg" data-field-key="ngay_bbbg">
                    <label class="form-check-label" for="chk_ngay_bbbg"><?= $searchModel->getAttributeLabel('ngay_bbbg') ?></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_so_bbtl" data-field-key="so_bbtl">
                    <label class="form-check-label" for="chk_so_bbtl"><?= $searchModel->getAttributeLabel('so_bbtl') ?></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_ngay_bbtl" data-field-key="ngay_bbtl">
                    <label class="form-check-label" for="chk_ngay_bbtl"><?= $searchModel->getAttributeLabel('ngay_bbtl') ?></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_so_hd_huy" data-field-key="so_hd_huy">
                    <label class="form-check-label" for="chk_so_hd_huy"><?= $searchModel->getAttributeLabel('so_hd_huy') ?></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_ngay_hd_huy" data-field-key="ngay_hd_huy">
                    <label class="form-check-label" for="chk_ngay_hd_huy"><?= $searchModel->getAttributeLabel('ngay_hd_huy') ?></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_so_bbtl_huy" data-field-key="so_bbtl_huy">
                    <label class="form-check-label" for="chk_so_bbtl_huy"><?= $searchModel->getAttributeLabel('so_bbtl_huy') ?></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_ngay_bbtl_huy" data-field-key="ngay_bbtl_huy">
                    <label class="form-check-label" for="chk_ngay_bbtl_huy"><?= $searchModel->getAttributeLabel('ngay_bbtl_huy') ?></label>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 4 Modal Checkboxes -->
    <div class="col-md-6">
        <div class="card h-100 border-0 shadow-sm bg-light">
            <div class="card-header bg-transparent fw-bold text-dark py-2 border-bottom">
                <i class="fa fa-users me-1 text-warning"></i> 4. Chủ hộ & Ủy quyền
            </div>
            <div class="card-body py-2">
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_chuho" data-field-key="chuho">
                    <label class="form-check-label" for="chk_chuho"><?= $searchModel->getAttributeLabel('chuho') ?></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_nguoi_uyquyen" data-field-key="nguoi_uyquyen">
                    <label class="form-check-label" for="chk_nguoi_uyquyen"><?= $searchModel->getAttributeLabel('nguoi_uyquyen') ?></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_sdt_uyquyen" data-field-key="sdt_uyquyen">
                    <label class="form-check-label" for="chk_sdt_uyquyen"><?= $searchModel->getAttributeLabel('sdt_uyquyen') ?></label>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 5 Modal Checkboxes -->
    <div class="col-md-6">
        <div class="card h-100 border-0 shadow-sm bg-light">
            <div class="card-header bg-transparent fw-bold text-danger py-2 border-bottom">
                <i class="fa fa-folder-open me-1"></i> 5. Hồ sơ & Thụ lý
            </div>
            <div class="card-body py-2">
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_cv_thuly" data-field-key="cv_thuly">
                    <label class="form-check-label" for="chk_cv_thuly"><?= $searchModel->getAttributeLabel('cv_thuly') ?></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_cv_giu_hs" data-field-key="cv_giu_hs">
                    <label class="form-check-label" for="chk_cv_giu_hs"><?= $searchModel->getAttributeLabel('cv_giu_hs') ?></label>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input search-field-chk" type="checkbox" id="chk_tinhtrang_hs" data-field-key="tinhtrang_hs">
                    <label class="form-check-label" for="chk_tinhtrang_hs"><?= $searchModel->getAttributeLabel('tinhtrang_hs') ?></label>
                </div>
            </div>
        </div>
    </div>
</div>
<?php Modal::end(); ?>

<!-- MODAL TÙY CHỌN XUẤT DỮ LIỆU -->
<div class="modal fade" id="exportColumnModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title text-white m-0"><i class="fa fa-download me-2"></i> Tùy chọn xuất dữ liệu</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= Url::to(['export']) ?>" method="get" target="_blank" id="export-columns-form">
                <?php foreach (Yii::$app->request->queryParams as $paramKey => $paramVal): ?>
                    <?php if ($paramKey === 'export_cols' || $paramKey === 'type') continue; ?>
                    <?php if (is_array($paramVal)): ?>
                        <?php foreach ($paramVal as $subKey => $subVal): ?>
                            <?php if (is_array($subVal)): ?>
                                <?php foreach ($subVal as $v): ?>
                                    <input type="hidden" name="<?= Html::encode($paramKey) ?>[<?= Html::encode($subKey) ?>][]" value="<?= Html::encode($v) ?>">
                                <?php endforeach; ?>
                            <?php else: ?>
                                <input type="hidden" name="<?= Html::encode($paramKey) ?>[<?= Html::encode($subKey) ?>]" value="<?= Html::encode($subVal) ?>">
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <input type="hidden" name="<?= Html::encode($paramKey) ?>" value="<?= Html::encode($paramVal) ?>">
                    <?php endif; ?>
                <?php endforeach; ?>

                <div class="modal-body py-3">
                    <div class="mb-3 p-3 bg-light rounded border">
                        <label class="fw-bold text-dark mb-2"><i class="fa fa-file-export me-1 text-primary"></i> Định dạng file xuất:</label>
                        <div class="d-flex gap-4">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="type" id="exp_type_nendat_excel" value="excel" checked>
                                <label class="form-check-label fw-semibold text-dark" for="exp_type_nendat_excel">
                                    <i class="fa fa-file-excel text-success me-1"></i> Excel (.xlsx)
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="type" id="exp_type_nendat_csv" value="csv">
                                <label class="form-check-label fw-semibold text-dark" for="exp_type_nendat_csv">
                                    <i class="fa fa-file-csv text-primary me-1"></i> CSV (.csv)
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                        <span class="fw-semibold text-muted">Chọn các cột dữ liệu muốn xuất:</span>
                        <div>
                            <button type="button" class="btn btn-sm btn-outline-primary me-1" id="btn-select-all-export-cols">Chọn tất cả</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="btn-deselect-all-export-cols">Bỏ chọn tất cả</button>
                        </div>
                    </div>
                    <div class="row">
                        <?php 
                        $exportCols = $searchModel->getExportColumns();
                        foreach ($exportCols as $idx => $col): 
                            $label = 'STT';
                            if (is_string($col)) {
                                $label = strtoupper($col);
                            } elseif (is_array($col)) {
                                $label = $col['label'] ?? ($col['attribute'] ?? "Cột " . ($idx + 1));
                            }
                        ?>
                            <div class="col-md-4 mb-2">
                                <div class="form-check">
                                    <input class="form-check-input export-col-chk" type="checkbox" name="export_cols[]" value="<?= $idx ?>" id="exp_col_nendat_<?= $idx ?>" checked>
                                    <label class="form-check-label text-dark" for="exp_col_nendat_<?= $idx ?>">
                                        <?= Html::encode($label) ?>
                                    </label>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-success"><i class="fa fa-download me-1"></i> Tải dữ liệu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php Modal::begin([
    "id"=>"ajaxCrudModal",
    "size" => Modal::SIZE_LARGE,
    "footerOptions" => ["class" => "d-block"],
    "footer"=>"",// always need it for jquery plugin
])?>
<?php Modal::end(); ?>

<?php
$js = <<<JS
(function() {
    var STORAGE_KEY = 'nendat_search_visible_fields';
    var DEFAULT_FIELDS = ['nd_madinhdanh', 'khu_tdc_name', 'duan_dtc_ids', 'nendat_ma_dinhdanh', 'sohieu_can', 'phuongxa_id', 'tiendo_id', 'dientich', 'trangthai_dacbiet'];

    function getActiveFieldsFromParams() {
        var activeFields = [];
        var urlParams = new URLSearchParams(window.location.search);
        urlParams.forEach(function(value, key) {
            if (value !== null && value !== '' && key.indexOf('NenDatSearch[') === 0) {
                var fieldName = key.replace('NenDatSearch[', '').replace(/\](\[\])?$/, '');
                if (fieldName === 'dientich_from' || fieldName === 'dientich_to') {
                    activeFields.push('dientich');
                } else if (fieldName === 'ngay_hd_from' || fieldName === 'ngay_hd_to' || fieldName === 'ngay_hd_quarter' || fieldName === 'ngay_hd_quarter_year' || fieldName === 'ngay_hd_year_from' || fieldName === 'ngay_hd_year_to') {
                    activeFields.push('ngay_hd');
                } else {
                    activeFields.push(fieldName);
                }
            }
        });
        return activeFields;
    }

    function loadSavedFields() {
        var saved = localStorage.getItem(STORAGE_KEY);
        var visibleFields = [];
        if (saved) {
            try {
                visibleFields = JSON.parse(saved);
            } catch (e) {
                visibleFields = [];
            }
        }
        if (!visibleFields || visibleFields.length === 0) {
            visibleFields = DEFAULT_FIELDS.slice();
        }

        // Auto-include fields that currently have active search values from URL
        var activeFromUrl = getActiveFieldsFromParams();
        activeFromUrl.forEach(function(f) {
            if (visibleFields.indexOf(f) === -1) {
                visibleFields.push(f);
            }
        });

        return visibleFields;
    }

    function applyFieldVisibility() {
        var visibleFields = loadSavedFields();

        // 1. Show/hide individual search field columns
        $('.search-field-col').each(function() {
            var fieldKey = $(this).data('field-key');
            if (visibleFields.indexOf(fieldKey) !== -1) {
                $(this).removeClass('d-none');
            } else {
                $(this).addClass('d-none');
            }
        });

        // 2. Show/hide card blocks depending on whether they contain any visible child fields
        $('.search-card-block').each(function() {
            var hasVisibleChild = $(this).find('.search-field-col:not(.d-none)').length > 0;
            if (hasVisibleChild) {
                $(this).removeClass('d-none');
            } else {
                $(this).addClass('d-none');
            }
        });

        // 3. Sync modal checkboxes
        $('.search-field-chk').each(function() {
            var fieldKey = $(this).data('field-key');
            $(this).prop('checked', visibleFields.indexOf(fieldKey) !== -1);
        });
    }

    // Initial run
    applyFieldVisibility();

    // Re-apply after pjax update
    $(document).on('pjax:complete', function() {
        applyFieldVisibility();
    });

    // Apply button click inside modal
    $(document).on('click', '#btn-apply-search-fields', function() {
        var selectedFields = [];
        $('.search-field-chk:checked').each(function() {
            selectedFields.push($(this).data('field-key'));
        });
        localStorage.setItem(STORAGE_KEY, JSON.stringify(selectedFields));
        applyFieldVisibility();

        var modalEl = document.getElementById('searchFieldsModal');
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            var modal = bootstrap.Modal.getInstance(modalEl);
            if (modal) {
                modal.hide();
            } else {
                $('#searchFieldsModal').modal('hide');
            }
        } else {
            $('#searchFieldsModal').modal('hide');
        }
    });

    // Select all fields
    $(document).on('click', '#btn-select-all-fields', function() {
        $('.search-field-chk').prop('checked', true);
    });

    // Deselect optional fields
    $(document).on('click', '#btn-deselect-all-fields', function() {
        $('.search-field-chk:not([data-default="1"])').prop('checked', false);
    });

    // Reset default fields
    $(document).on('click', '#btn-reset-default-fields', function() {
        $('.search-field-chk').each(function() {
            var isDefault = $(this).data('default') == 1;
            $(this).prop('checked', isDefault);
        });
    });

    $(document).on('change', '.ngay-hd-type-radio', function() {
        var val = $(this).val();
        var container = $(this).closest('[data-field-key="ngay_hd"]');
        if (val == '2') {
            // Mode 2: Quý
            container.find('.ngay-hd-exact-block').addClass('d-none');
            container.find('.ngay-hd-quarter-block').removeClass('d-none');
            container.find('.ngay-hd-year-block').addClass('d-none');
            var exactInput = container.find('.ngay-hd-exact-block input');
            exactInput.val('');
            if (exactInput.data('kvDatepicker')) { exactInput.kvDatepicker('update', ''); }
            container.find('.ngay-hd-year-block input').val('');
        } else if (val == '3') {
            // Mode 3: Năm
            container.find('.ngay-hd-exact-block').addClass('d-none');
            container.find('.ngay-hd-quarter-block').addClass('d-none');
            container.find('.ngay-hd-year-block').removeClass('d-none');
            var exactInput = container.find('.ngay-hd-exact-block input');
            exactInput.val('');
            if (exactInput.data('kvDatepicker')) { exactInput.kvDatepicker('update', ''); }
            container.find('.ngay-hd-quarter-block select, .ngay-hd-quarter-block input').val('');
        } else {
            // Mode 1: Ngày
            container.find('.ngay-hd-exact-block').removeClass('d-none');
            container.find('.ngay-hd-quarter-block').addClass('d-none');
            container.find('.ngay-hd-year-block').addClass('d-none');
            container.find('.ngay-hd-quarter-block select, .ngay-hd-quarter-block input').val('');
            container.find('.ngay-hd-year-block input').val('');
        }
    });

    // Select all export columns
    $(document).on('click', '#btn-select-all-export-cols', function() {
        $('.export-col-chk').prop('checked', true);
    });

    // Deselect all export columns
    $(document).on('click', '#btn-deselect-all-export-cols', function() {
        $('.export-col-chk').prop('checked', false);
    });
})();
JS;
$this->registerJs($js, View::POS_READY);
?>
