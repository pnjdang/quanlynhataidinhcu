<?php

use app\modules\services\AuthService;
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
        'attribute'=>'ten',
    ],
    [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'attribute'=>'ma',
    ],
    [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'attribute'=>'chudautu',
    ],
    [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'attribute'=>'phuongxa_ids',
        'value' => function ($model) {
            return implode(', ', \yii\helpers\ArrayHelper::getColumn($model->phuongxas, 'ten'));
        },
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'headerOptions' => ['class' => 'text-center'],
        'contentOptions' => ['class' => 'text-center'],
        'encodeLabel' => false,
        'attribute' => 'nhucau_canho_dukien',
        'label' => 'Nhu cầu căn hộ (dự kiến) <i class="fa fa-info-circle text-info ms-1" style="cursor:pointer;" data-bs-toggle="tooltip" data-bs-placement="top" title="Tổng nhu cầu căn hộ dự kiến nhập ở Bước 1 của các đợt đăng ký đang hoạt động thuộc dự án."></i>',
        'format' => ['decimal', 0],
        'value' => function ($model, $key, $index, $column) {
            static $duKienMap = null;
            if ($duKienMap === null) {
                $models = $column->grid->dataProvider->getModels();
                $ids = \yii\helpers\ArrayHelper::getColumn($models, 'id');
                $rows = empty($ids) ? [] : (new \yii\db\Query())
                    ->select([
                        'duan_id',
                        'nhucau_canho' => 'COALESCE(SUM(nhucau_canho), 0)',
                        'nhucau_nendat' => 'COALESCE(SUM(nhucau_nendat), 0)',
                    ])
                    ->from('dot_dangky')
                    ->where(['duan_id' => $ids, 'status' => 1])
                    ->groupBy('duan_id')
                    ->all();
                $duKienMap = \yii\helpers\ArrayHelper::index($rows, 'duan_id');
            }
            return isset($duKienMap[$model->id]) ? (float) $duKienMap[$model->id]['nhucau_canho'] : 0;
        },
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'headerOptions' => ['class' => 'text-center'],
        'contentOptions' => ['class' => 'text-center'],
        'encodeLabel' => false,
        'attribute' => 'nhucau_nendat_dukien',
        'label' => 'Nhu cầu nền đất (dự kiến) <i class="fa fa-info-circle text-info ms-1" style="cursor:pointer;" data-bs-toggle="tooltip" data-bs-placement="top" title="Tổng nhu cầu nền đất dự kiến nhập ở Bước 1 của các đợt đăng ký đang hoạt động thuộc dự án."></i>',
        'format' => ['decimal', 0],
        'value' => function ($model, $key, $index, $column) {
            static $duKienMap = null;
            if ($duKienMap === null) {
                $models = $column->grid->dataProvider->getModels();
                $ids = \yii\helpers\ArrayHelper::getColumn($models, 'id');
                $rows = empty($ids) ? [] : (new \yii\db\Query())
                    ->select([
                        'duan_id',
                        'nhucau_canho' => 'COALESCE(SUM(nhucau_canho), 0)',
                        'nhucau_nendat' => 'COALESCE(SUM(nhucau_nendat), 0)',
                    ])
                    ->from('dot_dangky')
                    ->where(['duan_id' => $ids, 'status' => 1])
                    ->groupBy('duan_id')
                    ->all();
                $duKienMap = \yii\helpers\ArrayHelper::index($rows, 'duan_id');
            }
            return isset($duKienMap[$model->id]) ? (float) $duKienMap[$model->id]['nhucau_nendat'] : 0;
        },
    ],
    [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'contentOptions' => ['class' => 'text-center'],
        'encodeLabel' => false,
        'attribute'=>'canho_phanbo',
        'label' => 'Căn hộ chờ bốc thăm <i class="fa fa-info-circle text-info ms-1" style="cursor:pointer;" data-bs-toggle="tooltip" data-bs-placement="top" title="= (Số căn hộ đã chọn ở Bước 2) − (Số căn hộ đã bốc thăm ở Bước 3). Chỉ tính các đợt đăng ký và căn hộ đang hoạt động."></i>',
        'format' => ['decimal', 0],
        'value' => function ($model, $key, $index, $column) {
            static $counts = null; // Khởi tạo biến lưu tạm
            if ($counts === null) {
                // Lấy tất cả ID dự án trên trang hiện tại của GridView
                $models = $column->grid->dataProvider->getModels();
                $ids = \yii\helpers\ArrayHelper::getColumn($models, 'id');

                // Căn hộ chờ bốc thăm = (Số căn hộ P-X đã chọn ở Bước 2) - (Số căn hộ đã bốc thăm ở Bước 3), lọc status = 1
                $counts = empty($ids) ? [] : (new \yii\db\Query())
                    ->select([
                        'total' => 'COUNT(*) - COUNT(CASE WHEN can_ho.trangthai_boctham IS TRUE THEN 1 END)',
                        'duan_id' => 'dot_dangky.duan_id',
                    ])
                    ->from('dot_canho')
                    ->innerJoin('dot_dangky', 'dot_dangky.id = dot_canho.dot_id')
                    ->innerJoin('can_ho', 'can_ho.id = dot_canho.canho_id')
                    ->where([
                        'dot_dangky.duan_id' => $ids,
                        'dot_dangky.status' => 1,
                        'dot_canho.status' => 1,
                        'can_ho.status' => 1,
                    ])
                    ->groupBy('dot_dangky.duan_id')
                    ->indexBy('duan_id')
                    ->column();
            }
            return isset($counts[$model->id]) ? (int) $counts[$model->id] : 0;
        },
    ],
     [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'contentOptions' => ['class' => 'text-center'],
        'encodeLabel' => false,
        'attribute'=>'nendat_phanbo',
        'label' => 'Nền đất chờ bốc thăm <i class="fa fa-info-circle text-info ms-1" style="cursor:pointer;" data-bs-toggle="tooltip" data-bs-placement="top" title="= (Số nền đất đã chọn ở Bước 2) − (Số nền đất đã bốc thăm ở Bước 3). Chỉ tính các đợt đăng ký và nền đất đang hoạt động."></i>',
        'format' => ['decimal', 0],
        'value' => function ($model, $key, $index, $column) {
            static $counts = null;
            if ($counts === null) {
                $models = $column->grid->dataProvider->getModels();
                $ids = \yii\helpers\ArrayHelper::getColumn($models, 'id');

                // Nền đất chờ bốc thăm = (Số nền đất P-X đã chọn ở Bước 2) - (Số nền đất đã bốc thăm ở Bước 3), lọc status = 1
                $counts = empty($ids) ? [] : (new \yii\db\Query())
                    ->select([
                        'total' => 'COUNT(*) - COUNT(CASE WHEN nen_dat.trangthai_boctham IS TRUE THEN 1 END)',
                        'duan_id' => 'dot_dangky.duan_id',
                    ])
                    ->from('dot_nendat')
                    ->innerJoin('dot_dangky', 'dot_dangky.id = dot_nendat.dot_id')
                    ->innerJoin('nen_dat', 'nen_dat.id = dot_nendat.nendat_id')
                    ->where([
                        'dot_dangky.duan_id' => $ids,
                        'dot_dangky.status' => 1,
                        'dot_nendat.status' => 1,
                        'nen_dat.status' => 1,
                    ])
                    ->groupBy('dot_dangky.duan_id')
                    ->indexBy('duan_id')
                    ->column();
            }
            return isset($counts[$model->id]) ? (int) $counts[$model->id] : 0;
        },
    ],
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