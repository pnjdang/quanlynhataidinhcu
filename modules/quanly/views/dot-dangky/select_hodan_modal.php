<?php
use yii\helpers\Html;
use yii\helpers\Url;
use kartik\grid\GridView;
use yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\DotDangky */
/* @var $searchModel app\modules\quanly\models\HoDanSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

?>
<div class="select-hodan-modal-content">
    <div class="alert alert-light border-start border-3 border-info mb-3">
        <i class="fa fa-info-circle text-info"></i> Hãy tick chọn một hoặc nhiều hộ dân dưới đây, sau đó bấm <strong>Thêm vào đợt</strong>. Bạn có thể sử dụng hàng đầu tiên của bảng để tìm kiếm nhanh theo mã hồ sơ, tên hoặc CCCD.
    </div>

    <?php Pjax::begin([
        'id' => 'pjax-select-hodan',
        'enablePushState' => false,
        'timeout' => 10000,
    ]); ?>
    
    <?= GridView::widget([
        'id' => 'grid-select-hodan',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'pjax' => false, // Sử dụng Pjax bao ngoài thủ công để tối ưu hơn
        'summary' => 'Hiển thị {begin} đến {end} trên tổng {totalCount} Hộ dân',
        'emptyText' => '<div class="text-center text-muted p-4">Không tìm thấy hộ dân nào khớp với điều kiện tìm kiếm!</div>',
        'columns' => [
            [
                'class' => 'kartik\grid\CheckboxColumn',
                'headerOptions' => ['class' => 'text-center', 'style' => 'width: 40px;'],
                'contentOptions' => ['class' => 'text-center'],
                'checkboxOptions' => function ($model, $key, $index, $column) {
                    return [
                        'value' => $model->id,
                        'class' => 'select-hodan-checkbox'
                    ];
                }
            ],
            [
                'attribute' => 'ma_hs',
                'label' => 'Mã hồ sơ',
                'headerOptions' => ['class' => 'text-center', 'style' => 'width: 120px;'],
                'contentOptions' => ['class' => 'text-center fw-bold'],
            ],
            [
                'attribute' => 'ten',
                'label' => 'Họ và tên',
                'headerOptions' => ['class' => 'text-center'],
            ],
            [
                'attribute' => 'cccd',
                'label' => 'Số CCCD',
                'headerOptions' => ['class' => 'text-center', 'style' => 'width: 120px;'],
                'contentOptions' => ['class' => 'text-center'],
            ],
            [
                'attribute' => 'diachi_thuongtru',
                'label' => 'Địa chỉ thường trú',
                'headerOptions' => ['class' => 'text-center'],
            ],
            [
                'attribute' => 'diachi_giaitoa',
                'label' => 'Địa chỉ giải tỏa',
                'headerOptions' => ['class' => 'text-center'],
            ],
        ],
        'pager' => [
            'class' => \yii\bootstrap5\LinkPager::class,
            'options' => ['class' => 'pagination pagination-sm justify-content-end mb-0 mt-3'],
        ],
        'striped' => true,
        'condensed' => true,
        'responsive' => true,
    ]); ?>
    
    <?php Pjax::end(); ?>
</div>
