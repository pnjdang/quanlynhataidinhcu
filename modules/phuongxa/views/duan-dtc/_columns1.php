<?php

use yii\helpers\Html;
use yii\helpers\Url;

return [
    [
        'class' => 'kartik\grid\SerialColumn',
        'width' => '10%',
    ],
    [
        'attribute' => 'ten',
        'label' => 'Tên dự án',
    ],
    [
        'class' => 'kartik\grid\ActionColumn',
        'dropdown' => false,
        'vAlign' => 'middle',
        'width' => '200px',
        'template' => '{tao-dot-dang-ky}',
        'buttons' => [
            'tao-dot-dang-ky' => function ($url, $model, $key) {
                return Html::a(
                    'Tạo đợt đăng ký TĐC',
                    ['/quanly/dot-dangky/create', 'duan_id' => $model->id],
                    [
                        'class' => 'btn btn-primary btn-sm',
                        'data-pjax' => 0,
                        'title' => 'Tạo đợt đăng ký tái định cư'
                    ]
                );
            },
        ],
    ],

];
