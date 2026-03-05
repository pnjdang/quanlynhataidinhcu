<?php

use yii\helpers\Html;
use yii\helpers\Url;
use app\modules\commons\models\SysFiles;
use app\modules\commons\models\ResettlementProcess;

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
    ],
    [
        'attribute' => 'ho_dan_id',
        'label' => 'Hộ dân',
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
        'label' => 'Tên chung cư',
        'value' => function ($model) {
            return ($model->canho && isset($model->canho->chungcu)) ? $model->canho->chungcu->ten_chungcu : '-';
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
