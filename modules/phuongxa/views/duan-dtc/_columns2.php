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
        'headerOptions'=>['class' => 'text-center'],
        'attribute'=>'duan_id',
        'label' => 'Tên dự án',
        'format' => 'raw',
        'filter' => $projectList,
        'filterInputOptions' => ['class' => 'form-select form-select-sm', 'prompt' => 'Tất cả dự án'],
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
        'width' => (AuthService::canRoute('/quanly/dot-dangky/update') || AuthService::canRoute('/phuongxa/duan-dtc/pheduyet')) ? '180px' : '80px',
        'urlCreator' => function ($action, $model, $key, $index) {
            $id = is_array($model) ? $model['id'] : $model->id;
            return Url::to(['/phuongxa/duan-dtc/' . $action, 'id' => $id]);
        },
        'template' => '<div class="btn-group btn-group-sm" role="group">' . implode(' ', array_filter([
            AuthService::canRoute('/phuongxa/duan-dtc/view') ? '{view}' : null,
            AuthService::canRoute('/quanly/dot-dangky/update') ? '{update}' : null,
            AuthService::canRoute('/phuongxa/duan-dtc/pheduyet') ? '{approve}' : null,
        ])) . '</div>',
        'buttons' => [
            'view' => function ($url, $model, $key) {
                return Html::a('<span class="fa fa-info"></span>', $url, ['class' => 'btn btn-info btn-sm action-button', 'data-pjax' => 0, 'title' => 'Xem chi tiết']);
            },
            'update' => function ($url, $model, $key) {
                $id = is_array($model) ? $model['id'] : $model->id;
                // co_hoso được tính sẵn ở controller, fallback query nếu không có
                $check = is_array($model) && array_key_exists('co_hoso', $model)
                    ? $model['co_hoso']
                    : (new \yii\db\Query())->from('resettlement_process')->where(['dot_id' => $id])->exists();
                $icon = $check ? 'fa-user' : 'fa-pen';
                $title = $check ? 'Nhập DS hộ dân' : 'Cập nhật';
                $class = $check ? 'btn btn-danger btn-sm action-button' : 'btn btn-warning btn-sm action-button';
                $url = $check ? ['/quanly/dot-dangky/select-hodan', 'id' => $id] : ['/quanly/dot-dangky/update', 'id' => $id];

                return Html::a('<span class="fa ' . $icon . '"></span>', $url, [
                    'class' => $class,
                    'data-pjax' => 0,
                    'title' => $title
                ]);
            },
            'approve' => function ($url, $model, $key) {
                $id = is_array($model) ? $model['id'] : $model->id;
                // co_hoso được tính sẵn ở controller, fallback query nếu không có
                $check = is_array($model) && array_key_exists('co_hoso', $model)
                    ? $model['co_hoso']
                    : (new \yii\db\Query())->from('resettlement_process')->where(['dot_id' => $id])->exists();
                if ($check) {
                    return Html::a('<span class="fa fa-check-square"></span>', ['/phuongxa/duan-dtc/pheduyet', 'id' => $id], [
                        'class' => 'btn btn-success btn-sm action-button',
                        'data-pjax' => 0,
                        'title' => 'Phê duyệt'
                    ]);
                }
                return Html::button('<span class="fa fa-check-square"></span>', [
                    'class' => 'btn btn-secondary btn-sm action-button',
                    'disabled' => true,
                    'title' => 'Chưa cấp mã'
                ]);
            },
        ],
    ],
];
