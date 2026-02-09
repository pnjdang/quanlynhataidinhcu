<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\HoDan */

$this->title = 'Thông tin chi tiết hộ dân: ' . $model->ten;
$this->params['breadcrumbs'][] = ['label' => 'Danh sách đợt đăng ký', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="block block-themed">
    <div class="block-header bg-info">
        <h3 class="block-title"><?= Html::encode($this->title) ?></h3>
    </div>
    <div class="block-content">
        <?= DetailView::widget([
            'model' => $model,
            'attributes' => [
                'ma_hs',
                'ten',
                'cccd',
                'diachi_thuongtru',
                'diachi_giaitoa',
                'mota_vitri',
                [
                    'attribute' => 'tong_dt_thuhoi',
                    'format' => ['decimal', 2],
                ],
                [
                    'attribute' => 'dt_dat_o',
                    'format' => ['decimal', 2],
                ],
                [
                    'attribute' => 'dt_dat_nn',
                    'format' => ['decimal', 2],
                ],
                [
                    'attribute' => 'tong_giatri_bt_dat',
                    'format' => ['decimal', 0],
                ],
                [
                    'attribute' => 'tong_giatri_bt_ht',
                    'format' => ['decimal', 0],
                ],
                'tieuchuan_tdc',
            ],
        ]) ?>
        <div class="row pb-3 mt-3">
            <div class="col-lg-12">
                <?= Html::a('<i class="fa fa-arrow-left"></i> Quay lại', 'javascript:history.back()', ['class' => 'btn btn-secondary']) ?>
                <?= Html::a('<i class="fa fa-pen"></i> Cập nhật', ['/quanly/ho-dan/update', 'id' => $model->id], ['class' => 'btn btn-warning float-end']) ?>
            </div>
        </div>
    </div>
</div>
