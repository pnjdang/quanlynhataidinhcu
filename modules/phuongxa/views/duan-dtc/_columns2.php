<?php

use yii\helpers\Html;
use yii\helpers\Url;

return [
    [
        'class' => 'kartik\grid\SerialColumn',
        'width' => '10%',
    ],
    [
        'attribute' => 'name',
        'label' => 'Tên đợt',
    ],
    [
        'attribute' => 'so_cd',
        'label' => 'Số công dân',
    ],
    [
        'attribute' => 'created_at',
        'label' => 'Ngày tạo',
        'value' => function ($model) {
            return Yii::$app->formatter->asDate($model['created_at'], 'php:d/m/Y');
        },
    ],
    [
        'attribute' => 'deadline',
        'label' => 'Thời hạn',
        'value' => function ($model) {
            return Yii::$app->formatter->asDate($model['deadline'], 'php:d/m/Y');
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
        'template' => '<div class="btn-group btn-group-sm" role="group">{view}</div>',
        'buttons' => [
            'view' => function ($url, $model, $key) {
                return Html::a('<span class="fa fa-info"></span>', $url, ['class' => 'btn btn-info btn-sm action-button', 'data-pjax' => 0, 'title' => 'Xem chi tiết']);
            }
        ],
    ],
];
