<?php

use yii\helpers\Html;
use yii\helpers\Url;
use app\modules\services\AuthService;

return [
    [
        'class' => 'kartik\grid\SerialColumn',
        'width' => '50px',
    ],
    [
        'attribute' => 'ten',
        'label' => 'Tên dự án',
        'format' => 'raw',
        'value' => function ($model) use ($duanCoDot) {
            $id = is_array($model) ? ($model['id'] ?? null) : ($model->id ?? null);
            $ten = is_array($model) ? ($model['ten'] ?? '') : ($model->ten ?? '');
            if (!$ten) {
                return '-';
            }
            // Dự án chưa có đợt đăng ký thì hiển thị tên màu cam ($duanCoDot được tính sẵn ở controller)
            $coDot = $id && isset($duanCoDot[$id]);
            $style = $coDot ? '' : 'color: #fd7e14;';
            if ($id) {
                return Html::a(Html::encode($ten), ['/quanly/duan-dtc/view', 'id' => $id], [
                    'target' => '_blank',
                    'data-pjax' => 0,
                    'class' => 'text-decoration-none fw-semibold',
                    'style' => $style,
                    'title' => $coDot ? 'Xem chi tiết thông tin dự án' : 'Dự án chưa có đợt đăng ký - Xem chi tiết'
                ]);
            }
            return Html::tag('span', Html::encode($ten), ['style' => $style]);
        },
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'truonghop_dacbiet',
        'label' => 'Dự án đặc biệt',
        'format' => 'raw',
        'headerOptions' => ['class' => 'text-center', 'style' => 'width: 170px;'],
        'contentOptions' => ['class' => 'text-center align-middle'],
        'filter' => [
            1 => 'Đặc biệt',
            0 => 'Bình thường',
        ],
        'filterInputOptions' => ['class' => 'form-select form-select-sm', 'prompt' => 'Tất cả'],
        'value' => function ($model) {
            $val = is_array($model) ? ($model['truonghop_dacbiet'] ?? null) : ($model->truonghop_dacbiet ?? null);
            $isDacBiet = ($val === true || $val === 't' || $val == 1 || $val === '1');
            return $isDacBiet
                ? '<span class="badge bg-danger">Đặc biệt</span>'
                : '<span class="badge bg-secondary">Bình thường</span>';
        },
    ],
    [
        'class' => 'kartik\grid\ActionColumn',
        'dropdown' => false,
        'vAlign' => 'middle',
        'width' => (AuthService::canRoute('/quanly/dot-dangky/create') || AuthService::canRoute('/quanly/dot-dangky/view')) ? '200px' : '0px',
        'template' => (AuthService::canRoute('/quanly/dot-dangky/create') || AuthService::canRoute('/quanly/dot-dangky/view')) ? '{tao-dot-dang-ky}' : '',
        'buttons' => [
            'tao-dot-dang-ky' => function ($url, $model, $key) use ($duanCoDot) {
                $id = is_array($model) ? ($model['id'] ?? null) : ($model->id ?? null);
                if ($id && isset($duanCoDot[$id])) {
                    if (!AuthService::canRoute('/quanly/dot-dangky/view')) {
                        return '';
                    }
                    return Html::a(
                        '<i class="fa fa-info-circle me-1"></i>Chi tiết đợt',
                        ['/quanly/dot-dangky/view', 'id' => $duanCoDot[$id], 'from' => 'phuongxa'],
                        [
                            'class' => 'btn btn-info btn-sm text-white',
                            'data-pjax' => 0,
                            'title' => 'Xem chi tiết đợt đăng ký tái định cư'
                        ]
                    );
                }
                if (!AuthService::canRoute('/quanly/dot-dangky/create')) {
                    return '';
                }
                return Html::a(
                    'Tạo đợt đăng ký TĐC',
                    ['/quanly/dot-dangky/create', 'duan_id' => $id, 'from' => 'phuongxa'],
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
