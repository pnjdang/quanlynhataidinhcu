<?php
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
        'contentOptions' => ['style' => 'width:30%'],
    ],

];
