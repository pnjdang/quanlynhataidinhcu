<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\widgets\ActiveForm;
use app\widgets\crud\CrudAsset;
use yii\bootstrap5\Modal;
use yii\widgets\Pjax;
use app\modules\commons\models\SysFiles;
use app\modules\commons\models\ResettlementProcess;
use app\modules\services\QuytrinhService;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\DotDangky */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Phê duyệt hồ sơ: ' . $model->ten;
$this->params['breadcrumbs'][] = ['label' => 'Danh sách đợt đăng ký', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

CrudAsset::register($this);

$statuses = QuytrinhService::getStatusStep4();
$statusLabels = [
    'awaitingApproval' => 'Chờ phê duyệt',
    'contractSigning' => 'Ký hợp đồng',
    'rejected' => 'Từ chối',
    'cancelled' => 'Không ký hợp đồng',
    'completed' => 'Hoàn thành',
    'awaitingRegistration' => 'Chờ đăng ký',
    'allocated' => 'Đã phân bổ',
    'contractSigned' => 'Đã ký hợp đồng',
];
$statusOptions = [];
foreach ($statuses as $status) {
    $statusOptions[$status] = isset($statusLabels[$status]) ? $statusLabels[$status] : $status;
}
?>

<div class="pheduyet-index">

<div class="block block-themed">
        <div class="block-header bg-primary-dark">
            <h3 class="block-title">
                <i class="fa fa-search me-2"></i> Tìm kiếm
            </h3>
        </div>
        
        <div class="block-content">
            <form method="get" action="<?= Url::to(['pheduyet', 'id' => $model->id]) ?>">
                <?= Html::hiddenInput('id', $model->id) ?>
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
                        <?= Html::dropDownList('search_status', Yii::$app->request->get('search_status'), $statusOptions, ['class' => 'form-select', 'prompt' => '- Tất cả -']) ?>
                    </div>
                    <div class="col-md-12 mb-3">
                        <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-search"></i> Tìm kiếm</button>
                        <a href="<?= Url::to(['pheduyet', 'id' => $model->id]) ?>" class="btn btn-secondary btn-sm"><i class="fa fa-sync"></i> Làm mới</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <div class="block block-themed">
        <div class="block-header bg-primary-dark">
            <h3 class="block-title">
                <i class="fa fa-list me-2"></i> Phê duyệt danh sách bố trí tái định cư
            </h3>
            <div class="block-options">
                <?= Html::a('<i class="fa fa-arrow-left"></i> Quay lại', ['index'], ['class' => 'btn btn-sm btn-secondary']) ?>
            </div>
        </div>
        
        <div class="block-content">
            <?php Pjax::begin(['id' => 'pjax-pheduyet', 'timeout' => false, 'enablePushState' => false]); ?>
            <!-- Bảng dữ liệu -->
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'columns' => [
                    [
                        'class' => 'kartik\grid\SerialColumn',
                        'width' => '40px',
                    ],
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
                        'label' => 'Tên chung cư',
                        'value' => function ($model) {
                            // show chungcu name via canho relation
                            return ($model->canho && isset($model->canho->chungcu)) ? $model->canho->chungcu->ten_chungcu : '-';
                        }
                    ],
                    [
                        'attribute' => 'floor',
                        'label' => 'Tầng',
                    ],
                    [
                        'attribute' => 'unit',
                        'label' => 'Mã căn hộ',
                    ],
                    [
                        'label' => 'Tài liệu',
                        'format' => 'raw',
                        'value' => function ($model) {
                            $files = SysFiles::find()->where([
                                'object_id' => $model->id,
                                'object_type' => ResettlementProcess::class,
                                'group_code' => 'PHE_DUYET'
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
                                'awaitingApproval' => 'Chờ phê duyệt',
                                'contractSigning' => 'Ký hợp đồng',
                                'rejected' => 'Từ chối',
                                'cancelled' => 'Không ký hợp đồng',
                                'completed' => 'Hoàn thành',
                                'awaitingRegistration' => 'Chờ đăng ký',
                                'allocated' => 'Đã phân bổ'
                            ];
                            $labelText = isset($labels[$model->status]) ? $labels[$model->status] : $model->status;
                            return '<span class="badge bg-' . $model->status . '">' . $labelText . '</span>';
                        }
                    ],
                    [
                        'label' => 'Hành động',
                        'format' => 'raw',
                        'width' => '180px',
                        'value' => function ($model) {
                            $btnUpload = Html::a('<i class="fa fa-upload"></i>', ['upload-process', 'id' => $model->id], [
                                'class' => 'btn btn-sm btn-info ms-1',
                                'role' => 'modal-remote',
                                'title' => 'Quản lý tài liệu',
                                'data-toggle' => 'tooltip'
                            ]);

                            if ($model->status !== 'awaitingApproval') {
                                $btnApprove = Html::button('<i class="fa fa-check-square"></i>', [
                                    'class' => 'btn btn-sm btn-secondary',
                                    'disabled' => true,
                                    'title' => 'Hồ sơ đã duyệt',
                                    'data-toggle' => 'tooltip'
                                ]);
                            } else {
                                $btnApprove = Html::a('<i class="fa fa-edit"></i>', ['approve-process', 'id' => $model->id], [
                                    'class' => 'btn btn-sm btn-primary',
                                    'role' => 'modal-remote',
                                    'title' => 'Cập nhật trạng thái',
                                    'data-toggle' => 'tooltip'
                                ]);
                            }
                            return $btnApprove . $btnUpload;
                        }
                    ]
                ],
                'responsive' => true,
                'hover' => true,
                'panel' => false, // Tắt panel mặc định của kartik để dùng layout custom bên trên
            ]); ?>
            <?php Pjax::end(); ?>
        </div>
    </div>
</div>

<?php Modal::begin([
    "id" => "ajaxCrudModal",
    "size" => Modal::SIZE_DEFAULT,
    "footer" => "", 
]) ?>
<?php Modal::end(); ?>