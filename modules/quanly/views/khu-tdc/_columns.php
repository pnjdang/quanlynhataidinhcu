<?php

use app\modules\services\AuthService;
use hcmgis\user\models\Auth;
use yii\helpers\Url;
use yii\helpers\Html;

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
        'attribute'=>'ma_dinhdanh',
    ],
    [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'attribute'=>'ten_khu',
    ],
    // [
    //     'class'=>'\kartik\grid\DataColumn',
    //     'headerOptions'=>['class' => 'text-center'],
    //     'attribute'=>'diachi',
    // ],
    [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'attribute'=>'phuongxa_id',
        'value'=>'phuongxa.ten',
    ],
    //  [
    //     'class'=>'\kartik\grid\DataColumn',
    //     'attribute'=>'quan_cu',
    // ],
    // [
    //     'class'=>'\kartik\grid\DataColumn',
    //     'headerOptions'=>['class' => 'text-center'],
    //     'attribute'=>'duan_id',
    // ],
    // [
    //     'class'=>'\kartik\grid\DataColumn',
    //     'headerOptions'=>['class' => 'text-center'],
    //     'attribute'=>'donvi_quanly',
    // ],
    [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'contentOptions' => ['class' => 'text-center'],
        'label' => 'Tổng số nền đất',
        'value' => function ($model) {
            return $model->getNenDats()->where(['status' => 1])->count();
        }
    ],
    [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'contentOptions' => ['class' => 'text-center'],
        'label' => 'Còn trống',
        'value' => function ($model) {
            $nenDatDaBoTri = $model->getNenDats()->where(['status' => 1, 'tiendo_id' => 3])->count();
            $nenDatChuaBoTri = $model->getNenDats()->where(['status' => 1, 'tiendo_id' => [1, 4]])->count();
            return $nenDatDaBoTri + $nenDatChuaBoTri;
        }
        
    ],
    [
        'class'=> '\kartik\grid\DataColumn',
        'headerOptions' => ['class' => 'text-center'],
        'contentOptions' => ['class' => 'text-center'],
        'label' => 'SL chưa bốc thăm',
        'value' => function ($model) {
            return $model->getNenDats()->where(['status' => 1, 'trangthai_boctham' => false])->count();
        }
    ], 
    [
        'class'=> '\kartik\grid\DataColumn',
        'headerOptions' => ['class' => 'text-center'],
        'contentOptions' => ['class' => 'text-center'],
        'label' => 'SL chưa có QĐ bố trí TĐC',
        'value' => function ($model) {
            return $model->getNenDats()->where(['status' => 1])->andWhere(['or', ['!=', 'tiendo_id', 3], ['tiendo_id' => null]])->count();
        }
    ],  
    // [
        // 'class'=>'\kartik\grid\DataColumn',
        // 'attribute'=>'diachi_full',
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
        return AuthService::canEditKhuTdc($model)
            ? Html::a('<span class="fa fa-pen"></span>',$url,['class' => 'btn btn-warning btn-sm','data-pjax' => 0,'title'=>'Cập nhật'])
            : '';
        },
        'delete' => function ($url, $model, $key) {
        return AuthService::canEditKhuTdc($model)
            ? Html::a('<span class="fa fa-trash"></span>',$url,['class' => 'btn btn-danger btn-sm','role' => 'modal-remote','title'=>'Xóa'])
            : '';
        },
        ],
    ],

];   