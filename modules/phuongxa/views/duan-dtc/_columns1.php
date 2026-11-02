<?php

use yii\helpers\Html;
use yii\helpers\Url;

return [
    [
        'class' => 'kartik\grid\SerialColumn',
        'width' => '10%',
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
        'class' => 'kartik\grid\ActionColumn',
        'dropdown' => false,
        'vAlign' => 'middle',
        'width' => '200px',
        'template' => '{tao-dot-dang-ky}',
        'buttons' => [
            'tao-dot-dang-ky' => function ($url, $model, $key) {
                return Html::a(
                    'Tạo đợt đăng ký TĐC',
                    ['/quanly/dot-dangky/create', 'duan_id' => $model->id],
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
