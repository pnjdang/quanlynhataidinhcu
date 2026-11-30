<?php
use yii\helpers\Url;
use yii\helpers\Html;
use app\modules\services\AuthService;

return [
    [
        'class' => 'kartik\grid\SerialColumn',
        'width' => '30px',
    ],
        // [
        // 'class'=>'\kartik\grid\DataColumn',
        // 'attribute'=>'id',
    // ],
    [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'attribute'=>'ten',
    ],
    [
        'class'=>'\kartik\grid\DataColumn',
        'attribute'=>'created_at',
        'label'=>'Ngày tạo dự án',
        'format' => ['date', 'php:d/m/Y' ],
        'headerOptions'=>['class' => 'text-center'],
    ],
    [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'attribute'=>'thoihan',
        'format' => ['date', 'php:d/m/Y' ],
    ],
    [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'attribute'=>'duan_id',
        'value' => function($model) {
            return $model->duanDtc ? $model->duanDtc->ten : null;
        }        

    ],
    // [
    //     'class'=>'\kartik\grid\DataColumn',
    //     'headerOptions'=>['class' => 'text-center'],
    //     'attribute'=>'ghichu',
    // ],
    // [
        // 'class'=>'\kartik\grid\DataColumn',
        // 'attribute'=>'status',
    // ],
    // [
        // 'class'=>'\kartik\grid\DataColumn',
        // 'attribute'=>'created_by',
    // ],
    // [
        // 'class'=>'\kartik\grid\DataColumn',
        // 'attribute'=>'created_at',
    // ],
    // [
        // 'class'=>'\kartik\grid\DataColumn',
        // 'attribute'=>'updated_at',
    // ],
    // [
        // 'class'=>'\kartik\grid\DataColumn',
        // 'attribute'=>'updated_by',
    // ],
    [
        'class' => 'kartik\grid\ActionColumn',
        'dropdown' => false,
        'header' => 'Thao tác',
        'vAlign'=>'middle',
        'width' => (AuthService::canRoute('update') || AuthService::canRoute('delete')) ? '180px' : '80px',
        'template' => implode(' ', array_filter([
            AuthService::canRoute('view') ? '{view}' : null,
            AuthService::canRoute('update') ? '{update}' : null,
            AuthService::canRoute('delete') ? '{delete}' : null,
        ])),
        'urlCreator' => function($action, $model, $key, $index) {
                return Url::to([$action,'id'=>$key]);
        },
        'buttons' => [
        'view' => function ($url, $model, $key) {
        return Html::a('<span class="fa fa-info"></span>',$url,['class' => 'btn btn-info btn-sm','data-pjax' => 0,'title'=>'Xem']);
        },
        'update' => function ($url, $model, $key) {
        return Html::a('<span class="fa fa-pen"></span>',$url,['class' => 'btn btn-warning btn-sm','data-pjax' => 0,'title'=>'Cập nhật']);
        },
        'delete' => function ($url, $model, $key) {
        return Html::a('<span class="fa fa-trash"></span>',$url,['class' => 'btn btn-danger btn-sm','role' => 'modal-remote','title'=>'Xóa']);
        },
        ],
    ],

];   