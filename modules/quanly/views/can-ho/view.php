<?php

use app\modules\services\AuthService;
use yii\helpers\Html;
use yii\helpers\Url;
use app\modules\quanly\models\HoDan;

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\CanHo */

$requestedAction = Yii::$app->requestedAction;
$controller = $requestedAction->controller;
$label = $controller->label;

$this->title = $label[$requestedAction->id] . ' ' . $controller->title;
$this->params['breadcrumbs'][] = ['label' => $label['index'] . ' ' . $controller->title, 'url' => Url::to(['index'])];
$this->params['breadcrumbs'][] = $this->title;
?>
<style>
    .view-label {
        font-weight: 600;
        margin-bottom: 5px;
        color: #555;
    }
    .view-value {
        margin-bottom: 15px;
        padding: 8px 12px;
        background: #f9f9f9;
        border: 1px solid #eee;
        border-radius: 4px;
        min-height: 38px;
    }
</style>

<div class="row">
    <div class="col-lg-12">
        <div class="block block-themed">
            <div class="block-header">
                <h3 class="block-title">Thông tin chi tiết: <?= Html::encode($model->ma_dinhdanh ?: $model->id) ?></h3>
            </div>
            <div class="block-content">
                <div class="row">
                    <div class="col-md-8">
                        <div class="view-label">Chung cư</div>
                        <div class="view-value"><?= Html::encode($model->chungcu ? $model->chungcu->ten_chungcu : '') ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="view-label">Loại</div>
                        <div class="view-value">
                            <?php 
                                if ($model->trangthai_loai == true) echo 'Nhà ở xã hội';
                                elseif ($model->trangthai_loai === false || $model->trangthai_loai === 0) echo 'Đấu giá';
                            ?>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3">
                        <div class="view-label">Mã định danh</div>
                        <div class="view-value"><?= Html::encode($model->ma_dinhdanh) ?></div>
                    </div>
                     <div class="col-md-3">
                        <div class="view-label">Khối</div>
                        <div class="view-value"><?= Html::encode($model->khoi) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Tầng</div>
                        <div class="view-value"><?= Html::encode($model->tang) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Số hiệu căn</div>
                        <div class="view-value"><?= Html::encode($model->sohieu_can) ?></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3">
                        <div class="view-label">Số phòng ngủ</div>
                        <div class="view-value"><?= Html::encode($model->sophong_ngu) ?></div>
                    </div>
                     <div class="col-md-3">
                        <div class="view-label">Diện tích</div>
                        <div class="view-value"><?= Html::encode($model->dientich) ? Html::encode($model->dientich) . ' m²' : '' ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Giá trị hợp đồng</div>
                        <div class="view-value"><?= $model->giatri_hd ? number_format($model->giatri_hd, 0, ',', '.') . ' đ' : '' ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Đơn vị quản lý</div>
                        <div class="view-value"><?= Html::encode($model->dv_quanly) ?></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3">
                        <div class="view-label">Ngày tiếp nhận</div>
                        <div class="view-value"><?= $model->ngay_tiepnhan ? Yii::$app->formatter->asDate($model->ngay_tiepnhan, 'php:d/m/Y') : '' ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Ngày bàn giao</div>
                        <div class="view-value"><?= $model->ngay_bangiao ? Yii::$app->formatter->asDate($model->ngay_bangiao, 'php:d/m/Y') : '' ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Đơn vị bàn giao</div>
                        <div class="view-value"><?= Html::encode($model->dv_bangiao) ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Thời hạn sử dụng</div>
                        <div class="view-value"><?= Html::encode($model->thoi_han_su_dung) ?></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3">
                        <div class="view-label">Hình thức bố trí</div>
                        <div class="view-value"><?= Html::encode($model->trangthaisudung ? $model->trangthaisudung->ten : '') ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Tình trạng vật lý</div>
                        <div class="view-value"><?= Html::encode($model->tinhtrangvatly ? $model->tinhtrangvatly->ten : '') ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Pháp lý</div>
                        <div class="view-value"><?= Html::encode($model->trangthaiphaply ? $model->trangthaiphaply->ten : '') ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">Tiến độ</div>
                        <div class="view-value"><?= Html::encode($model->tiendo ? $model->tiendo->ten : '') ?></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="view-label">Pháp lý giao quản lý</div>
                        <div class="view-value"><?= Html::encode($model->phap_ly_giao_quan_ly) ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="view-label">Đơn vị được giao quản lý</div>
                        <div class="view-value"><?= Html::encode($model->don_vi_duoc_giao_quan_ly) ?></div>
                    </div>
                     <div class="col-md-4">
                        <div class="view-label">Trạng thái cấp giấy</div>
                        <div class="view-value">
                            <?php 
                                if ($model->trangthai_noptien === true || $model->trangthai_capgiay == 1) echo 'Đã cấp';
                                elseif ($model->trangthai_capgiay === false || $model->trangthai_capgiay === 0) echo 'Chưa cấp';
                            ?>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="view-label">Trạng thái nộp tiền</div>
                        <div class="view-value">
                            <?php 
                                if ($model->trangthai_noptien === true || $model->trangthai_noptien == 1) echo 'Đã nộp';
                                elseif ($model->trangthai_noptien === false || $model->trangthai_noptien === '0') echo 'Chưa nộp';
                            ?>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="view-label">Số tiền thu</div>
                        <div class="view-value"><?= $model->d_sotien_thu ? number_format($model->d_sotien_thu, 0, ',', '.') . ' đ' : '' ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="view-label">Số tiền còn lại</div>
                        <div class="view-value"><?= $model->d_sotien_conlai ? number_format($model->d_sotien_conlai, 0, ',', '.') . ' đ' : '' ?></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="view-label">Ghi chú</div>
                        <div class="view-value" style="min-height:60px;"><?= nl2br(Html::encode($model->ghichu)) ?></div>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-12 mb-3">
                        <div class="view-label mb-2">Thông tin hộ dân được bố trí</div>
                        <?php
                        if ($model->nguoidan_id && ($hoDan = HoDan::findOne($model->nguoidan_id))) {
                            ?>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-vcenter">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Họ và tên</th>
                                            <th>CCCD</th>
                                            <th>Địa chỉ thường trú</th>
                                            <th>Địa chỉ giải tỏa</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><strong><?= Html::encode($hoDan->ten) ?></strong></td>
                                            <td><?= Html::encode($hoDan->cccd) ?></td>
                                            <td><?= Html::encode($hoDan->diachi_thuongtru) ?></td>
                                            <td><?= Html::encode($hoDan->diachi_giaitoa) ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <?php
                        } else {
                            echo '<div class="alert alert-secondary mb-0"><i class="fa fa-info-circle me-1"></i> Chưa có thông tin người dân (Thông tin này được cập nhật ở quy trình bố trí/bốc thăm).</div>';
                        }
                        ?>
                    </div>
                </div>

                <div class="row mb-3 mt-3">
                    <div class="col-lg-12">
                        <?php if (!Yii::$app->request->isAjax){ ?>
                            <?php if (AuthService::isAdmin() || !AuthService::isSoxaydung()): ?>
                                <?= Html::a('<i class="fa fa-pen"></i> Cập nhật', ['update', 'id' => $model->id], ['class' => 'btn btn-primary float-start']) ?>
                            <?php endif; ?>
                            <?= Html::a('<i class="fa fa-angle-left"></i> Quay lại', ['index'], ['class' => 'btn btn-outline-secondary float-end']) ?>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
