<?php

use app\modules\services\AuthService;
use yii\helpers\Html;
use yii\helpers\Url;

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
                    <div class="col-md-6">
                        <div class="view-label">Chung cư</div>
                        <div class="view-value"><?= Html::encode($model->chungcu ? $model->chungcu->ten_chungcu : '') ?></div>
                    </div>
                     <div class="col-md-2">
                        <div class="view-label">Khối</div>
                        <div class="view-value"><?= Html::encode($model->khoi) ?></div>
                    </div>
                    <div class="col-md-2">
                        <div class="view-label">Tầng</div>
                        <div class="view-value"><?= Html::encode($model->tang) ?></div>
                    </div>
                    <div class="col-md-2">
                        <div class="view-label">Số hiệu căn</div>
                        <div class="view-value"><?= Html::encode($model->sohieu_can) ?></div>
                    </div>
                </div>

                <div class="row">
                     <div class="col-md-4">
                        <div class="view-label">Diện tích</div>
                        <div class="view-value"><?= Html::encode($model->dientich) ?> m²</div>
                    </div>
                    <div class="col-md-4">
                        <div class="view-label">Số phòng ngủ</div>
                        <div class="view-value"><?= Html::encode($model->sophong_ngu) ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="view-label">Giá trị</div>
                        <div class="view-value"><?= Html::encode($model->giatri) ?></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="view-label">Ngày tiếp nhận</div>
                        <div class="view-value"><?= $model->ngay_tiepnhan ? Yii::$app->formatter->asDate($model->ngay_tiepnhan, 'php:d/m/Y') : '' ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="view-label">Ngày bàn giao</div>
                        <div class="view-value"><?= $model->ngay_bangiao ? Yii::$app->formatter->asDate($model->ngay_bangiao, 'php:d/m/Y') : '' ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="view-label">Quyết định</div>
                        <div class="view-value"><?= Html::encode($model->quyetdinh) ?></div>
                    </div>
                    
                    
                </div>

                <div class="row">
            
                    <div class="col-md-4">
                        <div class="view-label">Tình trạng vật lý</div>
                        <div class="view-value"><?= Html::encode($model->tinhtrangvatly ? $model->tinhtrangvatly->ten : '') ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="view-label">Pháp lý</div>
                        <div class="view-value"><?= Html::encode($model->trangthaiphaply ? $model->trangthaiphaply->ten : '') ?></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="view-label">Ghi chú</div>
                        <div class="view-value" style="min-height:60px;"><?= nl2br(Html::encode($model->ghichu)) ?></div>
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
