<?php

use app\services\UtilityService;
use yii\data\ArrayDataProvider;
use yii\helpers\Html;
use kartik\grid\GridView;

$this->title = 'Chi tiết đợt đăng ký đầu tư công';
$this->params['breadcrumbs'][] = ['label' => 'Danh sách đợt đăng ký đầu tư công', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

// Lấy dữ liệu thống kê
$nhucauCanho = (float)($model->nhucau_canho ?: ($model->duanDtc->nhucau_canho ?? 0));
$nhucauNendat = (float)($model->nhucau_nendat ?: ($model->duanDtc->nhucau_nendat ?? 0));
$phucvuCanho = (int)$model->canho_phucvu;
$phucvuNendat = (int)$model->nendat_phucvu;

$canhoDachon = (int)(new \yii\db\Query())
    ->from('resettlement_process')
    ->where(['dot_id' => $model->id, 'status' => 'awaitingApproval'])
    ->andWhere(['is not', 'canho_id', null])
    ->count();

$nendatDachon = (int)(new \yii\db\Query())
    ->from('resettlement_process')
    ->where(['dot_id' => $model->id, 'status' => 'awaitingApproval'])
    ->andWhere(['is not', 'nendat_id', null])
    ->count();

$canhoChuachon = max(0, $phucvuCanho - $canhoDachon);
$nendatChuachon = max(0, $phucvuNendat - $nendatDachon);
?>

<div class="duan-dtc-view">
    <div class="row mb-4">
        <!-- Thông tin chung -->
        <div class="col-md-6 mb-3 mb-md-0">
            <div class="block block-themed h-100 mb-0">
                <div class="block-header bg-primary">
                    <h3 class="block-title"><i class="fa fa-info-circle me-1"></i> Thông tin chung</h3>
                </div>
                <div class="block-content">
                    <table class="table table-borderless table-striped table-vcenter">
                        <tbody>
                            <tr>
                                <th style="width: 35%;">Tên đợt</th>
                                <td class="fw-semibold text-primary"><?= Html::encode($model->ten) ?></td>
                            </tr>
                            <tr>
                                <th>Thời hạn</th>
                                <td><?= Yii::$app->formatter->asDate($model->thoihan, 'php:d/m/Y') ?></td>
                            </tr>
                            <!-- Hiển thị các file đính kèm nếu có và cho phép tải về trong bảng sys_files -->
                            <tr>
                                <th>File đính kèm</th>
                                <td>
                                    <?php
                                    $files = (new \yii\db\Query())->select(['id', 'file_name', 'file_path'])->from('sys_files')->where(['object_id' => $model->id])->all();
                                    if (!empty($files)) {
                                        echo '<ul class="list-group list-group-flush mb-0">';
                                        foreach ($files as $file) {
                                            ?>
                                            <li class="list-group-item px-0 py-1" id="file-item-<?= $file['id'] ?>">
                                                <a href="<?= \yii\helpers\Url::to(['download-file', 'id' => $file['id']]) ?>" target="_blank" class="text-decoration-none">
                                                    <i class="fa fa-paperclip me-1"></i> <?= Html::encode($file['file_name']) ?>
                                                </a>
                                            </li>
                                            <?php
                                        }
                                        echo '</ul>';
                                    } else {
                                        echo '<span class="text-muted">Không có file đính kèm</span>';
                                    }
                                    ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Thông tin dự án -->
        <div class="col-md-6">
            <div class="block block-themed h-100 mb-0">
                <div class="block-header bg-info">
                    <h3 class="block-title"><i class="fa fa-building me-1"></i> Thông tin dự án</h3>
                </div>
                <div class="block-content">
                    <table class="table table-borderless table-striped table-vcenter">
                        <tbody>
                            <tr>
                                <th style="width: 35%;">Tên dự án</th>
                                <td class="fw-semibold"><?= $model->duanDtc ? Html::encode($model->duanDtc->ten) : '' ?></td>
                            </tr>
                            <tr>
                                <th>Mã dự án</th>
                                <td><?= $model->duanDtc ? Html::encode($model->duanDtc->ma) : '' ?></td>
                            </tr>
                            <tr>
                                <th>Chủ đầu tư</th>
                                <td><?= $model->duanDtc ? Html::encode($model->duanDtc->chudautu) : '' ?></td>
                            </tr>
                            <tr>
                                <th>Quyết định pháp lý</th>
                                <td><?= $model->duanDtc ? Html::encode($model->duanDtc->so_qd_phaply) : '' ?></td>
                            </tr>
                            <tr>
                                <th>Số hộ ảnh hưởng</th>
                                <td><?= $model->duanDtc ? Html::encode($model->duanDtc->soho_anhhuong) : '0' ?> hộ</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Thống kê Tái định cư -->
    <div class="block block-themed mb-4">
        <div class="block-header bg-success">
            <h3 class="block-title"><i class="fa fa-chart-pie me-1"></i> Thống kê số liệu phân bổ & đã chọn</h3>
        </div>
        <div class="block-content block-content-full">
            <div class="row text-center">
                <div class="col-md-6 border-end">
                    <h5 class="mb-3 text-primary"><i class="fa fa-building me-1"></i> CĂN HỘ</h5>
                    <div class="row">
                        <div class="col-6 col-sm-3 mb-3">
                            <div class="fs-sm fw-bold text-muted text-uppercase mb-1">Nhu cầu hiện hữu</div>
                            <div class="fs-4 text-dark"><?= Yii::$app->formatter->asDecimal($nhucauCanho, 0) ?></div>
                        </div>
                        <div class="col-6 col-sm-3 mb-3">
                            <div class="fs-sm fw-bold text-muted text-uppercase mb-1">Phân bổ</div>
                            <div class="fs-4 text-info"><?= Yii::$app->formatter->asDecimal($phucvuCanho, 0) ?></div>
                        </div>
                        <div class="col-6 col-sm-3 mb-3">
                            <div class="fs-sm fw-bold text-muted text-uppercase mb-1">Đã chọn</div>
                            <div class="fs-4 text-success"><?= Yii::$app->formatter->asDecimal($canhoDachon, 0) ?></div>
                        </div>
                        <div class="col-6 col-sm-3 mb-3">
                            <div class="fs-sm fw-bold text-muted text-uppercase mb-1">Chưa chọn</div>
                            <div class="fs-4 text-danger"><?= Yii::$app->formatter->asDecimal($canhoChuachon, 0) ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <h5 class="mb-3 text-success"><i class="fa fa-map me-1"></i> NỀN ĐẤT</h5>
                    <div class="row">
                        <div class="col-6 col-sm-3 mb-3">
                            <div class="fs-sm fw-bold text-muted text-uppercase mb-1">Nhu cầu hiện hữu</div>
                            <div class="fs-4 text-dark"><?= Yii::$app->formatter->asDecimal($nhucauNendat, 0) ?></div>
                        </div>
                        <div class="col-6 col-sm-3 mb-3">
                            <div class="fs-sm fw-bold text-muted text-uppercase mb-1">Phân bổ</div>
                            <div class="fs-4 text-info"><?= Yii::$app->formatter->asDecimal($phucvuNendat, 0) ?></div>
                        </div>
                        <div class="col-6 col-sm-3 mb-3">
                            <div class="fs-sm fw-bold text-muted text-uppercase mb-1">Đã chọn</div>
                            <div class="fs-4 text-success"><?= Yii::$app->formatter->asDecimal($nendatDachon, 0) ?></div>
                        </div>
                        <div class="col-6 col-sm-3 mb-3">
                            <div class="fs-sm fw-bold text-muted text-uppercase mb-1">Chưa chọn</div>
                            <div class="fs-4 text-danger"><?= Yii::$app->formatter->asDecimal($nendatChuachon, 0) ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Danh sách công dân -->
    <div class="mb-4">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'columns' => [
                ['class' => 'kartik\grid\SerialColumn'],
                [
                    'label' => 'Mã định danh',
                    'value' => function ($hoDan) use ($model) {
                        $process = (new \yii\db\Query())->select('process_id')->from('resettlement_process')->where(['ho_dan_id' => $hoDan->id, 'dot_id' => $model->id])->scalar();
                        return $process ?: '-';
                    },
                    'contentOptions' => ['class' => 'fw-bold text-primary text-center align-middle'],
                    'headerOptions' => ['class' => 'text-center align-middle'],
                ],
                [
                    'attribute' => 'ten',
                ],
                [
                    'attribute' => 'cccd',
                ],
                [
                    'attribute' => 'diachi_giaitoa',
                ],
                [
                    'attribute' => 'tong_dt_thuhoi',
                ],
                [
                    'attribute' => 'tieuchuan_tdc',
                ],
                [
                    'class' => 'kartik\grid\ActionColumn',
                    'header' => 'Hành động',
                    'template' => '{view}',
                    'width' => '100px',
                    'buttons' => [
                        'view' => function ($url, $hodanModel, $key) {
                            return Html::a('<span class="fa fa-eye"></span>', ['/quanly/ho-dan/view', 'id' => $hodanModel->id], ['class' => 'btn btn-info btn-sm action-button', 'title' => 'Xem chi tiết', 'data-pjax' => 0]);
                        },
                    ],
                ],
            ],
            'striped' => true,
            'condensed' => true,
            'responsive' => false,
            'toolbar' => [
                [
                    'content' => ''
                ],
            ],
            'panelPrefix' => 'block ',
            'panel' => [
                'type' => ' block-themed',
                'headingOptions' => ['class' => 'block-header d-block'],
                'headingTitleTag' => 'div',
                'titleOptions' => ['class' => 'w-100 d-flex justify-content-between align-items-center m-0'],
                'heading' => '<div class="block-title"><i class="fa fa-users me-1"></i> ' . 'Danh sách hộ dân đủ điều kiện tái định cư</div>' .
                             '<div class="block-options">' . Html::a('<i class="fa fa-plus me-1"></i> Thêm hộ dân', ['select-hodan', 'id' => $model->id], ['class' => 'btn btn-success btn-sm', 'data-pjax' => 0]) . '</div>',
                'footerOptions' => ['class' => 'ps-4 pb-3']
            ]
        ]) ?>
    </div>

    <!-- Back Button -->
    <div class="row pb-4">
        <div class="col-lg-12">
            <?= Html::a("<i class='fa fa-angle-left me-1'></i> Quay lại", "javascript:window.history.back()", [
                'class' => 'btn btn-secondary'
            ]) ?>
        </div>
    </div>
</div>