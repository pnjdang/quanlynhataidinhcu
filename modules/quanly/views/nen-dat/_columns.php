<?php

use app\modules\services\AuthService;
use yii\helpers\Url;
use yii\helpers\Html;

return [
    [
        'class' => 'kartik\grid\SerialColumn',
        'width' => '30px',
    ],
    //     [
    //     'class'=>'\kartik\grid\DataColumn',
    //     'attribute'=>'id',
    // ],
    [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'attribute'=>'nd_madinhdanh',
        'label'=>'Mã định danh nền đất',
    ],
    [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'attribute'=>'nendat_ma_dinhdanh',
        'value'=>'khuTdc.ma_dinhdanh',
        'label'=>'Mã định danh khu TĐC',
    ],
    [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'attribute'=>'khu_tdc_id',
        'value'=>'khuTdc.phuongxa.ten',
        'label' => 'Phường/Xã',
    ],
    [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'attribute'=>'khu_tdc_id',
        'value'=>'khuTdc.ten_khu',
    ],
    [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'attribute'=>'sohieu_can',
        'label'=>'Mã nền đất',
        'format' => 'raw',
        'value' => function($model) {
            $val = Html::encode($model->sohieu_can);
            $isDacBiet = ($model->trangthai_dacbiet === true || $model->trangthai_dacbiet === 't' || $model->trangthai_dacbiet == 1 || $model->trangthai_dacbiet === '1');
            if ($isDacBiet) {
                $val .= ' <span class="badge bg-warning text-dark border ms-1" title="Trường hợp đặc biệt"><i class="fa fa-star text-danger"></i> Đặc biệt</span>';
            }
            return $val;
        },
    ],
    [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'contentOptions'=>['class' => 'text-center'],
        'attribute'=>'trangthai_dacbiet',
        'label'=>'Đặc biệt',
        'format'=>'raw',
        'value'=>function($model) {
            $isDacBiet = ($model->trangthai_dacbiet === true || $model->trangthai_dacbiet === 't' || $model->trangthai_dacbiet == 1 || $model->trangthai_dacbiet === '1');
            return $isDacBiet
                ? '<span class="badge bg-warning text-dark px-2 py-1"><i class="fa fa-star me-1 text-danger"></i>Đặc biệt</span>'
                : '<span class="text-muted">-</span>';
        },
    ],
    [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'attribute'=>'dientich',
    ],
     [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'attribute'=>'ngay_tiepnhan',
        'label' => 'Ngày tiếp nhận',
        'format' => ['date', 'php:d/m/Y'],
    ],
     [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'attribute'=>'phap_ly_giao_quan_ly',
    ],
     [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'attribute'=>'don_vi_duoc_giao_quan_ly',
    ],
     [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'attribute'=>'dv_quanly',
    ],
     [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'attribute'=>'quyetdinh',
    ],
     [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'attribute'=>'ngay_bangiao',
        'label' => 'Ngày bàn giao',
        'format' => ['date', 'php:d/m/Y'],
    ],
     [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'attribute'=>'dv_bangiao',
    ],
     [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'attribute'=>'giatri_hd',
        'contentOptions' => ['class' => 'text-end'],
        'value' => function ($model) {
            return is_numeric($model->giatri_hd) ? number_format($model->giatri_hd, 0, ',', '.') : '';
        },
    ],
     [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'attribute'=>'d_sotien_thu',
        'contentOptions' => ['class' => 'text-end'],
        'value' => function ($model) {
            return is_numeric($model->d_sotien_thu) ? number_format($model->d_sotien_thu, 0, ',', '.') : '';
        },
    ],
     [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'attribute'=>'d_sotien_conlai',
        'contentOptions' => ['class' => 'text-end'],
        'value' => function ($model) {
            return is_numeric($model->d_sotien_conlai) ? number_format($model->d_sotien_conlai, 0, ',', '.') : '';
        },
    ],
     [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'attribute'=>'tiendo_id',
        'label' => 'Tiến độ',
        'format' => 'raw',
        'value' => function ($model) {
            $txt = Html::encode($model->tiendo ? $model->tiendo->ten : 'Chưa cập nhật');
            $isKhongSd = ($model->qd_khong_sudung === true || $model->qd_khong_sudung === 't' || $model->qd_khong_sudung == 1 || $model->qd_khong_sudung === '1');
            if ($isKhongSd) {
                $txt .= '<br><span class="badge bg-danger mt-1">QĐ không sử dụng nữa</span>';
            }
            return $txt;
        },
    ],
    // [
        // 'class'=>'\kartik\grid\DataColumn',
        // 'attribute'=>'geom_geojson',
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
        return Html::a('<span class="fa fa-info"></span>',$url,['class' => 'btn btn-info btn-sm','data-pjax'=> 0,'title'=>'Xem']);
        },
        'update' => function ($url, $model, $key) {
        return (AuthService::canEditNenDatCore($model) || AuthService::canEditNenDatQdBotri($model))
            ? Html::a('<span class="fa fa-pen"></span>',$url,['class' => 'btn btn-warning btn-sm','data-pjax'=> 0,'title'=>'Cập nhật'])
            : '';
        },
        'delete' => function ($url, $model, $key) {
        return AuthService::canEditNenDatCore($model)
            ? Html::a('<span class="fa fa-trash"></span>',$url,['class' => 'btn btn-danger btn-sm','role' => 'modal-remote','title'=>'Xóa'])
            : '';
        },
        ],
    ],

];   