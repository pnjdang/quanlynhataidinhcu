<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\DotDangky */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Phê duyệt hồ sơ: ' . $model->ten;
$this->params['breadcrumbs'][] = ['label' => 'Danh sách đợt đăng ký', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="pheduyet-index">
    
    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>
    
    <div class="block block-themed">
        <div class="block-header bg-primary-dark">
            <h3 class="block-title">
                <i class="fa fa-check-circle me-2"></i> Phê duyệt danh sách bố trí tái định cư
            </h3>
            <div class="block-options">
                <?= Html::a('<i class="fa fa-arrow-left"></i> Quay lại', ['index'], ['class' => 'btn btn-sm btn-secondary']) ?>
            </div>
        </div>
        
        <div class="block-content">
            <!-- Bảng dữ liệu -->
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'columns' => [
                    [
                        'class' => 'kartik\grid\SerialColumn',
                        'width' => '40px',
                    ],
                    [
                        'attribute' => 'ho_dan_id',
                        'label' => 'Hộ dân',
                        'value' => function ($model) {
                            return $model->hoDan ? $model->hoDan->ten : '-';
                        }
                    ],
                    [
                        'label' => 'CCCD',
                        'value' => function ($model) {
                            return $model->hoDan ? $model->hoDan->cccd : '-';
                        }
                    ],
                    [
                        'attribute' => 'apartment_id',
                        'label' => 'Căn hộ / Nền',
                        'value' => function ($model) {
                            // Hiển thị số hiệu căn hộ nếu có relation, hoặc ID
                            return $model->apartment ? $model->apartment->sohieu_can : $model->apartment_id;
                        }
                    ],
                    'floor',
                    'unit',
                    [
                        'attribute' => 'status',
                        'label' => 'Trạng thái',
                        'format' => 'raw',
                        'value' => function($model) {
                            $labels = [
                                'awaitingApproval' => 'Chờ phê duyệt',
                                'contractSigning' => 'Ký hợp đồng',
                                'rejected' => 'Từ chối',
                                'cancelled' => 'Đã hủy',
                                'completed' => 'Hoàn thành',
                                'approved' => 'Đã phê duyệt'
                            ];
                            $labelText = isset($labels[$model->status]) ? $labels[$model->status] : $model->status;
                            return '<span class="badge bg-' . $model->status . '">' . $labelText . '</span>';
                        }
                    ],
                    [
                        'label' => 'Tài liệu đính kèm',
                        'format' => 'raw',
                        'value' => function ($model) {
                            return Html::fileInput('file_' . $model->id, null, ['class' => 'form-control form-control-sm']);
                        }
                    ],
                    [
                        'label' => 'Thao tác',
                        'format' => 'raw',
                        'value' => function ($model) {
                            $approveBtn = Html::submitButton('<i class="fa fa-check"></i>', [
                                'class' => 'btn btn-sm btn-success',
                                'name' => 'btn_action',
                                'value' => 'approve_' . $model->id,
                                'title' => 'Phê duyệt',
                                'onclick' => "return confirm('Phê duyệt hồ sơ này?');"
                            ]);
                            $rejectBtn = Html::submitButton('<i class="fa fa-times"></i>', [
                                'class' => 'btn btn-sm btn-danger',
                                'name' => 'btn_action',
                                'value' => 'reject_' . $model->id,
                                'title' => 'Từ chối',
                                'onclick' => "return confirm('Từ chối hồ sơ này?');"
                            ]);
                            return '<div class="d-flex" style="gap: 3px">' . $approveBtn . $rejectBtn . '</div>';
                        }
                    ]
                ],
                'responsive' => true,
                'hover' => true,
                'panel' => false, // Tắt panel mặc định của kartik để dùng layout custom bên trên
            ]); ?>
        </div>
    </div>
    
    <?php ActiveForm::end(); ?>
</div>