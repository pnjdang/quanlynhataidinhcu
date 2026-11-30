<?php

use yii\helpers\Html;
use yii\helpers\Url;
use app\modules\commons\models\SysFiles;
use app\modules\commons\models\ResettlementProcess;
use app\modules\services\AuthService;

return [
    [
        'class' => 'kartik\grid\SerialColumn',
        'width' => '40px',
    ],
    [
        'attribute' => 'dot_id',
        'label' => 'Tên đợt',
        'value' => function($model) {
            return $model->dot ? $model->dot->ten : '-';
        }
    ],
    [
        'attribute' => 'process_id',
        'label' => 'Mã định danh',
        'hAlign' => 'center',  // Thêm để canh giữa tiêu đề cột
    ],
    [
        'attribute' => 'ho_dan_id',
        'label' => 'Hộ dân',
        'hAlign' => 'center',  // Thêm để canh giữa tiêu đề cột
        'format' => 'raw',
        'value' => function ($model) {
            return $model->hoDan ? Html::a($model->hoDan->ten, ['/quanly/ho-dan/view', 'id' => $model->ho_dan_id], ['target' => '_blank', 'data-pjax' => 0]) : '-';
        }
    ],
    [
        'label' => 'CCCD',
        'value' => function ($model) {
            return $model->hoDan ? $model->hoDan->cccd : '-';
        }
    ],
    [
        'attribute' => 'canho_id',
        'label' => 'Chung cư',
        'hAlign' => 'center',  // Thêm để canh giữa tiêu đề cột
        'format' => 'raw',
        'value' => function ($model) {
            return ($model->canho && isset($model->canho->chungcu)) ? Html::encode($model->canho->chungcu->ten_chungcu) : '-';
        }
    ],
    [
        'attribute' => 'canho_id',
        'label' => 'Căn hộ',
        'hAlign' => 'center',  // Thêm để canh giữa tiêu đề cột
        'format' => 'raw',
        'value' => function ($model) {
            return ($model->canho) ? Html::a($model->canho->sohieu_can, ['/quanly/can-ho/view', 'id' => $model->canho_id], ['target' => '_blank', 'data-pjax' => 0]) : '-';
        }
    ],
    [ 
        'attribute' => 'nendat_id',
        'label' => 'Khu TĐC',
        'hAlign' => 'center',  // Thêm để canh giữa tiêu đề cột
        'contentOptions' => ['class' => 'text-center'],  // Thêm để canh giữa nội dung cột
        'format' => 'raw',
        'value' => function ($model) {
            return ($model->nendat && isset($model->nendat->khuTdc)) ? Html::encode($model->nendat->khuTdc->ten_khu) : '-';
        }
    ],
     [ 
        'attribute' => 'nendat_id',
        'label' => 'Nền đất',
        'hAlign' => 'center',  // Thêm để canh giữa tiêu đề cột
        'contentOptions' => ['class' => 'text-center'],  // Thêm để canh giữa nội dung cột
        'format' => 'raw',
        'value' => function ($model) {
            return $model->nendat ? Html::a($model->nendat->ma_dinhdanh, ['/quanly/nen-dat/view', 'id' => $model->nendat_id], ['target' => '_blank', 'data-pjax' => 0]) : '-';
        }
    ],
    [
        'attribute' => 'status',
        'label' => 'Trạng thái',
        'format' => 'raw',
        'hAlign' => 'center',
        'contentOptions' => ['class' => 'text-center'],
        'value' => function($model) {
            return '<span class="badge bg-warning">Chờ phê duyệt</span>';
        }
    ],
    [
        'label' => 'Hành động',
        'format' => 'raw',
        'width' => '100px',
        'hAlign' => 'center',
        'contentOptions' => ['class' => 'text-center'],
        'value' => function ($model) {
            if (!AuthService::canRoute('approve-process')) {
                return '-';
            }
            // Vì danh sách này chỉ lọc awaitingApproval nên luôn hiện nút edit
            return Html::a('<i class="fa fa-edit"></i>', ['approve-process', 'id' => $model->id], [
                'class' => 'btn btn-sm btn-primary',
                'role' => 'modal-remote',
                'title' => 'Cập nhật trạng thái',
                'data-toggle' => 'tooltip'
            ]);
        }
    ]
];
