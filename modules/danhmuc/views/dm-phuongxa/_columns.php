<?php

use yii\helpers\Url;
use yii\helpers\Html;

return [
    [
        'class' => 'kartik\grid\SerialColumn',
        'width' => '50px',
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'ma_phuong',
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'ten_phuong',
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'ma_quan',
        'value' => 'quan.ten_quan',
    ],
    [
        'class' => 'kartik\grid\ActionColumn',
        'dropdown' => false,
        'vAlign' => 'middle',
        'width' => '180px',
        'urlCreator' => function ($action, $model, $key, $index) {
            return Url::to([$action, 'id' => $key]);
        },
        'template' => '<div class="btn-group btn-group-sm" role="group">{view} {update} {delete}</div>',
        'buttons' => [
            'view' => function ($url, $model, $key) {
                return Html::a('<span class="fa fa-info"></span>', $url, ['class' => 'btn btn-info btn-sm action-button', 'data-pjax' => 0, 'title' => 'Xem']);
            },
            'update' => function ($url, $model, $key) {
                return Html::a('<span class="fa fa-pen"></span>', $url, ['class' => 'btn btn-warning btn-sm action-button', 'data-pjax' => 0, 'title' => 'Cập nhật']);
            },
            'delete' => function ($url, $model, $key) {
                return Html::a('<span class="fa fa-trash"></span>', $url, ['class' => 'btn btn-danger btn-sm action-button', 'role' => 'modal-remote', 'title' => 'Xóa']);
            },
        ],
    ],

];
