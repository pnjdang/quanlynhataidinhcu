<?php

use app\modules\services\AuthService;
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap5\Modal;
use app\widgets\crud\CrudAsset;
use app\widgets\export\ExportMenu;
use app\widgets\gridview\GridView; // Giữ nguyên dòng này
use kartik\select2\Select2; // Thay thế hcmgis\contrib\select2\Select2 bằng kartik\select2\Select2
use kartik\form\ActiveForm;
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

// Get the list of progress statuses
$tiendoList = ArrayHelper::map(DmTiendobotri::find()->all(), 'id', 'ten');
$phuongxaList = ArrayHelper::map(DanhmucServices::getDanhmuc()['phuongxa'], 'id', 'ten');

?>
<div class="nen-dat-index block">
    <div class="block block-themed">
        <div class="block-header bg-primary-dark">
            <h3 class="block-title">
                <i class="fa fa-search me-2"></i> Tìm kiếm
            </h3>
        </div>
        <div class="block-content">
            <?php $form = ActiveForm::begin([
                'action' => ['index'],
                'method' => 'get',
                'options' => [
                    'data-pjax' => 1
                ],
            ]); ?>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <?= $form->field($searchModel, 'khu_tdc_name')->textInput(['placeholder' => 'Tên khu hạ tầng kỹ thuật...'])->label('Khu hạ tầng kỹ thuật') ?>
                </div>

                 <div class="col-md-3 mb-3">
                    <?= $form->field($searchModel, 'nendat_ma_dinhdanh')->textInput(['placeholder' => 'Mã định danh...'])->label('Mã định danh') ?>  
                </div>

                <div class="col-md-3 mb-3">
                    <?= $form->field($searchModel, 'sohieu_can')->textInput(['placeholder' => 'Mã nền đất...'])->label('Mã nền đất') ?>
                </div>

                <div class="col-md-3 mb-3">
                    <?= $form->field($searchModel, 'phuongxa_id')->widget(Select2::class, [
                        'data' => $phuongxaList,
                        'options' => ['placeholder' => '-- Chọn phường/xã --'],
                        'pluginOptions' => [
                            'allowClear' => true,
                        ],
                    ])->label('Phường/Xã') ?>
                </div>

                <div class="col-md-3 mb-3">
                    <?= $form->field($searchModel, 'tiendo_id')->widget(Select2::class, [
                        'data' => $tiendoList,
                        'options' => ['placeholder' => '-- Chọn tiến độ --'],
                        'pluginOptions' => [
                            'allowClear' => true,
                        ],
                    ])->label('Tiến độ bố trí') ?>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="form-group">
                        <label class="form-label d-block">Diện tích (m²)</label>
                        <div class="input-group">
                            <?= Html::activeTextInput($searchModel, 'dientich_from', ['class' => 'form-control', 'type' => 'number', 'placeholder' => 'Từ']) ?>
                            <span class="input-group-text">-</span>
                            <?= Html::activeTextInput($searchModel, 'dientich_to', ['class' => 'form-control', 'type' => 'number', 'placeholder' => 'Đến']) ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <?= $form->field($searchModel, 'trangthai_dacbiet')->widget(Select2::class, [
                        'data' => [
                            1 => 'Có',
                            0 => 'Không',
                        ],
                        'options' => ['placeholder' => '-- Chọn trường hợp --'],
                        'pluginOptions' => [
                            'allowClear' => true,
                        ],
                    ])->label('Trường hợp đặc biệt') ?>
                </div>
                
                <div class="col-md-12 pb-3">
                    <?= Html::submitButton('<i class="fa fa-search"></i> Tìm kiếm', ['class' => 'btn btn-primary btn-sm']) ?>
                    <?= Html::a('<i class="fa fa-sync"></i> Làm mới', ['index'], ['class' => 'btn btn-secondary btn-sm']) ?>
                </div>
            </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>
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
                ['content'=>
                    Html::a('Thêm mới', ['create'], ['data-pjax'=>0,'title'=> 'Thêm mới','class'=>'btn btn-success'])
                ],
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
<?php Modal::begin([
    "id"=>"ajaxCrudModal",
    "size" => Modal::SIZE_LARGE,
    "footerOptions" => ["class" => "d-block"],
    "footer"=>"",// always need it for jquery plugin
])?>
<?php Modal::end(); ?>
