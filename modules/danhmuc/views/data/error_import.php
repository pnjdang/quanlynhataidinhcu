<?php

use kartik\file\FileInput;
use kartik\form\ActiveForm;
use app\widgets\crud\CrudAsset;
use yii\helpers\Html;
use hcmgis\contrib\grid2\GridView;
use kartik\export\ExportMenu;
use yii\helpers\Url;

$requestedAction = Yii::$app->requestedAction;
$this->title = implode(' ', [$const['label'][$requestedAction->id]]);
$this->params['breadcrumbs'][] = $this->title;
CrudAsset::register($this);
$this->registerJs("
    $('#delete-all-button').on('click', function() {
        if (confirm('Bạn có chắc muốn xóa toàn bộ dữ liệu không?')) {
            $.ajax({
                url: '" . \yii\helpers\Url::to(['/danhmuc/data/delete-all']) . "',
                type: 'POST',
                data: {
                    _csrf: yii.getCsrfToken()
                },
                success: function(response) {
                    if (response.success) {
                        $.pjax.reload({container: '#crud-datatable-pjax'});
                    } else {
                        alert('Đã xảy ra lỗi khi xóa dữ liệu.');
                    }
                },
                error: function() {
                    alert('Không thể kết nối với máy chủ.');
                }
            });
        }
    });
");
?>
<?php if (!empty($dataProvider)): ?>
    <div class="block block-themed">
        <div class="row">
            <div class="col-lg-12">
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
                    'columnSelectorOptions' => ['class' => 'btn btn-outline-info', 'label' => 'Chọn cột'],
                    'dropdownOptions' => [
                        'label' => 'XUẤT FILE',
                        'itemsBefore' => [
                            '<div class="dropdown-header">Xuất tất cả dữ liệu</div>',
                        ],
                    ],
                ]) ?>
                <?= GridView::widget([
                    'id' => 'crud-datatable',
                    'tableOptions' => [
                        'class' => 'table table-striped',
                    ],
                    'options' => [
                        'class' => 'table-responsive',
                    ],
                    'dataProvider' => $dataProvider,
                    'pjax' => true,
                    'toolbar' => [
                        $fullExportMenu,
                        [
                            'content' =>
                            Html::button('<i class="fa fa-trash"></i> Xóa tất cả', [
                                'class' => 'btn btn-danger',
                                'id' => 'delete-all-button',
                            ]) . ' ' .
                                Html::a('<i class="fa fa-refresh"></i> Tải lại', [''], [
                                    'class' => 'btn btn-primary',
                                    'title' => 'Tải lại',
                                ]),
                            'options' => ['class' => 'btn-group me-2'],
                        ],
                    ],

                    'columns' => [
                        [
                            'class' => 'kartik\grid\SerialColumn',
                            'width' => '50px',
                        ],
                        [
                            'class' => '\kartik\grid\DataColumn',
                            'attribute' => 'url',
                            'label' => 'Đường dẫn tệp tin',
                        ],
                        [
                            'class' => '\kartik\grid\DataColumn',
                            'attribute' => 'trang_thai',
                            'label' => 'Trạng thái',
                            'value' => function ($model) {
                                return ($model->trang_thai) ? 'Thành công' : 'Thất bại';
                            },
                        ],
                        [
                            'class' => '\kartik\grid\DataColumn',
                            'attribute' => 'record',
                            'label' => 'Số lượng dòng',
                        ],
                        [
                            'class' => '\kartik\grid\DataColumn',
                            'attribute' => 'created_at',
                            'label' => 'Ngày tải lên',
                            'value' => function ($model) {
                                return Yii::$app->formatter->asDate($model->created_at, 'php:d/m/Y');
                            },
                        ],
                        [
                            'class' => '\kartik\grid\DataColumn',
                            'attribute' => 'error_file',
                            'label' => 'Mô tả',
                            'format' => 'raw',
                            'value' => function ($model) {
                                $errors = json_decode($model->error_file, true);
                                if (!is_array($errors)) {
                                    return null;
                                }
                                $output = '';
                                foreach ($errors as $index => $error) {
                                    $output .= ($index + 1) . '. ' . Html::encode($error) . '<br>';
                                }
                                return $output;
                            },
                        ],

                    ],
                    'export' => false,
                    'responsiveWrap' => false,
                    'striped' => true,
                    'condensed' => true,
                    'responsive' => true,
                    'panelPrefix' => 'block ',
                    'panel' => [
                        'type' => ' block-themed',
                        'headingOptions' => ['class' => 'block-header d-block'],
                        'heading' => '<i class="fa fa-list"></i> Quản lý dữ liệu bị lỗi nhập liệu',
                        'footerOptions' => ['class' => 'ps-4 pb-3']
                    ],
                    'pager' => [
                        'firstPageLabel' => '<i class="fa fa-sm fa-angles-left"></i> ',
                        'lastPageLabel' => '<i class="fa fa-sm fa-angles-right"></i> ',
                        'maxButtonCount' => 5,
                    ]
                ]) ?>
            </div>
        </div>
    </div>
<?php endif; ?>