<?php

use app\modules\commons\models\ResettlementProcess;
use app\modules\commons\models\SysFiles;
use yii\helpers\Html;
use yii\helpers\Url;
use kartik\grid\GridView;
use yii\widgets\Pjax;
use yii\bootstrap5\Modal;
use app\widgets\crud\CrudAsset;

/* @var $this yii\web\View */
/* @var $searchModelCanho app\modules\quanlynha\models\HopDongSearch */
/* @var $dataProviderCanho yii\data\ActiveDataProvider */
/* @var $searchModelNendat app\modules\quanlynha\models\HopDongSearch */
/* @var $dataProviderNendat yii\data\ActiveDataProvider */

$this->title = 'Quản lý Hợp đồng & Bàn giao';
$this->params['breadcrumbs'][] = $this->title;

CrudAsset::register($this);

$statusOptions = [
    '' => '- Tất cả -',
    'contractSigning' => 'Chờ ký hợp đồng',
    'contractSigned' => 'Đã ký hợp đồng',
    'allocated' => 'Đã phân bổ',
    'cancelled' => 'Không ký hợp đồng',
];

?>
<div class="hop-dong-index">

    <?php Pjax::begin(['id' => 'pjax-hopdong', 'timeout' => false, 'enablePushState' => false]); ?>

    <!-- Bảng Căn hộ -->
    <div class="block block-themed">
        <div class="block-header bg-primary-dark">
            <h3 class="block-title">
                <i class="fa fa-building me-2"></i> Danh sách căn hộ đã có quyết định
            </h3>
        </div>
        <div class="block-content">
            <?= GridView::widget([
                'dataProvider' => $dataProviderCanho,
                'filterModel' => $searchModelCanho,
                'id' => 'grid-canho',
                'columns' => [
                    ['class' => 'kartik\grid\SerialColumn'],

                    [
                        'attribute' => 'search_ma_dinhdanh',
                        'label' => 'Mã định danh',
                        'hAlign' => 'center',
                        'filter' => Html::activeTextInput($searchModelCanho, 'search_ma_dinhdanh', ['class' => 'form-control form-control-sm', 'placeholder' => 'Mã định danh...']),
                        'value' => function ($model) {
                            return ($model->canho) ? $model->canho->ma_dinhdanh : '-';
                        }
                    ],
                    [
                        'attribute' => 'search_phuong_xa',
                        'label' => 'Phường xã',
                        'hAlign' => 'center',
                        'filter' => Html::activeTextInput($searchModelCanho, 'search_phuong_xa', ['class' => 'form-control form-control-sm', 'placeholder' => 'Lọc phường...']),
                        'value' => function ($model) {
                            return ($model->canho && $model->canho->chungcu && $model->canho->chungcu->phuongxa) ? $model->canho->chungcu->phuongxa->ten : '-';
                        }
                    ],

                    [
                        'attribute' => 'canho_id',
                        'label' => 'Chung cư',
                        'hAlign' => 'center',
                        'format' => 'raw',
                        'filter' => Html::activeTextInput($searchModelCanho, 'search_chungcu', ['class' => 'form-control form-control-sm', 'placeholder' => 'Lọc chung cư...']),
                        'value' => function ($model) {
                            return ($model->canho && isset($model->canho->chungcu)) ? Html::encode($model->canho->chungcu->ten_chungcu) : '-';
                        }
                    ],
                    [
                        'attribute' => 'canho_id',
                        'label' => 'Mã căn',
                        'hAlign' => 'center',
                        'format' => 'raw',
                        'filter' => Html::activeTextInput($searchModelCanho, 'search_canho', ['class' => 'form-control form-control-sm', 'placeholder' => 'Lọc căn hộ...']),
                        'value' => function ($model) {
                            return ($model->canho) ? Html::a($model->canho->sohieu_can, ['/quanly/can-ho/view', 'id' => $model->canho_id], ['target' => '_blank', 'data-pjax' => 0]) : '-';
                        }
                    ],
                    [
                        'attribute' => 'ho_dan_id',
                        'label' => 'Hộ dân',
                        'format' => 'raw',
                        'filter' => Html::activeTextInput($searchModelCanho, 'search_ten', ['class' => 'form-control form-control-sm', 'placeholder' => 'Lọc tên...']),
                        'value' => function ($model) {
                            return $model->hoDan ? Html::a($model->hoDan->ten, ['/quanly/ho-dan/view', 'id' => $model->ho_dan_id], ['target' => '_blank', 'data-pjax' => 0]) : '-';
                        }
                    ],
                    [
                        'attribute' => 'search_tang',
                        'label' => 'Tầng',
                        'filter' => Html::activeTextInput($searchModelCanho, 'search_tang', ['class' => 'form-control form-control-sm', 'placeholder' => 'Lọc tầng...']),
                        'value' => function ($model) {
                            return $model->canho ? $model->canho->tang : '';
                        }
                    ],
                    [
                        'attribute' => 'search_block',
                        'label' => 'Block',
                        'filter' => Html::activeTextInput($searchModelCanho, 'search_block', ['class' => 'form-control form-control-sm', 'placeholder' => 'Lọc block...']),
                        'value' => function ($model) {
                            return $model->canho ? $model->canho->khoi : '';
                        }
                    ],
                    [
                        'attribute' => 'search_dientich',
                        'label' => 'Diện tích(m2)',
                        'filter' => Html::activeTextInput($searchModelCanho, 'search_dientich', ['class' => 'form-control form-control-sm', 'placeholder' => 'Lọc diện tích...']),
                        'value' => function ($model) {
                            return $model->canho ? $model->canho->dientich : '';
                        }
                    ],
                    [
                        'attribute' => 'search_ngay_tiepnhan',
                        'label' => 'Ngày tiếp nhận',
                        'filter' => Html::activeTextInput($searchModelCanho, 'search_ngay_tiepnhan', ['class' => 'form-control form-control-sm', 'placeholder' => 'Lọc ngày TN...']),
                        'value' => function ($model) {
                            return $model->canho ? $model->canho->ngay_tiepnhan : '';
                        }
                    ],
                    [
                        'attribute' => 'search_phaply_giao_ql',
                        'label' => 'Pháp lý giao quản lý',
                        'filter' => Html::activeTextInput($searchModelCanho, 'search_phaply_giao_ql', ['class' => 'form-control form-control-sm', 'placeholder' => 'Lọc pháp lý...']),
                        'value' => function ($model) {
                            return $model->canho ? $model->canho->phap_ly_giao_quan_ly : '';
                        }
                    ],
                    [
                        'attribute' => 'search_dv_duoc_giao_ql',
                        'label' => 'Đơn vị được giao quản lý',
                        'filter' => Html::activeTextInput($searchModelCanho, 'search_dv_duoc_giao_ql', ['class' => 'form-control form-control-sm', 'placeholder' => 'Lọc đơn vị...']),
                        'value' => function ($model) {
                            return $model->canho ? $model->canho->don_vi_duoc_giao_quan_ly : '';
                        }
                    ],
                    [
                        'attribute' => 'search_dv_quanly',
                        'label' => 'Đơn vị hiện đang quản lý',
                        'filter' => Html::activeTextInput($searchModelCanho, 'search_dv_quanly', ['class' => 'form-control form-control-sm', 'placeholder' => 'Lọc đơn vị...']),
                        'value' => function ($model) {
                            return $model->canho ? $model->canho->dv_quanly : '';
                        }
                    ],
                    [
                        'attribute' => 'search_quyetdinh',
                        'label' => 'Quyết định bố trí tái định cư',
                        'filter' => Html::activeTextInput($searchModelCanho, 'search_quyetdinh', ['class' => 'form-control form-control-sm', 'placeholder' => 'Lọc quyết định...']),
                        'value' => function ($model) {
                            return $model->canho ? $model->canho->quyetdinh : '';
                        }
                    ],
                    [
                        'attribute' => 'search_thoi_han_sd',
                        'label' => 'Thời hạn sử dụng',
                        'filter' => Html::activeTextInput($searchModelCanho, 'search_thoi_han_sd', ['class' => 'form-control form-control-sm', 'placeholder' => 'Lọc thời hạn...']),
                        'value' => function ($model) {
                            return $model->canho ? $model->canho->thoi_han_su_dung : '';
                        }
                    ],
                    [
                        'attribute' => 'search_ngay_bangiao',
                        'label' => 'Ngày bàn giao',
                        'filter' => Html::activeTextInput($searchModelCanho, 'search_ngay_bangiao', ['class' => 'form-control form-control-sm', 'placeholder' => 'Lọc ngày BG...']),
                        'value' => function ($model) {
                            return $model->canho ? $model->canho->ngay_bangiao : '';
                        }
                    ],
                    [
                        'attribute' => 'search_dv_bangiao',
                        'label' => 'Đơn vị bàn giao',
                        'filter' => Html::activeTextInput($searchModelCanho, 'search_dv_bangiao', ['class' => 'form-control form-control-sm', 'placeholder' => 'Lọc đơn vị...']),
                        'value' => function ($model) {
                            return $model->canho ? $model->canho->dv_bangiao : '';
                        }
                    ],
                    [
                        'label' => 'Hình thức HĐ',
                        'filter' => Html::activeTextInput($searchModelCanho, 'search_hinhthuc_hd', ['class' => 'form-control form-control-sm', 'placeholder' => 'Lọc hình thức...']),
                        'value' => function ($model) {
                            return $model->canho ? $model->canho->d_hinhthuc_hd : '';
                        }
                    ],
                    [
                        'label' => 'Giá trị HĐ',
                        'contentOptions' => ['class' => 'text-end'],
                        'value' => function ($model) {
                            return ($model->canho && is_numeric($model->canho->giatri_hd)) ? number_format($model->canho->giatri_hd, 0, ',', '.') : '';
                        }
                    ],
                    [
                        'label' => 'Đã thu',
                        'contentOptions' => ['class' => 'text-end'],
                        'value' => function ($model) {
                            return ($model->canho && is_numeric($model->canho->d_sotien_thu)) ? number_format($model->canho->d_sotien_thu, 0, ',', '.') : '';
                        }
                    ],
                    [
                        'label' => 'Còn lại',
                        'contentOptions' => ['class' => 'text-end'],
                        'value' => function ($model) {
                            return ($model->canho && is_numeric($model->canho->d_sotien_conlai)) ? number_format($model->canho->d_sotien_conlai, 0, ',', '.') : '';
                        }
                    ],
                    [
                        'label' => 'Tiến độ',
                        'format' => 'raw',
                        'hAlign' => 'center',
                        'contentOptions' => ['class' => 'text-center'],
                        'value' => function ($model) {
                            if (!$model->canho) return '';
                            return $model->canho->tiendo->ten;
                        }
                    ],
                    [
                        'label' => 'Tài liệu',
                        'format' => 'raw',
                        'value' => function ($model) {
                            $files = SysFiles::find()->where([
                                'object_id' => $model->id,
                                'object_type' => ResettlementProcess::class,
                                'group_code' => 'KY_HOP_DONG'
                            ])->all();
                            $links = [];
                            foreach ($files as $file) {
                                $links[] = Html::a('<i class="fa fa-download"></i> ' . Html::encode($file->file_name), ['download-file', 'id' => $file->id], ['data-pjax' => 0, 'target' => '_blank']);
                            }
                            return implode('<br>', $links);
                        }
                    ],
                    [
                        'attribute' => 'status',
                        'label' => 'Trạng thái',
                        'format' => 'raw',
                        'filter' => Html::activeDropDownList($searchModelCanho, 'search_status', $statusOptions, ['class' => 'form-select form-select-sm', 'prompt' => 'Tất cả']),
                        'value' => function($model) {
                            $labels = [
                                'contractSigning' => 'Chờ ký hợp đồng',
                                'contractSigned' => 'Đã ký hợp đồng',
                                'allocated' => 'Đã phân bổ',
                                'cancelled' => 'Không ký hợp đồng'
                            ];
                            $text = $labels[$model->status] ?? $model->status;
                            $class = 'badge bg-info';
                            if($model->status == 'allocated') $class = 'badge bg-success';
                            if($model->status == 'contractSigned') $class = 'badge bg-primary';
                            if($model->status == 'contractSigning') $class = 'badge bg-warning';
                            if($model->status == 'cancelled') $class = 'badge bg-secondary';
                            return "<span class='{$class}'>{$text}</span>";
                        }
                    ],
                    [
                        'class' => 'kartik\grid\ActionColumn',
                        'template' => '{update}',
                        'buttons' => [
                            'update' => function ($url, $model) {
                                return Html::a('<i class="fa fa-edit"></i>', ['update', 'id' => $model->id], [
                                    'class' => 'btn btn-sm btn-primary',
                                    'role' => 'modal-remote',
                                    'title' => 'Cập nhật hồ sơ',
                                    'data-toggle' => 'tooltip'
                                ]);
                            }
                        ]
                    ]
                ],
                'responsive' => true,
                'hover' => true,
                'panel' => false,
            ]); ?>
        </div>
    </div>

    <!-- Bảng Nền đất -->
    <div class="block block-themed mt-4">
        <div class="block-header bg-primary-dark">
            <h3 class="block-title">
                <i class="fa fa-map me-2"></i> Danh sách nền đất đã có quyết định
            </h3>
        </div>
        <div class="block-content">
            <?= GridView::widget([
                'dataProvider' => $dataProviderNendat,
                'filterModel' => $searchModelNendat,
                'id' => 'grid-nendat',
                'columns' => [
                    ['class' => 'kartik\grid\SerialColumn'],

                    [
                        'attribute' => 'search_ma_dinhdanh',
                        'label' => 'Mã định danh',
                        'hAlign' => 'center',
                        'filter' => Html::activeTextInput($searchModelNendat, 'search_ma_dinhdanh', ['class' => 'form-control form-control-sm', 'placeholder' => 'Mã định danh...']),
                        'value' => function ($model) {
                            return ($model->nendat) ? $model->nendat->ma_dinhdanh : '-';
                        }
                    ],
                    [
                        'attribute' => 'search_phuong_xa',
                        'label' => 'Phường xã',
                        'hAlign' => 'center',
                        'filter' => Html::activeTextInput($searchModelNendat, 'search_phuong_xa', ['class' => 'form-control form-control-sm', 'placeholder' => 'Lọc phường...']),
                        'value' => function ($model) {
                            return ($model->nendat && $model->nendat->phuongxa) ? $model->nendat->phuongxa->ten : '-';
                        }
                    ],

                    [
                        'attribute' => 'nendat_id',
                        'label' => 'Khu TĐC',
                        'hAlign' => 'center',
                        'contentOptions' => ['class' => 'text-center'],
                        'format' => 'raw',
                        'filter' => Html::activeTextInput($searchModelNendat, 'search_khu_tdc', ['class' => 'form-control form-control-sm', 'placeholder' => 'Lọc khu TĐC...']),
                        'value' => function ($model) {
                            return ($model->nendat && isset($model->nendat->khuTdc)) ? Html::encode($model->nendat->khuTdc->ten_khu) : '-';
                        }
                    ],
                    [
                        'attribute' => 'nendat_id',
                        'label' => 'Mã nền',
                        'hAlign' => 'center',
                        'contentOptions' => ['class' => 'text-center'],
                        'format' => 'raw',
                        'filter' => Html::activeTextInput($searchModelNendat, 'search_nendat', ['class' => 'form-control form-control-sm', 'placeholder' => 'Lọc nền đất...']),
                        'value' => function ($model) {
                            return $model->nendat ? Html::a($model->nendat->ma_dinhdanh, ['/quanly/nen-dat/view', 'id' => $model->nendat_id], ['target' => '_blank', 'data-pjax' => 0]) : '-';
                        }
                    ],
                    [
                        'attribute' => 'ho_dan_id',
                        'label' => 'Hộ dân',
                        'format' => 'raw',
                        'filter' => Html::activeTextInput($searchModelNendat, 'search_ten', ['class' => 'form-control form-control-sm', 'placeholder' => 'Lọc tên...']),
                        'value' => function ($model) {
                            return $model->hoDan ? Html::a($model->hoDan->ten, ['/quanly/ho-dan/view', 'id' => $model->ho_dan_id], ['target' => '_blank', 'data-pjax' => 0]) : '-';
                        }
                    ],
                    [
                        'attribute' => 'search_dientich',
                        'label' => 'Diện tích(m2)',
                        'filter' => Html::activeTextInput($searchModelNendat, 'search_dientich', ['class' => 'form-control form-control-sm', 'placeholder' => 'Lọc diện tích...']),
                        'value' => function ($model) {
                            return $model->nendat ? $model->nendat->dientich : '';
                        }
                    ],
                    [
                        'attribute' => 'search_ngay_tiepnhan',
                        'label' => 'Ngày tiếp nhận',
                        'filter' => Html::activeTextInput($searchModelNendat, 'search_ngay_tiepnhan', ['class' => 'form-control form-control-sm', 'placeholder' => 'Lọc ngày TN...']),
                        'value' => function ($model) {
                            return $model->nendat ? $model->nendat->ngay_tiepnhan : '';
                        }
                    ],
                    [
                        'attribute' => 'search_phaply_giao_ql',
                        'label' => 'Pháp lý giao quản lý',
                        'filter' => Html::activeTextInput($searchModelNendat, 'search_phaply_giao_ql', ['class' => 'form-control form-control-sm', 'placeholder' => 'Lọc pháp lý...']),
                        'value' => function ($model) {
                            return $model->nendat ? $model->nendat->phap_ly_giao_quan_ly : '';
                        }
                    ],
                    [
                        'attribute' => 'search_dv_duoc_giao_ql',
                        'label' => 'Đơn vị được giao quản lý',
                        'filter' => Html::activeTextInput($searchModelNendat, 'search_dv_duoc_giao_ql', ['class' => 'form-control form-control-sm', 'placeholder' => 'Lọc đơn vị...']),
                        'value' => function ($model) {
                            return $model->nendat ? $model->nendat->don_vi_duoc_giao_quan_ly : '';
                        }
                    ],
                    [
                        'attribute' => 'search_dv_quanly',
                        'label' => 'Đơn vị hiện đang quản lý',
                        'filter' => Html::activeTextInput($searchModelNendat, 'search_dv_quanly', ['class' => 'form-control form-control-sm', 'placeholder' => 'Lọc đơn vị...']),
                        'value' => function ($model) {
                            return $model->nendat ? $model->nendat->dv_quanly : '';
                        }
                    ],
                    [
                        'attribute' => 'search_quyetdinh',
                        'label' => 'Quyết định bố trí tái định cư',
                        'filter' => Html::activeTextInput($searchModelNendat, 'search_quyetdinh', ['class' => 'form-control form-control-sm', 'placeholder' => 'Lọc quyết định...']),
                        'value' => function ($model) {
                            return $model->nendat ? $model->nendat->quyetdinh : '';
                        }
                    ],
                   
                    [
                        'attribute' => 'search_ngay_bangiao',
                        'label' => 'Ngày bàn giao',
                        'filter' => Html::activeTextInput($searchModelNendat, 'search_ngay_bangiao', ['class' => 'form-control form-control-sm', 'placeholder' => 'Lọc ngày BG...']),
                        'value' => function ($model) {
                            return $model->nendat ? $model->nendat->ngay_bangiao : '';
                        }
                    ],
                    [
                        'attribute' => 'search_dv_bangiao',
                        'label' => 'Đơn vị bàn giao',
                        'filter' => Html::activeTextInput($searchModelNendat, 'search_dv_bangiao', ['class' => 'form-control form-control-sm', 'placeholder' => 'Lọc đơn vị...']),
                        'value' => function ($model) {
                            return $model->nendat ? $model->nendat->dv_bangiao : '';
                        }
                    ],
                    [
                        'label' => 'Hình thức HĐ',
                        'filter' => Html::activeTextInput($searchModelNendat, 'search_hinhthuc_hd', ['class' => 'form-control form-control-sm', 'placeholder' => 'Lọc hình thức...']),
                        'value' => function ($model) {
                            return $model->nendat ? $model->nendat->d_hinhthuc_hd : '';
                        }
                    ],
                    [
                        'label' => 'Giá trị HĐ',
                        'contentOptions' => ['class' => 'text-end'],
                        'value' => function ($model) {
                            return ($model->nendat && is_numeric($model->nendat->d_giatri_hd)) ? number_format($model->nendat->d_giatri_hd, 0, ',', '.') : '';
                        }
                    ],
                    [
                        'label' => 'Đã thu',
                        'contentOptions' => ['class' => 'text-end'],
                        'value' => function ($model) {
                            return ($model->nendat && is_numeric($model->nendat->d_sotien_thu)) ? number_format($model->nendat->d_sotien_thu, 0, ',', '.') : '';
                        }
                    ],
                    [
                        'label' => 'Còn lại',
                        'contentOptions' => ['class' => 'text-end'],
                        'value' => function ($model) {
                            return ($model->nendat && is_numeric($model->nendat->d_sotien_conlai)) ? number_format($model->nendat->d_sotien_conlai, 0, ',', '.') : '';
                        }
                    ],
                    [
                        'label' => 'Tiến độ',
                        'format' => 'raw',
                        'hAlign' => 'center',
                        'contentOptions' => ['class' => 'text-center'],
                        'value' => function ($model) {
                            if (!$model->nendat) return '';
                            return $model->nendat->tiendo->ten;
                        }
                    ],
                    [
                        'label' => 'Tài liệu',
                        'format' => 'raw',
                        'value' => function ($model) {
                            $files = SysFiles::find()->where([
                                'object_id' => $model->id,
                                'object_type' => ResettlementProcess::class,
                                'group_code' => 'KY_HOP_DONG'
                            ])->all();
                            $links = [];
                            foreach ($files as $file) {
                                $links[] = Html::a('<i class="fa fa-download"></i> ' . Html::encode($file->file_name), ['download-file', 'id' => $file->id], ['data-pjax' => 0, 'target' => '_blank']);
                            }
                            return implode('<br>', $links);
                        }
                    ],
                    [
                        'attribute' => 'status',
                        'label' => 'Trạng thái',
                        'format' => 'raw',
                        'filter' => Html::activeDropDownList($searchModelNendat, 'search_status', $statusOptions, ['class' => 'form-select form-select-sm', 'prompt' => 'Tất cả']),
                        'value' => function($model) {
                            $labels = [
                                'contractSigning' => 'Chờ ký hợp đồng',
                                'contractSigned' => 'Đã ký hợp đồng',
                                'allocated' => 'Đã phân bổ',
                                'cancelled' => 'Không ký hợp đồng'
                            ];
                            $text = $labels[$model->status] ?? $model->status;
                            $class = 'badge bg-info';
                            if($model->status == 'allocated') $class = 'badge bg-success';
                            if($model->status == 'contractSigned') $class = 'badge bg-primary';
                            if($model->status == 'contractSigning') $class = 'badge bg-warning';
                            if($model->status == 'cancelled') $class = 'badge bg-secondary';
                            return "<span class='{$class}'>{$text}</span>";
                        }
                    ],
                    [
                        'class' => 'kartik\grid\ActionColumn',
                        'template' => '{update}',
                        'buttons' => [
                            'update' => function ($url, $model) {
                                return Html::a('<i class="fa fa-edit"></i>', ['update', 'id' => $model->id], [
                                    'class' => 'btn btn-sm btn-primary',
                                    'role' => 'modal-remote',
                                    'title' => 'Cập nhật hồ sơ',
                                    'data-toggle' => 'tooltip'
                                ]);
                            }
                        ]
                    ]
                ],
                'responsive' => true,
                'hover' => true,
                'panel' => false,
            ]); ?>
        </div>
    </div>

    <?php Pjax::end(); ?>
</div>
<?php Modal::begin([
    "id" => "ajaxCrudModal",
    "size" => Modal::SIZE_LARGE,
    "footer" => "",
]) ?>
<?php Modal::end(); ?>
