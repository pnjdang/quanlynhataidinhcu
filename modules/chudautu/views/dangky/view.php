<?php

use yii\helpers\Html;
use yii\helpers\Url;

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
                <h4 class="content-heading">Danh sách công dân đủ điều kiện tái định cư</h4>
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Họ tên</th>
                            <th>SĐT</th>
                            <th>Email</th>
                            <th>Địa chỉ nhà/đất bị thu hồi</th>
                            <th>Diện tích nhà/đất bị thu hồi</th>
                            <th>Số lượng nhân khẩu theo hộ</th>
                            <th>Giới hạn diện tích có quyền chọn</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($detail['dan_cu'] as $row): ?>
                            <tr>
                                <td><?= $row['ho_ten'] ?></td>
                                <td><?= $row['sdt'] ?></td>
                                <td><?= $row['email'] ?></td>
                                <td><?= $row['dia_chi'] ?></td>
                                <td><?= $row['dien_tich'] ?></td>
                                <td><?= $row['nhan_khau'] ?></td>
                                <td><?= $row['gioi_han'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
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