<?php

use app\modules\services\AuthService;
use app\modules\services\DanhmucServices;
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap5\Modal;
use app\widgets\crud\CrudAsset;
use app\widgets\export\ExportMenu;
use app\widgets\gridview\GridView;
use kartik\form\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\web\View;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\quanly\models\DuAnSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = (isset($const['title'])) ? $const['title'] : 'Khu tái định cư';
$this->params['breadcrumbs'][] = $this->title;

CrudAsset::register($this);

$danhmuc = isset($danhmuc) ? $danhmuc : DanhmucServices::getDanhmuc();
$phuongxaList = ArrayHelper::map($danhmuc['phuongxa'] ?? [], 'id', 'ten');
$trangthaiDaList = ArrayHelper::map($danhmuc['trangthai_da'] ?? [], 'id', 'ten');
?>
<div class="du-an-index">
    <div class="block block-themed mb-4">
        <div class="block-header bg-primary-dark">
            <h3 class="block-title m-0">
                <i class="fa fa-search me-2"></i> Tìm kiếm
            </h3>
        </div>
        <div class="block-content py-3">
            <?php $form = ActiveForm::begin([
                'action' => ['index'],
                'method' => 'get',
                'options' => [
                    'data-pjax' => 1,
                    'id' => 'du-an-search-form',
                ],
            ]); ?>

            <!-- CARD 1: TÌM KIẾM CƠ BẢN -->
            <div class="card mb-3 search-card-block border-top border-3 border-primary shadow-sm">
                <div class="card-header bg-light py-2">
                    <h6 class="card-title m-0 fw-bold text-primary">
                        <i class="fa fa-city me-1"></i> Tìm kiếm cơ bản
                    </h6>
                </div>
                <div class="card-body pb-0 pt-3">
                    <div class="row">
                        <div class="col-md-3 mb-3 search-field-col" data-field-key="ma">
                            <?= $form->field($searchModel, 'ma')->textInput(['placeholder' => 'Mã dự án/Số hiệu...'])->label('Mã dự án') ?>
                        </div>
                        <div class="col-md-6 mb-3 search-field-col" data-field-key="ten">
                            <?= $form->field($searchModel, 'ten')->textInput(['placeholder' => 'Tên dự án / Khu TĐC...'])->label('Tên dự án') ?>
                        </div>
                        <div class="col-md-3 mb-3 search-field-col" data-field-key="phuongxa_id">
                            <?= $form->field($searchModel, 'phuongxa_id')->widget(\kartik\select2\Select2::class, [
                                'data' => $phuongxaList,
                                'options' => ['placeholder' => '-- Chọn phường/xã --'],
                                'pluginOptions' => ['allowClear' => true],
                            ])->label('Phường/Xã') ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CARD 2: TÌM KIẾM NÂNG CAO -->
            <div class="card mb-3 search-card-block border-top border-3 border-info shadow-sm d-none">
                <div class="card-header bg-light py-2">
                    <h6 class="card-title m-0 fw-bold text-info">
                        <i class="fa fa-sliders-h me-1"></i> Tìm kiếm nâng cao
                    </h6>
                </div>
                <div class="card-body pb-0 pt-3">
                    <div class="row">
                        <div class="col-md-4 mb-3 search-field-col d-none" data-field-key="chudautu">
                            <?= $form->field($searchModel, 'chudautu')->textInput(['placeholder' => 'Chủ đầu tư...'])->label('Chủ đầu tư') ?>
                        </div>
                        <div class="col-md-4 mb-3 search-field-col d-none" data-field-key="loai">
                            <?= $form->field($searchModel, 'loai')->textInput(['placeholder' => 'Căn hộ / Nền đất...'])->label('Loại (Căn hộ/Nền đất)') ?>
                        </div>
                        <div class="col-md-4 mb-3 search-field-col d-none" data-field-key="ten_cc_tdc">
                            <?= $form->field($searchModel, 'ten_cc_tdc')->textInput(['placeholder' => 'Tên chung cư TĐC...'])->label('Tên chung cư TĐC') ?>
                        </div>
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="block">
                            <?= $form->field($searchModel, 'block')->textInput(['placeholder' => 'Block/Lô/Khối...'])->label('Block/Lô/Khối') ?>
                        </div>
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="so_nha">
                            <?= $form->field($searchModel, 'so_nha')->textInput(['placeholder' => 'Số nhà...'])->label('Số nhà') ?>
                        </div>
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="ten_duong">
                            <?= $form->field($searchModel, 'ten_duong')->textInput(['placeholder' => 'Tên đường...'])->label('Tên đường') ?>
                        </div>
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="diachi">
                            <?= $form->field($searchModel, 'diachi')->textInput(['placeholder' => 'Địa chỉ dự án...'])->label('Địa chỉ') ?>
                        </div>
                        <div class="col-md-4 mb-3 search-field-col d-none" data-field-key="ten_px_cu">
                            <?= $form->field($searchModel, 'ten_px_cu')->textInput(['placeholder' => 'Phường/Xã cũ...'])->label('Phường/Xã cũ') ?>
                        </div>
                        <div class="col-md-4 mb-3 search-field-col d-none" data-field-key="ten_qh_cu">
                            <?= $form->field($searchModel, 'ten_qh_cu')->textInput(['placeholder' => 'Quận/Huyện cũ...'])->label('Quận/Huyện cũ') ?>
                        </div>
                        <div class="col-md-4 mb-3 search-field-col d-none" data-field-key="ten_tp_cu">
                            <?= $form->field($searchModel, 'ten_tp_cu')->textInput(['placeholder' => 'Thành phố cũ...'])->label('Thành phố cũ') ?>
                        </div>
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="trangthai_id">
                            <?= $form->field($searchModel, 'trangthai_id')->widget(\kartik\select2\Select2::class, [
                                'data' => $trangthaiDaList,
                                'options' => ['placeholder' => '-- Chọn trạng thái --'],
                                'pluginOptions' => ['allowClear' => true],
                            ])->label('Trạng thái dự án') ?>
                        </div>
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="so_qd_phaply">
                            <?= $form->field($searchModel, 'so_qd_phaply')->textInput(['placeholder' => 'Số QĐ pháp lý...'])->label('Số QĐ pháp lý') ?>
                        </div>
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="tien_do">
                            <?= $form->field($searchModel, 'tien_do')->textInput(['placeholder' => 'Tiến độ...'])->label('Tiến độ') ?>
                        </div>
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="trong_diem">
                            <?= $form->field($searchModel, 'trong_diem')->dropDownList(['1' => 'Có', '0' => 'Không'], ['prompt' => '-- Tất cả --', 'class' => 'form-select'])->label('Dự án trọng điểm') ?>
                        </div>
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="tyle_hoanthanh">
                            <label class="control-label fw-bold small mb-2">Tỷ lệ hoàn thành (%)</label>
                            <div class="input-group">
                                <?= Html::activeTextInput($searchModel, 'tyle_hoanthanh_from', ['class' => 'form-control', 'type' => 'number', 'min' => 0, 'max' => 100, 'placeholder' => 'Từ']) ?>
                                <span class="input-group-text">-</span>
                                <?= Html::activeTextInput($searchModel, 'tyle_hoanthanh_to', ['class' => 'form-control', 'type' => 'number', 'min' => 0, 'max' => 100, 'placeholder' => 'Đến']) ?>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="soho_anhhuong">
                            <label class="control-label fw-bold small mb-2">Số hộ bị giải tỏa</label>
                            <div class="input-group">
                                <?= Html::activeTextInput($searchModel, 'soho_anhhuong_from', ['class' => 'form-control', 'type' => 'number', 'min' => 0, 'placeholder' => 'Từ']) ?>
                                <span class="input-group-text">-</span>
                                <?= Html::activeTextInput($searchModel, 'soho_anhhuong_to', ['class' => 'form-control', 'type' => 'number', 'min' => 0, 'placeholder' => 'Đến']) ?>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="nhucau_canho">
                            <label class="control-label fw-bold small mb-2">Nhu cầu căn hộ</label>
                            <div class="input-group">
                                <?= Html::activeTextInput($searchModel, 'nhucau_canho_from', ['class' => 'form-control', 'type' => 'number', 'min' => 0, 'placeholder' => 'Từ']) ?>
                                <span class="input-group-text">-</span>
                                <?= Html::activeTextInput($searchModel, 'nhucau_canho_to', ['class' => 'form-control', 'type' => 'number', 'min' => 0, 'placeholder' => 'Đến']) ?>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="nhucau_nendat">
                            <label class="control-label fw-bold small mb-2">Nhu cầu nền đất</label>
                            <div class="input-group">
                                <?= Html::activeTextInput($searchModel, 'nhucau_nendat_from', ['class' => 'form-control', 'type' => 'number', 'min' => 0, 'placeholder' => 'Từ']) ?>
                                <span class="input-group-text">-</span>
                                <?= Html::activeTextInput($searchModel, 'nhucau_nendat_to', ['class' => 'form-control', 'type' => 'number', 'min' => 0, 'placeholder' => 'Đến']) ?>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3 search-field-col d-none" data-field-key="ngay_khoicong">
                            <label class="control-label fw-bold small mb-2">Ngày khởi công</label>
                            <div class="input-group">
                                <?= Html::activeInput('date', $searchModel, 'ngay_khoicong_from', ['class' => 'form-control']) ?>
                                <span class="input-group-text">-</span>
                                <?= Html::activeInput('date', $searchModel, 'ngay_khoicong_to', ['class' => 'form-control']) ?>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3 search-field-col d-none" data-field-key="ngay_hoanthanh">
                            <label class="control-label fw-bold small mb-2">Ngày hoàn thành</label>
                            <div class="input-group">
                                <?= Html::activeInput('date', $searchModel, 'ngay_hoanthanh_from', ['class' => 'form-control']) ?>
                                <span class="input-group-text">-</span>
                                <?= Html::activeInput('date', $searchModel, 'ngay_hoanthanh_to', ['class' => 'form-control']) ?>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3 search-field-col d-none" data-field-key="ghichu">
                            <?= $form->field($searchModel, 'ghichu')->textInput(['placeholder' => 'Ghi chú...'])->label('Ghi chú') ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <?= Html::submitButton('<i class="fa fa-search me-1"></i> Tìm kiếm', ['class' => 'btn btn-primary btn-sm']) ?>
                <?= Html::a('<i class="fa fa-sync me-1"></i> Làm mới', ['index'], ['class' => 'btn btn-secondary btn-sm']) ?>
                <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#searchFieldsModal">
                    <i class="fa fa-sliders-h me-1"></i> Tìm kiếm nâng cao
                </button>
            </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>

    <?= $this->render('@app/modules/quanly/views/common/_advanced_search_modal', [
        'storageKey' => 'du_an_search_visible_fields',
        'modelFormName' => 'DuAnSearch',
        'defaultFields' => ['ma', 'ten', 'phuongxa_id'],
        'rangeFieldMap' => [
            'soho_anhhuong_from' => 'soho_anhhuong', 'soho_anhhuong_to' => 'soho_anhhuong',
            'nhucau_canho_from' => 'nhucau_canho', 'nhucau_canho_to' => 'nhucau_canho',
            'nhucau_nendat_from' => 'nhucau_nendat', 'nhucau_nendat_to' => 'nhucau_nendat',
            'tyle_hoanthanh_from' => 'tyle_hoanthanh', 'tyle_hoanthanh_to' => 'tyle_hoanthanh',
            'ngay_khoicong_from' => 'ngay_khoicong', 'ngay_khoicong_to' => 'ngay_khoicong',
            'ngay_hoanthanh_from' => 'ngay_hoanthanh', 'ngay_hoanthanh_to' => 'ngay_hoanthanh',
        ],
        'groups' => [
            [
                'title' => 'Tìm kiếm cơ bản',
                'icon' => 'fa fa-city',
                'color' => 'text-primary',
                'fields' => [
                    ['key' => 'ma', 'label' => 'Mã dự án', 'default' => true],
                    ['key' => 'ten', 'label' => 'Tên dự án / Khu TĐC', 'default' => true],
                    ['key' => 'phuongxa_id', 'label' => 'Phường/Xã', 'default' => true],
                ],
            ],
            [
                'title' => 'Tìm kiếm nâng cao',
                'icon' => 'fa fa-sliders-h',
                'color' => 'text-info',
                'fields' => [
                    ['key' => 'chudautu', 'label' => 'Chủ đầu tư'],
                    ['key' => 'loai', 'label' => 'Loại (Căn hộ/Nền đất)'],
                    ['key' => 'ten_cc_tdc', 'label' => 'Tên chung cư TĐC'],
                    ['key' => 'block', 'label' => 'Block/Lô/Khối'],
                    ['key' => 'so_nha', 'label' => 'Số nhà'],
                    ['key' => 'ten_duong', 'label' => 'Tên đường'],
                    ['key' => 'diachi', 'label' => 'Địa chỉ dự án'],
                    ['key' => 'ten_px_cu', 'label' => 'Phường/Xã cũ'],
                    ['key' => 'ten_qh_cu', 'label' => 'Quận/Huyện cũ'],
                    ['key' => 'ten_tp_cu', 'label' => 'Thành phố cũ'],
                    ['key' => 'trangthai_id', 'label' => 'Trạng thái dự án'],
                    ['key' => 'so_qd_phaply', 'label' => 'Số QĐ pháp lý'],
                    ['key' => 'tien_do', 'label' => 'Tiến độ'],
                    ['key' => 'trong_diem', 'label' => 'Dự án trọng điểm'],
                    ['key' => 'tyle_hoanthanh', 'label' => 'Tỷ lệ hoàn thành % (Từ - Đến)'],
                    ['key' => 'soho_anhhuong', 'label' => 'Số hộ bị giải tỏa (Từ - Đến)'],
                    ['key' => 'nhucau_canho', 'label' => 'Nhu cầu căn hộ (Từ - Đến)'],
                    ['key' => 'nhucau_nendat', 'label' => 'Nhu cầu nền đất (Từ - Đến)'],
                    ['key' => 'ngay_khoicong', 'label' => 'Ngày khởi công (Từ - Đến)'],
                    ['key' => 'ngay_hoanthanh', 'label' => 'Ngày hoàn thành (Từ - Đến)'],
                    ['key' => 'ghichu', 'label' => 'Ghi chú'],
                ],
            ],
        ],
    ]) ?>

    <div id="ajaxCrudDatatable">
        <?php $fullExportMenu = ExportMenu::widget([
            'dataProvider' => $dataProvider,
            'columns' => $searchModel->getExportColumns(),
            'target' => ExportMenu::TARGET_BLANK,
            'pjaxContainerId' => 'kv-pjax-container',
            'exportContainer' => [
                'class' => 'btn-group me-2'
            ],
            'exportConfig' => [
                ExportMenu::FORMAT_TEXT => false,
                ExportMenu::FORMAT_HTML => false,
                ExportMenu::FORMAT_EXCEL => false,
                ExportMenu::FORMAT_PDF => false,
            ],
            'columnSelectorOptions' => [
                'class' => 'btn btn-outline-info',
                'label' => 'Chọn cột',
            ],
            'columnSelectorMenuOptions' => [
                'header' => 'Chọn tất cả',
            ],
            'dropdownOptions' => [
                'label' => 'XUẤT FILE',
                'itemsBefore' => [
                    '<div class="dropdown-header">Xuất tất cả dữ liệu</div>',
                ],
            ],
        ]) ?>
        <?=GridView::widget([
            'id'=>'crud-datatable',
            'dataProvider' => $dataProvider,
            //'filterModel' => $searchModel,
            'pjax'=>true,
            'columns' => require(__DIR__.'/_columns.php'),
            'export' => false,
           'toolbar'=> [
                $fullExportMenu,
                AuthService::canRoute('create') ? ['content'=>
                    Html::a('Thêm mới', ['create'], ['data-pjax'=>0,'title'=> 'Thêm mới','class'=>'btn btn-success'])
                ] : '',
            ],        
            'striped' => true,
            'condensed' => true,
            'responsive' => false,
            'summary' => 'Từ {begin} đến {end} trên tổng {totalCount} Dự án',
            'emptyText' => '<div class="text-center text-muted">Không tìm thấy dữ liệu!</div>',
            'panelPrefix' => ' ',
            'panel' => [
                'type' => 'block block-themed',
                'headingOptions' => ['class' => 'block-header bg-primary-dark d-block'],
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
<?php Modal::begin([
    "id"=>"ajaxCrudModal",
    "size" => Modal::SIZE_LARGE,
    "footerOptions" => ["class" => "d-block"],
    "footer"=>"",// always need it for jquery plugin
])?>
<?php Modal::end(); ?>
