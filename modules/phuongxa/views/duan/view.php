<?php

use app\services\UtilityService;
use yii\data\ArrayDataProvider;
use yii\helpers\Html;
use kartik\grid\GridView;

$this->title = 'Chi tiết đợt đăng ký tái định cư';
$this->params['breadcrumbs'][] = ['label' => 'Danh sách đợt đăng ký tái định cư', 'url' => ['index']];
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
                            <td><?= $detail['ten_dot'] ?></td>
                        </tr>
                        <tr>
                            <th>Tài liệu đính kèm</th>
                            <td><a href="#"><?= $detail['tai_lieu'] ?></a></td>
                        </tr>
                        <tr>
                            <th>Ngày tạo</th>
                            <td><?= Yii::$app->formatter->asDate($detail['ngay_tao'], 'php:d/m/Y') ?></td>
                        </tr>
                        <tr>
                            <th>Người tạo</th>
                            <td><?= $detail['nguoi_tao'] ?></td>
                        </tr>
                        <tr>
                            <th>Ngày cập nhật</th>
                            <td><?= Yii::$app->formatter->asDate($detail['ngay_cap_nhat'], 'php:d/m/Y') ?></td>
                        </tr>
                        <tr>
                            <th>Người cập nhật</th>
                            <td><?= $detail['nguoi_cap_nhat'] ?></td>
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
                            <td><?= $detail['ten_du_an'] ?></td>
                        </tr>
                        <tr>
                            <th>Chủ trương đầu tư</th>
                            <td><?= $detail['chu_truong'] ?></td>
                        </tr>
                        <tr>
                            <th>Quyết định phê duyệt</th>
                            <td><?= $detail['qd_phe_duyet'] ?></td>
                        </tr>
                        <tr>
                            <th>Đi qua địa bàn phường/xã</th>
                            <td><?= $detail['dia_ban'] ?></td>
                        </tr>
                        <tr>
                            <th>Tổng nhu cầu tái định cư</th>
                            <td><?= $detail['tong_nhu_cau'] ?></td>
                        </tr>
                        <tr>
                            <th>Nhu cầu tái định cư trên địa bàn</th>
                            <td><?= $detail['nhu_cau_tren_dia_ban'] ?></td>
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
                            'attribute' => 'ho_ten',
                            'label' => 'Họ tên',
                        ],
                        [
                            'attribute' => 'sdt',
                            'label' => 'SĐT',
                        ],
                        [
                            'attribute' => 'email',
                            'label' => 'Email',
                        ],
                        [
                            'attribute' => 'dia_chi',
                            'label' => 'Địa chỉ nhà/đất bị thu hồi',
                        ],
                        [
                            'attribute' => 'dien_tich',
                            'label' => 'Diện tích nhà/đất bị thu hồi',
                        ],
                        [
                            'attribute' => 'nhan_khau',
                            'label' => 'Số lượng nhân khẩu theo hộ',
                        ],
                        [
                            'attribute' => 'gioi_han',
                            'label' => 'Giới hạn diện tích có quyền chọn',
                        ],
                        [
                            'class' => 'kartik\grid\ActionColumn',
                            'header' => 'Hành động',
                            'template' => '{update} {delete}',
                            'width' => '120px',
                            'buttons' => [
                                'update' => function ($url, $model, $key) {
                                    return Html::a('<span class="fa fa-pen"></span>', '#', ['class' => 'btn btn-warning btn-sm action-button', 'data-pjax' => 0, 'title' => 'Cập nhật']);
                                },
                                'delete' => function ($url, $model, $key) {
                                    return Html::a('<span class="fa fa-trash"></span>', '#', ['class' => 'btn btn-danger btn-sm action-button', 'role' => 'modal-remote', 'title' => 'Xóa']);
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
                            Html::a(
                                '<i class="fa fa-plus"></i> Thêm mới',
                                ['create'],
                                [
                                    'data-pjax' => 0,
                                    'title' => 'Thêm mới',
                                    'class' => 'btn btn-success' . (UtilityService::checkMobileAccess() ? ' mt-2' : '')
                                ]
                            )
                        ],
                    ],
                    'panelPrefix' => 'block ',
                    'panel' => [
                        'type' => ' block-themed',
                        'headingOptions' => ['class' => 'block-header d-block'],
                        'heading' => '<i class="fa fa-list"></i> ' .  'Danh sách công dân đủ điều kiện tái định cư',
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
                <?= Html::a("<i class='fa fa-pencil'></i> Cập nhật", "#", [
                    'class' => 'btn btn-warning float-left'
                ]) ?>
                <?= Html::a("<i class='fa fa-angle-left'></i> Quay lại", "javascript:window.history.back()", [
                    'class' => 'btn btn-outline-secondary float-right'
                ]) ?>
            </div>
        </div>
    </div>
</div>