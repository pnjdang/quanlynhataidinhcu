<?php
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap5\Modal;
use app\widgets\crud\CrudAsset;
use app\widgets\export\ExportMenu;
use app\widgets\gridview\GridView;
use kartik\form\ActiveForm;
use yii\helpers\ArrayHelper;
use app\modules\commons\models\Phuongxa;
use yii\web\View;
use app\modules\services\AuthService;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\quanly\models\ChungCuSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = (isset($const['title'])) ? $const['title'] : 'Chung cư';
$this->params['breadcrumbs'][] = $this->title;

CrudAsset::register($this);

?>
<div class="chung-cu-index block">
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
            <?php
                $phuongxaList = ArrayHelper::map($danhmuc['phuongxa'], 'id', 'ten');
                ?>
                <div class="row">
                <div class="col-md-3 mb-3">
                    <?= $form->field($searchModel, 'ma_dinhdanh')->textInput(['placeholder' => 'Mã định danh/Số hiệu...'])->label('Mã định danh') ?>
                </div>

                <div class="col-md-6 mb-3">
                    <?= $form->field($searchModel, 'ten_chungcu')->textInput(['placeholder' => 'Tên chung cư...'])->label('Tên chung cư') ?>
                </div>

                <div class="col-md-3 mb-3">
                    <?= $form->field($searchModel, 'phuongxa_id')->widget(\kartik\select2\Select2::class, [
                        'data' => $phuongxaList,
                        'options' => ['placeholder' => '-- Chọn phường --'],
                        'pluginOptions' => [
                            'allowClear' => true,
                        ],
                    ])->label('Phường/Xã') ?>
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
                    (AuthService::isSoxaydung() && !AuthService::isAdmin()) ? '' :
                    Html::a('Thêm mới chung cư', ['create'],
                    ['data-pjax'=>0,'title'=> 'Thêm mới Chung cư','class'=>'btn btn-success'])
                ],
            ],          
            'striped' => true,
            'condensed' => true,
            'responsive' => false,
            'summary' => 'Từ {begin} đến {end} trên tổng {totalCount} Chung cư',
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
