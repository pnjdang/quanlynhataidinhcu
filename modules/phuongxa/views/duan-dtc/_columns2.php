<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use app\modules\quanly\models\DuanDtc;
use app\modules\services\AuthService;

$projectQuery = DuanDtc::find()->where(['duan_dtc.status' => 1]);
$phuongId = AuthService::getPhuongxaId() ?: Yii::$app->request->get('phuongxa_id');
if ($phuongId && $phuongId > 0) {
    $projectQuery->innerJoin('duantdc_px', 'duantdc_px.duan_id = duan_dtc.id')
        ->andWhere(['duantdc_px.phuongxa_id' => $phuongId, 'duantdc_px.status' => 1]);
}
$projectList = ArrayHelper::map($projectQuery->orderBy(['duan_dtc.ten' => SORT_ASC])->all(), 'id', 'ten');

return [
    [
        'class' => 'kartik\grid\SerialColumn',
        'width' => '30px',
    ],
    [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'attribute'=>'ten',
        'label' => 'Tên đợt',
    ],
    [
        'class'=>'\kartik\grid\DataColumn',
        'attribute'=>'created_at',
        'label'=>'Ngày tạo',
        'format' => ['date', 'php:d/m/Y' ],
        'headerOptions'=>['class' => 'text-center'],
        'filter' => false,
    ],
    [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'attribute'=>'thoihan',
        'label' => 'Thời hạn',
        'format' => ['date', 'php:d/m/Y' ],
        'filter' => false,
    ],
    [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center', 'style' => 'min-width: 240px;'],
        'attribute'=>'duan_id',
        'label' => 'Tên dự án',
        'format' => 'raw',
        'filterType' => \kartik\grid\GridView::FILTER_SELECT2,
        'filter' => $projectList,
        'filterWidgetOptions' => [
            'size' => \kartik\select2\Select2::SMALL,
            'pluginOptions' => [
                'allowClear' => true,
                'minimumResultsForSearch' => 0,
            ],
        ],
        'filterInputOptions' => [
            'placeholder' => 'Tất cả dự án...',
            'id' => 'grid-dot-filter-duan-id',
        ],
        'value' => function($model) {
            $duanId = null;
            $duanTen = null;
            if (is_array($model)) {
                $duanId = $model['duan_id'] ?? null;
                if (isset($model['ten_du_an'])) {
                    $duanTen = $model['ten_du_an'];
                } elseif ($duanId) {
                    $duan = DuanDtc::findOne($duanId);
                    $duanTen = $duan ? $duan->ten : null;
                }
            } else {
                $duanId = $model->duan_id ?? null;
                $duanTen = $model->duanDtc ? $model->duanDtc->ten : null;
            }
            if (!$duanTen) {
                return '-';
            }
            if ($duanId) {
                return Html::a(Html::encode($duanTen), ['/quanly/duan-dtc/view', 'id' => $duanId], [
                    'target' => '_blank',
                    'data-pjax' => 0,
                    'class' => 'text-decoration-none fw-semibold',
                    'title' => 'Xem chi tiết thông tin dự án'
                ]);
            }
            return Html::encode($duanTen);
        }        
    ],
    // [
    //     'class'=>'\kartik\grid\DataColumn',
    //     'headerOptions'=>['class' => 'text-center'],
    //     'attribute'=>'nhucau_canho',
    //     'format' => ['decimal', 0],
    // ],
    [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'attribute'=>'canho_phucvu',
        'label' => 'SL căn hộ đã phân bổ',
        'format' => ['decimal', 0],
        'filter' => false,
        'value' => function ($model) {
            return is_array($model) ? ($model['canho_phucvu'] ?? 0) : ($model->canho_phucvu ?? 0);
        },
    ],
    [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'attribute'=>'canho_dachon',
        'label' => 'SL căn hộ đã chọn',
        'format' => ['decimal', 0],
        'filter' => false,
        'value' => function ($model) {
            return is_array($model) ? ($model['canho_dachon'] ?? 0) : ($model->canho_dachon ?? 0);
        },
    ],
    [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'attribute'=>'canho_chuachon',
        'label' => 'SL căn hộ chưa chọn',
        'format' => ['decimal', 0],
        'filter' => false,
        'value' => function ($model) {
            $canho_phucvu = (int) (is_array($model) ? ($model['canho_phucvu'] ?? 0) : ($model->canho_phucvu ?? 0));
            $canho_dachon = (int) (is_array($model) ? ($model['canho_dachon'] ?? 0) : ($model->canho_dachon ?? 0));
            return max(0, $canho_phucvu - $canho_dachon);
        },
    ],
    // [
    //     'class'=>'\kartik\grid\DataColumn',
    //     'headerOptions'=>['class' => 'text-center'],
    //     'attribute'=>'nhucau_nendat',
    //     'format' => ['decimal', 0],
    // ],
    [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'attribute'=>'nendat_phucvu',
        'label' => 'SL nền đất đã phân bổ',
        'format' => ['decimal', 0],
        'filter' => false,
        'value' => function ($model) {
            return is_array($model) ? ($model['nendat_phucvu'] ?? 0) : ($model->nendat_phucvu ?? 0);
        },
    ],
     [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'attribute'=>'nendat_dachon',
        'label' => 'SL nền đất đã chọn',
        'format' => ['decimal', 0],
        'filter' => false,
        'value' => function ($model) {
            return is_array($model) ? ($model['nendat_dachon'] ?? 0) : ($model->nendat_dachon ?? 0);
        },
    ],
    [
        'class'=>'\kartik\grid\DataColumn',
        'headerOptions'=>['class' => 'text-center'],
        'attribute'=>'nendat_chuachon',
        'label' => 'SL nền đất chưa chọn',
        'format' => ['decimal', 0],
        'filter' => false,
        'value' => function ($model) {
            $nendat_phucvu = (int) (is_array($model) ? ($model['nendat_phucvu'] ?? 0) : ($model->nendat_phucvu ?? 0));
            $nendat_dachon = (int) (is_array($model) ? ($model['nendat_dachon'] ?? 0) : ($model->nendat_dachon ?? 0));
            return max(0, $nendat_phucvu - $nendat_dachon);
        },
    ],
    // [
    //     'class'=>'\kartik\grid\DataColumn',
    //     'headerOptions'=>['class' => 'text-center'],
    //     'attribute'=>'tong_nhucau',
    //     'label' => 'Tổng nhu cầu TĐC',
    //     'value' => function($model) {
    //         return $model->nhucau_canho + $model->nhucau_nendat;
    //     },
    //     'format' => ['decimal', 0],
    // ],
     [
        'class' => 'kartik\grid\ActionColumn',
        'dropdown' => false,
        'vAlign' => 'middle',
        'width' => '175px',
        'urlCreator' => function ($action, $model, $key, $index) {
            $id = is_array($model) ? $model['id'] : $model->id;
            return Url::to(['/quanly/dot-dangky/' . $action, 'id' => $id, 'from' => 'phuongxa']);
        },
        'template' => '<div class="btn-group btn-group-sm" role="group">' . implode(' ', array_filter([
            (AuthService::canRoute('/quanly/dot-dangky/view') || AuthService::canRoute('/phuongxa/duan-dtc/view')) ? '{view}' : null,
            AuthService::canRoute('/quanly/dot-dangky/update') ? '{update}' : null,
            AuthService::canRoute('/quanly/dot-dangky/select-boctham') ? '{boctham}' : null,
            AuthService::canRoute('/quanly/dot-dangky/delete') ? '{delete}' : null,
        ])) . '</div>',
        'buttons' => [
            'view' => function ($url, $model, $key) {
                $id = is_array($model) ? $model['id'] : $model->id;
                return Html::a('<span class="fa fa-info"></span>', ['/quanly/dot-dangky/view', 'id' => $id, 'from' => 'phuongxa'], [
                    'class' => 'btn btn-info btn-sm action-button',
                    'data-pjax' => 0,
                    'title' => 'Xem chi tiết đợt đăng ký',
                ]);
            },
            'update' => function ($url, $model, $key) {
                $id = is_array($model) ? $model['id'] : $model->id;
                return Html::a('<span class="fa fa-pen"></span>', ['/quanly/dot-dangky/update', 'id' => $id, 'from' => 'phuongxa'], [
                    'class' => 'btn btn-warning btn-sm action-button',
                    'data-pjax' => 0,
                    'title' => 'Cập nhật đợt đăng ký',
                ]);
            },
            'boctham' => function ($url, $model, $key) {
                $id = is_array($model) ? $model['id'] : $model->id;
                return Html::a('<span class="fa fa-dice"></span>', ['/quanly/dot-dangky/select-boctham', 'id' => $id, 'from' => 'phuongxa'], [
                    'class' => 'btn btn-primary btn-sm action-button',
                    'data-pjax' => 0,
                    'title' => 'Bốc thăm & Ban hành QĐ',
                ]);
            },
            'delete' => function ($url, $model, $key) {
                $id = is_array($model) ? $model['id'] : $model->id;
                return Html::a('<span class="fa fa-trash"></span>', ['/quanly/dot-dangky/delete', 'id' => $id, 'from' => 'phuongxa'], [
                    'class' => 'btn btn-danger btn-sm action-button',
                    'role' => 'modal-remote',
                    'data-pjax' => 0,
                    'title' => 'Xóa đợt đăng ký',
                ]);
            },
        ],
    ],
];
