<?php

use kartik\file\FileInput;
use kartik\form\ActiveForm;
use app\widgets\crud\CrudAsset;
use yii\helpers\Html;
use hcmgis\contrib\grid2\GridView;
use kartik\export\ExportMenu;
use yii\bootstrap5\Modal;
use yii\helpers\Url;

$requestedAction = Yii::$app->requestedAction;
$this->title = implode(' ', [$const['label'][$requestedAction->id]]);
$this->params['breadcrumbs'][] = $this->title;
CrudAsset::register($this);
?>

<div class="block block-themed">
    <div class="block-header">
        <h3 class="block-title">Nhập dữ liệu hàng loạt: <?= $table ?></h3>
    </div>
    <div class="block-content">
        <?php $form = ActiveForm::begin([
            'options' => ['enctype' => 'multipart/form-data']
        ]) ?>

        <div class="row">

            <div class="col-lg-12">
                <?php if (Yii::$app->session->hasFlash('uploadSuccess')) : ?>
                    <div class="alert alert-success alert-dismissible" role="alert">
                        <p class="mb-0"><?= Yii::$app->session->getFlash('uploadSuccess') ?></p>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if (Yii::$app->session->hasFlash('uploadError')) : ?>
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <p class="mb-0"><?= Yii::$app->session->getFlash('uploadError') ?></p>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="row">
            <h4 class="block-title">Hướng dẫn sử dụng</h4>
            <span>1. Tải file excel mẫu của lớp dữ liệu <br>
                2. Nhập đầy đủ nội dung dựa theo thông tin bảng dữ liệu bên dưới <br>
                3. Chọn "Nhập dữ liệu" để tải lên file excel đã nhập</span>
        </div>
        <div class="col-lg-3 pb-2 pt-2">
            <a class="btn btn-outline-success" href="<?= Yii::$app->homeUrl ?>danhmuc/data/template?table=<?= urlencode($table) ?>">
                <i class="fa fa-download"></i> Tải file mẫu
            </a>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <?= $form->field($excelTemp, 'fileupload', ['enableClientValidation' => false])->widget(FileInput::class, [
                    'pluginOptions' => [
                        'showPreview' => false,
                        'showCaption' => true,

                        'showUpload' => true,
                        'uploadLabel' => 'Gửi',
                        'uploadClass' => 'btn btn-success',

                        'showCancel' => false,
                        'browseLabel' =>  'Nhập dữ liệu',
                        'caption' =>  'Nhập dữ liệu',

                        'showRemove' => true,
                        'removeLabel' => 'Xóa',
                        'removeClass' => 'btn btn-danger',
                    ]
                ])->label('Tệp tin') ?>
            </div>
            <div class="col-lg-12">
                <div id="link-input" class="mb-4">
                    <label for="folderName">Đường dẫn trên hệ thống</label>
                    <input type="text" id="folderName" name="folderName" class="form-control" value="<?= htmlspecialchars($table, ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
            </div>
        </div>
        <?php ActiveForm::end() ?>
    </div>
</div>
<?php if (!empty($tableData)): ?>
    <div class="block block-themed">
        <div class="block-header">
            <h3 class="block-title">Thông tin bảng dữ liệu: <?= $table ?></h3>
        </div>
        <div class="block" style="padding: 20px">
            <div class="row">
                <div class="col-lg-12">
                    <table class="table table-bordered table-striped table-sm">
                        <thead>
                            <tr>
                                <th>Trường dữ liệu</th>
                                <th>Kiểu dữ liệu</th>
                                <th class="text-center">Bắt buộc</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tableData as $column): ?>
                                <tr>
                                    <td><?= Html::encode($column->name) ?></td>
                                    <td>
                                        <?php
                                        if ($column->dbType == 'geometry') {
                                            echo 'Kiểu dữ liệu không gian';
                                        } elseif ($column->type == 'integer') {
                                            echo 'Số';
                                        } elseif ($column->type == 'string' || $column->type == 'text') {
                                            echo 'Chuỗi';
                                        } elseif ($column->type == 'date') {
                                            echo 'Thời gian';
                                        } else {
                                            echo Html::encode($column->type);
                                        }
                                        ?>
                                    </td>
                                    <td class="text-center">
                                        <?= $column->allowNull ? '<span class="text-danger"><i class="far fa-circle-xmark"></i></span>' : '<span class="text-success"><i class="fa fa-check"></i></span>' ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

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
                            Html::a(
                                '<i class="far fa-circle-xmark"></i> Tất cả lịch sử lỗi',
                                ['error-import'],
                                ['title' => 'Tất cả lịch sử lỗi', 'data-pjax' => 0, 'class' => 'btn btn-primary']
                            )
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
                            'class' => 'kartik\grid\ActionColumn',
                            'dropdown' => false,
                            'vAlign' => 'middle',
                            'width' => '180px',
                            'urlCreator' => function ($action, $model, $key, $index) {
                                return Url::to([$action, 'id' => $key]);
                            },
                            'template' => '<div class="btn-group btn-group-sm" role="group">{view} {error-data} {delete}</div>',
                            'buttons' => [
                                'view' => function ($url, $model, $key) {
                                    return Html::a(
                                        '<span class="fa fa-file-excel"></span>',
                                        $url,
                                        ['class' => 'btn btn-success btn-sm action-button', 'data-pjax' => 0, 'title' => 'Xem danh sách']
                                    );
                                },
                                'error-data' => function ($url, $model, $key) {
                                    if ($model->trang_thai || $model->error_file) {
                                        return null;
                                    }
                                    return Html::a(
                                        '<span class="far fa-circle-xmark"></span>',
                                        $url,
                                        ['class' => 'btn btn-warning btn-sm action-button', 'data-pjax' => 0, 'title' => 'Xem chi tiết lỗi dữ liệu']
                                    );
                                },
                                'delete' => function ($url, $model, $key) {
                                    return Html::a('<span class="fa fa-trash"></span>', $url, ['class' => 'btn btn-danger btn-sm action-button', 'role' => 'modal-remote', 'title' => 'Xóa']);
                                },
                            ],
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
                        'heading' => '<i class="fa fa-list"></i> Lịch sử nhập dữ liệu',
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
<?php Modal::begin([
    "id" => "ajaxCrudModal",
    "size" => Modal::SIZE_LARGE,
    "footer" => "",
]) ?>
<?php Modal::end(); ?>