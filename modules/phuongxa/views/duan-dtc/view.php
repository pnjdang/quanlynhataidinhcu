<?php

use app\services\UtilityService;
use yii\data\ArrayDataProvider;
use yii\helpers\Html;
use kartik\grid\GridView;

$this->title = 'Chi tiết đợt đăng ký đầu tư công';
$this->params['breadcrumbs'][] = ['label' => 'Danh sách đợt đăng ký đầu tư công', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

?>

<div class="block block-themed">
    <div class="block-header bg-primary">
        <h3 class="block-title"><?= Html::encode($this->title) ?></h3>
    </div>

    <div class="block-content">
        <!-- Thông tin chung -->
        <div class="row pb-3">
            <div class="col-lg-12">
                <h4 class="content-heading">Thông tin chung</h4>
                <table class="table table-bordered table-striped">
                    <tbody>
                        <tr>
                            <th>Tên đợt</th>
                            <td><?= Html::encode($model->ten) ?></td>
                        </tr>
                        <tr>
                            <th>Tài liệu đính kèm</th>
                            <td><a href="#"><?= Html::encode($model->tai_lieu) ?></a></td>
                        </tr>
                        <tr>
                            <th>Ngày tạo</th>
                            <td><?= Yii::$app->formatter->asDate($model->created_at, 'php:d/m/Y') ?></td>
                        </tr>
                        <tr>
                            <th>Người tạo</th>
                            <td><?= Html::encode($model->created_by) ?></td>
                        </tr>
                        <tr>
                            <th>Ngày cập nhật</th>
                            <td><?= Yii::$app->formatter->asDate($model->updated_at, 'php:d/m/Y') ?></td>
                        </tr>
                        <tr>
                            <th>Người cập nhật</th>
                            <td><?= Html::encode($model->updated_by) ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Thông tin dự án -->
        <div class="row pb-3">
            <div class="col-lg-12">
                <h4 class="content-heading">Thông tin dự án</h4>
                <table class="table table-bordered table-striped">
                    <tbody>
                        <tr>
                            <th>Tên dự án</th>
                            <td><?= $model->duanDtc ? Html::encode($model->duanDtc->ten) : '' ?></td>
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
                            <td><?= $model->duanDtc ? Html::encode($model->duanDtc->soho_anhhuong) : '' ?></td>
                        </tr>
                        <tr>
                            <th>Nhu cầu căn hộ tái định cư</th>
                            <td><?= $model->duanDtc ? Html::encode($model->duanDtc->nhucau_canho) : '' ?></td>
                        </tr>
                        <tr>
                            <th>Nhu cầu  nền đất tái định cư</th>
                            <td><?= $model->duanDtc ? Html::encode($model->duanDtc->nhucau_nendat) : '' ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Danh sách công dân -->
        <div class="row pb-3">
            <div class="col-lg-12">
                <?= GridView::widget([
                    'dataProvider' => $dataProvider,
                    'columns' => [
                        ['class' => 'kartik\grid\SerialColumn'],
                        [
                            'label' => 'Mã định danh',
                            'value' => function ($hoDan) use ($model) {
                                $process = (new \yii\db\Query())->select('process_id')->from('resettlement_process')->where(['ho_dan_id' => $hoDan->id, 'dot_dangky_id' => $model->id])->scalar();
                                return $process ?: '';
                            },
                            'contentOptions' => ['class' => 'fw-bold text-primary text-center'],
                            'headerOptions' => ['class' => 'text-center'],
                        ],
                        // [
                        //     'attribute' => 'ma_hs',
                        // ],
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
                                'view' => function ($url, $model, $key) {
                                    return Html::a('<span class="fa fa-eye"></span>', ['hodan', 'id' => $model->id], ['class' => 'btn btn-info btn-sm action-button', 'title' => 'Xem chi tiết', 'data-pjax' => 0]);
                                },
                            ],
                        ],
                    ],
                    'striped' => true,
                    'condensed' => true,
                    'responsive' => false,
                    'toolbar' => [
                        [
                            'content' =>
                            Html::a(''
                                // <i class="fa fa-plus"></i> Thêm mới',
                                // ['create'],
                                // [
                                //     'data-pjax' => 0,
                                //     'title' => 'Thêm mới',
                                //     'class' => 'btn btn-success' . (UtilityService::checkMobileAccess() ? ' mt-2' : '')
                                // ]
                            )
                        ],
                    ],
                    'panelPrefix' => 'block ',
                    'panel' => [
                        'type' => ' block-themed',
                        'headingOptions' => ['class' => 'block-header d-block'],
                        'heading' => '<i class="fa fa-list"></i> ' . 'Danh sách hộ dân đủ điều kiện tái định cư',
                        'footerOptions' => ['class' => 'ps-4 pb-3']
                    ]
                ]) ?>
            </div>
        </div>
    </div>

    <!-- Buttons -->
    <div class="block-content">
        <div class="row pb-3">
            <div class="col-lg-12">
                
                <?= Html::a("<i class='fa fa-angle-left'></i> Quay lại", "javascript:window.history.back()", [
                    'class' => 'btn btn-outline-secondary float-right'
                ]) ?>
            </div>
        </div>
    </div>
</div>