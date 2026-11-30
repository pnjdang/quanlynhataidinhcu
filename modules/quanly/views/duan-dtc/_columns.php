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
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'attribute'=>'canho_phanbo',
        'label' => 'Nhu cầu căn hộ thực tế',
        'value' => function ($model, $key, $index, $column) {
            static $counts = null; // Khởi tạo biến lưu tạm
            if ($counts === null) {
                // Lấy tất cả ID dự án trên trang hiện tại của GridView
                $models = $column->grid->dataProvider->getModels();
                $ids = \yii\helpers\ArrayHelper::getColumn($models, 'id');

                // Nhu cầu thực tế = (Số căn hộ P-X đã chọn) - (Số căn hộ đã bốc thăm), gom 1 câu truy vấn theo duan_id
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
                        'dot_dangky.status' => '1',
                        'dot_canho.status' => '1'
                    ])
                    ->groupBy('dot_dangky.duan_id')
                    ->indexBy('duan_id')
                    ->column();
            }
            return isset($counts[$model->id]) ? $counts[$model->id] : 0;
        },
    ],
     [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'attribute'=>'nendat_phanbo',
        'label' => 'Nhu cầu nền đất thực tế',
        'value' => function ($model, $key, $index, $column) {
            static $counts = null;
            if ($counts === null) {
                $models = $column->grid->dataProvider->getModels();
                $ids = \yii\helpers\ArrayHelper::getColumn($models, 'id');

                // Nhu cầu thực tế = (Số nền đất P-X đã chọn) - (Số nền đất đã bốc thăm)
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
                        'dot_dangky.status' => '1',
                        'dot_nendat.status' => '1'
                    ])
                    ->groupBy('dot_dangky.duan_id')
                    ->indexBy('duan_id')
                    ->column();
            }
            return isset($counts[$model->id]) ? $counts[$model->id] : 0;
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