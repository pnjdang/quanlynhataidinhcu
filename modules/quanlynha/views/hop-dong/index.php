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
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Quản lý Hợp đồng & Bàn giao';
$this->params['breadcrumbs'][] = $this->title;

CrudAsset::register($this);

?>
<div class="hop-dong-index">
    <div class="block block-themed">
        <div class="block-header bg-primary-dark">
            <h3 class="block-title">
                <i class="fa fa-search me-2"></i> Tìm kiếm
            </h3>
        </div>
        <div class="block-content">
            <form method="get" action="<?= Url::to(['index']) ?>">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Tên hộ dân</label>
                        <?= Html::textInput('search_name', Yii::$app->request->get('search_name'), ['class' => 'form-control', 'placeholder' => 'Nhập tên...']) ?>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">CCCD</label>
                        <?= Html::textInput('search_cccd', Yii::$app->request->get('search_cccd'), ['class' => 'form-control', 'placeholder' => 'Nhập CCCD...']) ?>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Căn hộ</label>
                        <?= Html::textInput('search_apartment', Yii::$app->request->get('search_apartment'), ['class' => 'form-control', 'placeholder' => 'Số hiệu căn...']) ?>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Trạng thái</label>
                         <?= Html::dropDownList('search_status', Yii::$app->request->get('search_status'), [
                            'contractSigning' => 'Chờ ký hợp đồng',
                            'contractSigned' => 'Đã ký hợp đồng',
                            'allocated' => 'Đã phân bổ',
                            'cancelled' => 'Không ký hợp đồng'
                         ], ['class' => 'form-select', 'prompt' => '- Tất cả -']) ?>
                    </div>
                    <div class="col-md-12 mb-3">
                        <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-search"></i> Tìm kiếm</button>
                        <a href="<?= Url::to(['index']) ?>" class="btn btn-secondary btn-sm"><i class="fa fa-sync"></i> Làm mới</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="block block-themed">
        <div class="block-header bg-primary-dark">
            <h3 class="block-title">
                <i class="fa fa-list me-2"></i> Danh sách hồ sơ
            </h3>
        </div>
        <div class="block-content">
            <?php Pjax::begin(['id' => 'pjax-hopdong', 'timeout' => false, 'enablePushState' => false]); ?>
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'columns' => [
                    ['class' => 'kartik\grid\SerialColumn'],
                    [
                        'attribute' => 'process_id',
                        'label' => 'Mã định danh',
                    ],
                    [
                        'attribute' => 'ho_dan_id',
                        'label' => 'Hộ dân',
                        'format' => 'raw',
                        'value' => function ($model) {
                            return $model->hoDan ? Html::a($model->hoDan->ten, ['/quanly/ho-dan/view', 'id' => $model->ho_dan_id], ['target' => '_blank', 'data-pjax' => 0]) : '-';
                        }
                    ],
                    [
                        'label' => 'CCCD',
                        'value' => function ($model) {
                            return $model->hoDan ? $model->hoDan->cccd : '-';
                        }
                    ],
                     [
                        'attribute' => 'canho_id',
                        'label' => 'Chung cư',
                        'hAlign' => 'center',  // Thêm để canh giữa tiêu đề cột
                        'format' => 'raw',
                        'value' => function ($model) {
                            return ($model->canho && isset($model->canho->chungcu)) ? Html::encode($model->canho->chungcu->ten_chungcu) : '-';
                        }
                    ],
                    [
                        'attribute' => 'canho_id',
                        'label' => 'Căn hộ',
                        'hAlign' => 'center',  // Thêm để canh giữa tiêu đề cột
                        'format' => 'raw',
                        'value' => function ($model) {
                            return ($model->canho) ? Html::a($model->canho->sohieu_can, ['/quanly/can-ho/view', 'id' => $model->canho_id], ['target' => '_blank', 'data-pjax' => 0]) : '-';
                        }
                    ],
                    [ 
                        'attribute' => 'nendat_id',
                        'label' => 'Khu TĐC',
                        'hAlign' => 'center',  // Thêm để canh giữa tiêu đề cột
                        'contentOptions' => ['class' => 'text-center'],  // Thêm để canh giữa nội dung cột
                        'format' => 'raw',
                        'value' => function ($model) {
                            return ($model->nendat && isset($model->nendat->khuTdc)) ? Html::encode($model->nendat->khuTdc->ten_khu) : '-';
                        }
                    ],
                    [ 
                        'attribute' => 'nendat_id',
                        'label' => 'Nền đất',
                        'hAlign' => 'center',  // Thêm để canh giữa tiêu đề cột
                        'contentOptions' => ['class' => 'text-center'],  // Thêm để canh giữa nội dung cột
                        'format' => 'raw',
                        'value' => function ($model) {
                            return $model->nendat ? Html::a($model->nendat->ma_dinhdanh, ['/quanly/nen-dat/view', 'id' => $model->nendat_id], ['target' => '_blank', 'data-pjax' => 0]) : '-';
                        }
                    ],
                    [
                        'label' => 'Hình thức HĐ',
                        'value' => function ($model) {
                            $asset = $model->canho ?? $model->nendat;
                            return $asset ? $asset->d_hinhthuc_hd : '';
                        }
                    ],
                    [
                        'label' => 'Giá trị HĐ',
                        'contentOptions' => ['class' => 'text-end'],
                        'value' => function ($model) {
                            $asset = $model->canho ?? $model->nendat;
                            return ($asset && is_numeric($asset->d_giatri_hd)) ? number_format($asset->d_giatri_hd, 0, ',', '.') . ' vnđ' : '';
                        }
                    ],
                    [
                        'label' => 'Đã thu',
                        'contentOptions' => ['class' => 'text-end'],
                        'value' => function ($model) {
                            $asset = $model->canho ?? $model->nendat;
                            return ($asset && is_numeric($asset->d_sotien_thu)) ? number_format($asset->d_sotien_thu, 0, ',', '.') . ' vnđ' : '';
                        }
                    ],
                    [
                        'label' => 'Còn lại',
                        'contentOptions' => ['class' => 'text-end'],
                        'value' => function ($model) {
                            $asset = $model->canho ?? $model->nendat;
                            return ($asset && is_numeric($asset->d_sotien_conlai)) ? number_format($asset->d_sotien_conlai, 0, ',', '.') . ' vnđ' : '';
                        }
                    ],
                    [
                        'label' => 'Bàn giao',
                        'format' => 'raw',
                        'hAlign' => 'center',
                        'contentOptions' => ['class' => 'text-center'],
                        'value' => function ($model) {
                            $asset = $model->canho ?? $model->nendat;
                            if (!$asset) return '';
                            return $asset->d_bangiao == 1 
                                ? '<span class="badge bg-success">Đã bàn giao</span>' 
                                : '<span class="badge bg-secondary">Chưa bàn giao</span>';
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
            <?php Pjax::end(); ?>
        </div>
    </div>
</div>
<?php Modal::begin([
    "id" => "ajaxCrudModal",
    "size" => Modal::SIZE_LARGE,
    "footer" => "", 
]) ?>
<?php Modal::end(); ?>
