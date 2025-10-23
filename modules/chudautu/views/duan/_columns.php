<?php

use yii\helpers\Html;
use yii\helpers\Url;

return [
    [
        'class' => 'kartik\grid\SerialColumn',
        'width' => '10%',
    ],
    [
        'attribute' => 'project_name',
        'label' => 'Tên dự án',
        'contentOptions' => ['style' => 'width:60%'],
    ],
    [
        'attribute' => 'created_at',
        'label' => 'Ngày tạo',
        'value' => function ($model) {
            return Yii::$app->formatter->asDate($model['created_at'], 'php:d/m/Y');
        },
    ],
    [
        'class' => 'kartik\grid\ActionColumn',
        'dropdown' => false,
        'vAlign' => 'middle',
        'width' => '180px',
        'urlCreator' => function ($action, $model, $key, $index) {
            return Url::to([$action, 'id' => $key]);
        },
        'template' => '<div class="btn-group btn-group-sm" role="group">{nhap-nhu-cau} {tao-dot-dang-ky}</div>',
        'buttons' => [
            'nhap-nhu-cau' => function ($url, $model, $key) {
                return Html::a(
                    '<span class="fa fa-note-sticky"></span>',
                    '#',
                    [
                        'class' => 'btn btn-info btn-sm action-button',
                        'data-pjax' => 0,
                        'title' => 'Nhập nhu cầu tái định cư'
                    ]
                );
            },
            'tao-dot-dang-ky' => function ($url, $model, $key) {
                return Html::a(
                    '<span class="fa fa-calendar-plus"></span>',
                    '#',
                    [
                        'class' => 'btn btn-warning btn-sm action-button',
                        'data-pjax' => 0,
                        'title' => 'Tạo đợt đăng ký tái định cư'
                    ]
                );
            },
        ],
    ],
];
