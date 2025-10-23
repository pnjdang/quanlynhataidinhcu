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
        'width' => '20%',
        'attribute' => 'ten_kieu',
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'mo_ta',
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'created_at',
        'label' => 'Ngày tạo',
        'value' => function ($model) {
            return Yii::$app->formatter->asDate($model->created_at, 'php:d/m/Y');
        },
    ],
    [
        'class' => 'kartik\grid\ActionColumn',
        'dropdown' => false,
        'vAlign' => 'middle',
        'width' => '180px',
        'template' => '<div class="btn-group btn-group-sm" role="group">{view} {update} {delete}</div>',
        'urlCreator' => function ($action, $model, $key, $index) {
            return Url::to([$action, 'id' => $key]);
        },
        'buttons' => [
            'view' => function ($url, $model, $key) {
                return Html::a('<span class="fa fa-info"></span>', $url, ['class' => 'btn btn-info btn-sm action-button', 'data-pjax' => 0, 'title' => 'Xem']);
            },
            'update' => function ($url, $model, $key) {
                return Html::a('<span class="fa fa-pen"></span>', $url, ['class' => 'btn btn-warning btn-sm action-button', 'data-pjax' => 0, 'title' => 'Cập nhật']);
            },
            'delete' => function ($url, $model, $key) {
                return Html::a('<span class="fa fa-trash"></span>', $url, ['class' => 'btn btn-danger btn-sm action-button', 'role' => 'modal-remote', 'title' => 'Xóa']);
            }
        ],
    ],

];
