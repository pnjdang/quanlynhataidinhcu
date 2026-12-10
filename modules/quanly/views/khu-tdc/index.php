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
/* @var $searchModel app\modules\quanly\models\KhuTdcSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = (isset($const['title'])) ? $const['title'] : 'Khu hạ tầng kỹ thuật';
$this->params['breadcrumbs'][] = $this->title;

CrudAsset::register($this);

$danhmuc = isset($danhmuc) ? $danhmuc : DanhmucServices::getDanhmuc();
$phuongxaList = ArrayHelper::map($danhmuc['phuongxa'] ?? [], 'id', 'ten');
$nguonvonList = ArrayHelper::map($danhmuc['nguonvon'] ?? [], 'id', 'ten');
$duanList = ArrayHelper::map(\app\modules\quanly\models\DuAn::find()->where(['status' => 1])->orderBy(['ten' => SORT_ASC])->all(), 'id', 'ten');
?>
<div class="khu-tdc-index">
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
                    'id' => 'khu-tdc-search-form',
                ],
            ]); ?>

            <!-- CARD 1: TÌM KIẾM CƠ BẢN -->
            <div class="card mb-3 search-card-block border-top border-3 border-primary shadow-sm">
                <div class="card-header bg-light py-2">
                    <h6 class="card-title m-0 fw-bold text-primary">
                        <i class="fa fa-map-marked-alt me-1"></i> Tìm kiếm cơ bản
                    </h6>
                </div>
                <div class="card-body pb-0 pt-3">
                    <div class="row">
                        <div class="col-md-3 mb-3 search-field-col" data-field-key="ma_dinhdanh">
                            <?= $form->field($searchModel, 'ma_dinhdanh')->textInput(['placeholder' => 'Mã định danh/Số hiệu...'])->label('Mã định danh') ?>
                        </div>
                        <div class="col-md-6 mb-3 search-field-col" data-field-key="ten_khu">
                            <?= $form->field($searchModel, 'ten_khu')->textInput(['placeholder' => 'Tên khu hạ tầng kỹ thuật...'])->label('Tên khu') ?>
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
                        <div class="col-md-4 mb-3 search-field-col d-none" data-field-key="duan_id">
                            <?= $form->field($searchModel, 'duan_id')->widget(\kartik\select2\Select2::class, [
                                'data' => $duanList,
                                'options' => ['placeholder' => '-- Chọn Dự án / Khu TĐC --'],
                                'pluginOptions' => ['allowClear' => true],
                            ])->label('Dự án / Khu TĐC') ?>
                        </div>
                        <div class="col-md-4 mb-3 search-field-col d-none" data-field-key="nguonvon_id">
                            <?= $form->field($searchModel, 'nguonvon_id')->widget(\kartik\select2\Select2::class, [
                                'data' => $nguonvonList,
                                'options' => ['placeholder' => '-- Chọn nguồn vốn --'],
                                'pluginOptions' => ['allowClear' => true],
                            ])->label('Nguồn vốn hình thành') ?>
                        </div>
                        <div class="col-md-4 mb-3 search-field-col d-none" data-field-key="donvi_quanly">
                            <?= $form->field($searchModel, 'donvi_quanly')->textInput(['placeholder' => 'Đơn vị quản lý...'])->label('Đơn vị quản lý') ?>
                        </div>
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="block">
                            <?= $form->field($searchModel, 'block')->textInput(['placeholder' => 'Block / Lô / Khối...'])->label('Block / Lô / Khối') ?>
                        </div>
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="so_nha">
                            <?= $form->field($searchModel, 'so_nha')->textInput(['placeholder' => 'Số nhà...'])->label('Số nhà') ?>
                        </div>
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="ten_duong">
                            <?= $form->field($searchModel, 'ten_duong')->textInput(['placeholder' => 'Tên đường...'])->label('Tên đường') ?>
                        </div>
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="diachi">
                            <?= $form->field($searchModel, 'diachi')->textInput(['placeholder' => 'Địa chỉ...'])->label('Địa chỉ') ?>
                        </div>
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="ten_px_cu">
                            <?= $form->field($searchModel, 'ten_px_cu')->textInput(['placeholder' => 'Phường/Xã cũ...'])->label('Phường/Xã cũ') ?>
                        </div>
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="ten_qh_cu">
                            <?= $form->field($searchModel, 'ten_qh_cu')->textInput(['placeholder' => 'Quận/Huyện cũ...'])->label('Quận/Huyện cũ') ?>
                        </div>
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="ten_tp_cu">
                            <?= $form->field($searchModel, 'ten_tp_cu')->textInput(['placeholder' => 'Thành phố cũ...'])->label('Thành phố cũ') ?>
                        </div>
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="quan_cu">
                            <?= $form->field($searchModel, 'quan_cu')->textInput(['placeholder' => 'Quận cũ...'])->label('Quận cũ') ?>
                        </div>
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="tongso_can">
                            <label class="control-label fw-bold small mb-2">Tổng số nền đất</label>
                            <div class="input-group">
                                <?= Html::activeTextInput($searchModel, 'tongso_can_from', ['class' => 'form-control', 'type' => 'number', 'min' => 0, 'placeholder' => 'Từ']) ?>
                                <span class="input-group-text">-</span>
                                <?= Html::activeTextInput($searchModel, 'tongso_can_to', ['class' => 'form-control', 'type' => 'number', 'min' => 0, 'placeholder' => 'Đến']) ?>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="nam_bangiao">
                            <label class="control-label fw-bold small mb-2">Năm bàn giao</label>
                            <div class="input-group">
                                <?= Html::activeTextInput($searchModel, 'nam_bangiao_from', ['class' => 'form-control', 'type' => 'number', 'placeholder' => 'Từ năm']) ?>
                                <span class="input-group-text">-</span>
                                <?= Html::activeTextInput($searchModel, 'nam_bangiao_to', ['class' => 'form-control', 'type' => 'number', 'placeholder' => 'Đến năm']) ?>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="co_nen_trong">
                            <?= $form->field($searchModel, 'co_nen_trong')->dropDownList(
                                ['1' => 'Còn nền trống (Chưa bố trí)', '0' => 'Hết nền trống'],
                                ['prompt' => '-- Tất cả --', 'class' => 'form-select']
                            )->label('Tình trạng quỹ nền trống') ?>
                        </div>
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="sl_trong">
                            <label class="control-label fw-bold small mb-2">Số lượng trống (tổng hợp)</label>
                            <div class="input-group">
                                <?= Html::activeTextInput($searchModel, 'sl_trong_from', ['class' => 'form-control', 'type' => 'number', 'min' => 0, 'placeholder' => 'Từ']) ?>
                                <span class="input-group-text">-</span>
                                <?= Html::activeTextInput($searchModel, 'sl_trong_to', ['class' => 'form-control', 'type' => 'number', 'min' => 0, 'placeholder' => 'Đến']) ?>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="botri">
                            <label class="control-label fw-bold small mb-2">Số lượng đã bố trí</label>
                            <div class="input-group">
                                <?= Html::activeTextInput($searchModel, 'botri_from', ['class' => 'form-control', 'type' => 'number', 'min' => 0, 'placeholder' => 'Từ']) ?>
                                <span class="input-group-text">-</span>
                                <?= Html::activeTextInput($searchModel, 'botri_to', ['class' => 'form-control', 'type' => 'number', 'min' => 0, 'placeholder' => 'Đến']) ?>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="tong_tdc">
                            <label class="control-label fw-bold small mb-2">Tổng số nền TĐC</label>
                            <div class="input-group">
                                <?= Html::activeTextInput($searchModel, 'tong_tdc_from', ['class' => 'form-control', 'type' => 'number', 'min' => 0, 'placeholder' => 'Từ']) ?>
                                <span class="input-group-text">-</span>
                                <?= Html::activeTextInput($searchModel, 'tong_tdc_to', ['class' => 'form-control', 'type' => 'number', 'min' => 0, 'placeholder' => 'Đến']) ?>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3 search-field-col d-none" data-field-key="tienich">
                            <?= $form->field($searchModel, 'tienich')->textInput(['placeholder' => 'Tiện ích...'])->label('Tiện ích') ?>
                        </div>
                        <div class="col-md-6 mb-3 search-field-col d-none" data-field-key="ghichu">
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
        'storageKey' => 'khu_tdc_search_visible_fields',
        'modelFormName' => 'KhuTdcSearch',
        'defaultFields' => ['ma_dinhdanh', 'ten_khu', 'phuongxa_id'],
        'rangeFieldMap' => [
            'tongso_can_from' => 'tongso_can', 'tongso_can_to' => 'tongso_can',
            'nam_bangiao_from' => 'nam_bangiao', 'nam_bangiao_to' => 'nam_bangiao',
            'sl_trong_from' => 'sl_trong', 'sl_trong_to' => 'sl_trong',
            'botri_from' => 'botri', 'botri_to' => 'botri',
            'tong_tdc_from' => 'tong_tdc', 'tong_tdc_to' => 'tong_tdc',
        ],
        'groups' => [
            [
                'title' => 'Tìm kiếm cơ bản',
                'icon' => 'fa fa-map-marked-alt',
                'color' => 'text-primary',
                'fields' => [
                    ['key' => 'ma_dinhdanh', 'label' => 'Mã định danh', 'default' => true],
                    ['key' => 'ten_khu', 'label' => 'Tên khu HTKT', 'default' => true],
                    ['key' => 'phuongxa_id', 'label' => 'Phường/Xã', 'default' => true],
                ],
            ],
            [
                'title' => 'Tìm kiếm nâng cao',
                'icon' => 'fa fa-sliders-h',
                'color' => 'text-info',
                'fields' => [
                    ['key' => 'duan_id', 'label' => 'Dự án / Khu TĐC'],
                    ['key' => 'nguonvon_id', 'label' => 'Nguồn vốn hình thành'],
                    ['key' => 'donvi_quanly', 'label' => 'Đơn vị quản lý'],
                    ['key' => 'block', 'label' => 'Block / Lô / Khối'],
                    ['key' => 'so_nha', 'label' => 'Số nhà'],
                    ['key' => 'ten_duong', 'label' => 'Tên đường'],
                    ['key' => 'diachi', 'label' => 'Địa chỉ'],
                    ['key' => 'ten_px_cu', 'label' => 'Phường/Xã cũ'],
                    ['key' => 'ten_qh_cu', 'label' => 'Quận/Huyện cũ'],
                    ['key' => 'ten_tp_cu', 'label' => 'Thành phố cũ'],
                    ['key' => 'quan_cu', 'label' => 'Quận cũ'],
                    ['key' => 'tongso_can', 'label' => 'Tổng số nền đất (Từ - Đến)'],
                    ['key' => 'nam_bangiao', 'label' => 'Năm bàn giao (Từ - Đến)'],
                    ['key' => 'co_nen_trong', 'label' => 'Tình trạng quỹ nền trống'],
                    ['key' => 'sl_trong', 'label' => 'Số lượng trống (Từ - Đến)'],
                    ['key' => 'botri', 'label' => 'Số lượng đã bố trí (Từ - Đến)'],
                    ['key' => 'tong_tdc', 'label' => 'Tổng số nền TĐC (Từ - Đến)'],
                    ['key' => 'tienich', 'label' => 'Tiện ích'],
                    ['key' => 'ghichu', 'label' => 'Ghi chú'],
                ],
            ],
        ],
    ]) ?>
</div>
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
                AuthService::canEditKhuTdc() ? ['content'=>
                    Html::a('Thêm mới', ['create'], ['data-pjax'=>0,'title'=> 'Thêm mới','class'=>'btn btn-success'])
                ] : '',
            ],           
            'striped' => true,
            'condensed' => true,
            'responsive' => false,
            'summary' => 'Từ {begin} đến {end} trên tổng {totalCount} Khu hạ tầng kỹ thuật',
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
<?php Modal::begin([
    "id"=>"ajaxCrudModal",
    "size" => Modal::SIZE_LARGE,
    "footerOptions" => ["class" => "d-block"],
    "footer"=>"",// always need it for jquery plugin
])?>
<?php Modal::end(); ?>
