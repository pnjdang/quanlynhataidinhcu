<?php

use yii\helpers\Html;
use yii\helpers\Url;

return [

    [
        'class' => 'kartik\grid\SerialColumn',
        'width' => '30px',
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'username',
    ],

    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'fullname',
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'attribute' => 'loaitaikhoan_id',
        'value' => function($model) {
            return $model->loaitaikhoan ? $model->loaitaikhoan->ten : '';
        }
    ],
    [
        'class' => '\kartik\grid\DataColumn',
        'header' => 'Đơn vị',
        'value' => function($model) {
            if ($model->loaitaikhoan && in_array($model->loaitaikhoan->code, ['PHUONGXA', 'PHUONGXA_NENDAT'])) {
                return $model->phuongxa ? $model->phuongxa->ten : '';
            }
            if ($model->loaitaikhoan && $model->loaitaikhoan->code === 'CHUDAUTU') {
                return $model->chudautu ? $model->chudautu->ten : '';
            }
            if ($model->loaitaikhoan && in_array($model->loaitaikhoan->code, ['DONVIQUANLY', 'QUANLY_NENDAT'])) {
                return $model->donviQuanly ? $model->donviQuanly->ten : '';
            }
            return '';
        }
    ],

    [
        'class' => '\kartik\grid\BooleanColumn',
        'attribute' => 'active',
        'showNullAsFalse' => true,
        'trueLabel' => 'Hoạt động',
        'falseLabel' => 'Đã khóa'
    ],
    // TODO hiện avatar khi làm xong chức năng upload avatar
    // [
    //     'attribute' => 'avatar', 
    //     'value' => function ($model) {
    //         return Html::img($model->avatar, ['width' => '40px']);
    //     },
    //     'format' => 'raw'
    // ],
    [
        'class' => '\kartik\grid\BooleanColumn',
        'attribute' => 'is_admin',
        'label' => 'Quản trị'
    ],
    [
        'class' => 'kartik\grid\ActionColumn',
        'header' => 'Thao tác',
        'width' => '200px',
        'dropdown' => false,
        'vAlign' => 'middle',
        'urlCreator' => function ($action, $model, $key, $index) {
            return Url::to([$action, 'id' => $key]);
        },
        'template' => '{view} {update} {lock}{unlock} {update-pass} {delete}',
        'buttonOptions' => [
            'view' => ['icon' => 'fa fa-lock']
        ],
        'buttons' => [
            'lock' => function ($url, $model) {
                if ($model->active) {
                    return Html::a('<span class="fas fa-lock"></span>', $url, [
                        'title' => Yii::t('yii', 'Lock'),
                        'role' => 'modal-remote',
                        'class' => 'btn btn-warning btn-sm'
                    ]);
                }
            },
            'unlock' => function ($url, $model) {
                if (!$model->active) {
                    return Html::a('<span class="fas fa-unlock"></span>', $url, [
                        'title' => Yii::t('yii', 'Unlock'),
                        'role' => 'modal-remote',
                        'class' => 'btn btn-success btn-sm'
                    ]);
                }
            },
            'update-pass' => function ($url, $model) {
                return Html::a('<span class="fa fa-key"></span>', $url, [
                    'title' => Yii::t('yii', 'Update Password'),
                    'role' => 'modal-remote',
                    'class' => 'btn btn-primary btn-sm'
                ]);
            },
            'view' => function ($url, $model) {
                return Html::a('<span class="fas fa-eye"></span>', $url, [
                    'title' => Yii::t('yii', 'View'),
                    'role' => 'modal-remote',
                    'class' => 'btn btn-info btn-sm'
                ]);
            },
            'update' => function ($url, $model) {
                return Html::a('<span class="fas fa-edit"></span>', $url, [
                    'title' => Yii::t('yii', 'Update'),
                    'role' => 'modal-remote',
                    'class' => 'btn btn-warning btn-sm'
                ]);
            },
            'delete' => function ($url, $model) {
                if (!$model->is_admin) {
                    return Html::a('<span class="fas fa-trash-alt"></span>', $url, [
                        'title' => Yii::t('yii', 'Delete'),
                        'role' => 'modal-remote',
                        'class' => 'btn btn-danger btn-sm'
                    ]);
                }
            },
        ],
    ],
];
