<?php

use yii\widgets\DetailView;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\danhmuc\models\CautrucLopdulieu */

$requestedAction = Yii::$app->requestedAction;

$this->title = implode(' ', [$const['label'][$requestedAction->id], $const['title']]);
$this->params['breadcrumbs'][] = ['label' => implode(' ', [$const['label']['index'], $const['title']]), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="block block-themed">
    <div class="block-header">
        <h3 class="block-title"><?= $this->title ?></h3>
    </div>
    <div class="block-content">
        <?= DetailView::widget([
            'model' => $model,
            'attributes' => [
                'name',
                'type.name',
                'lop_du_lieu',
                'description',
                ['label' => 'Thiết lập trường chỉ mục của lớp dữ liệu', 'value' => 'Có'],
                ['label' => 'Các cột trả về của lớp dữ liệu', 'format' => 'raw', 'value' => '1. Mã số <br> 2. Thông tin chi tiết <br>3. Địa chỉ <br> 4. Ngày tạo <br>'],
            ],
        ]) ?>
        <div class="row pb-3">
            <div class="col-lg-12 form-group">
                <a class="btn btn-outline-secondary float-right" href="<?= Url::to(['index']) ?>"><i class="fa fa-angle-left"></i> Quay lại</a>
                <a class="btn btn-warning float-left" href="<?= Url::to(['update', 'id' => $model->id]) ?>"><?= $const['label']['update'] ?></a>
            </div>
        </div>
    </div>
</div>