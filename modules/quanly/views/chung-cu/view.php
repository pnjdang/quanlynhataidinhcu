<?php

use yii\helpers\Html;
use yii\helpers\Url;
use app\assets\LeafletAsset;
use app\modules\services\AuthService;
use app\modules\commons\models\SysFiles;
use app\modules\danhmuc\models\DmTiendobotri;
use app\modules\danhmuc\models\DmHinhthucbotri;
use app\modules\quanly\models\CanHoSearch;
use app\widgets\gridview\GridView;
use app\widgets\export\ExportMenu;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\widgets\ActiveForm;

LeafletAsset::register($this);

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\ChungCu */

$requestedAction = Yii::$app->requestedAction;
$controller = $requestedAction->controller;
$label = $controller->label;

$this->title = $label[$requestedAction->id] . ' ' . $controller->title;
$this->params['breadcrumbs'][] = ['label' => $label['index'] . ' ' . $controller->title, 'url' => Url::to(['index'])];
$this->params['breadcrumbs'][] = $this->title;

$images = SysFiles::find()->where([
    'object_id' => $model->id,
    'object_type' => app\modules\quanly\models\ChungCu::class,
    'group_code' => 'CHUNG_CU_HINHANH'
])->all();
?>
<style>
    .table-detail th {
        background-color: #f8f9fa;
        width: 35%;
        color: #495057;
        font-weight: 600;
        vertical-align: middle;
    }
    .table-detail td {
        vertical-align: middle;
    }
</style>

<div class="row">
    <div class="col-lg-12">
        <div class="block block-themed">
            <div class="block-header">
                <h3 class="block-title">Thông tin chi tiết: <?= Html::encode($model->ten_chungcu) ?></h3>
                <div class="block-options">
                    <?= Html::a('<i class="fa fa-history me-1"></i> Lịch sử thay đổi', ['/version/index', 'table' => $model::tableName(), 'id' => $model->id], ['class' => 'btn btn-sm btn-alt-info']) ?>
                </div>
            </div>
            <div class="block-content">
                <div class="row">
                    <!-- Cột trái: Thông tin chung & Số liệu -->
                    <div class="col-md-7">
                        <h5 class="fw-bold text-primary mb-3"><i class="fa fa-info-circle me-1"></i> Thông tin chung</h5>
                        <table class="table table-bordered table-sm table-detail mb-4">
                            <tbody>
                                <tr><th>Tên chung cư</th><td class="fw-bold text-primary"><?= Html::encode($model->ten_chungcu) ?></td></tr>
                                <tr><th>Dự án TĐC</th><td><?= Html::encode($model->duan ? $model->duan->ten : '') ?></td></tr>
                                <tr><th>Mã định danh</th><td><?= Html::encode($model->ma_dinhdanh) ?></td></tr>
                                <tr><th>Đơn vị quản lý</th><td><?= Html::encode($model->donvi_quanly) ?></td></tr>
                                <tr><th>Năm bàn giao</th><td><?= Html::encode($model->nam_bangiao) ?></td></tr>
                                <tr><th>Nguồn vốn</th><td><?= Html::encode($model->nguonvon_id ? $model->nguonvon->ten : '') ?></td></tr>
                            </tbody>
                        </table>

                        <h5 class="fw-bold text-primary mb-3"><i class="fa fa-map-marker-alt me-1"></i> Thông tin địa chỉ</h5>
                        <table class="table table-bordered table-sm table-detail mb-4">
                            <tbody>
                                <tr><th>Địa chỉ hiện tại</th>
                                    <td>
                                        <?php 
                                            $address = array_filter([$model->so_nha, $model->ten_duong, $model->phuongxa ? $model->phuongxa->ten : '']);
                                            echo Html::encode(implode(', ', $address));
                                        ?>
                                    </td>
                                </tr>
                                <tr><th>Địa chỉ cũ</th>
                                    <td>
                                        <?php 
                                            $oldAddress = array_filter([$model->ten_px_cu, $model->ten_qh_cu, $model->ten_tp_cu]);
                                            echo Html::encode(implode(', ', $oldAddress));
                                        ?>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <h5 class="fw-bold text-primary mb-3"><i class="fa fa-chart-pie me-1"></i> Quy mô & Số lượng</h5>
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <table class="table table-bordered table-sm table-detail">
                                    <tbody>
                                        <tr><th style="width: 30%;">Số block/khối</th><td class="text-end"><?= Html::encode($model->block) ?></td></tr>
                                        <tr><th>Số tầng</th><td class="text-end"><?= Html::encode($model->sotang) ?></td></tr>
                                        <tr><th>Tổng số căn hộ</th><td class="text-end fw-bold"><?= number_format($countCanHo) ?></td></tr>
                                        <tr>
                                            <th style="width: 30%;">Đã bố trí</th><td class="text-end fw-bold text-primary"><?= number_format($countCanHoDaBoTri) ?></td>
                                        </tr>
                                        <tr><th style="width: 30%;">Còn trống</th><td class="text-end fw-bold text-success"><?= number_format($countCanHoDaBoTri + $countCanHoChuaBoTri) ?></td></tr>
                                        <tr><th style="width: 30%;">Đã có quyết định</th><td class="text-end"><?= number_format($countCanHoDaBanGiao) ?></td></tr>
                                        <tr><th style="width: 30%;">Chưa có quyết định</th><td class="text-end"><?= number_format($countCanHoChuaBoTri) ?></td></tr>
                                    </tbody>
                                </table>
                            </div>
                            
                        </div>

                        <h5 class="fw-bold text-primary mb-3"><i class="fa fa-file-alt me-1"></i> Thông tin khác</h5>
                        <table class="table table-bordered table-sm table-detail mb-4">
                            <tbody>
                                <tr><th>Tiện ích</th>
                                    <td>
                                        <?php 
                                        if ($model->tienich) {
                                            $tags = array_map('trim', explode(',', $model->tienich));
                                            foreach ($tags as $tag) {
                                                echo Html::tag('span', Html::encode($tag), ['class' => 'badge bg-info me-1']);
                                            }
                                        }
                                        ?>
                                    </td>
                                </tr>
                                <tr><th>Ghi chú</th><td><?= nl2br(Html::encode($model->ghichu)) ?></td></tr>
                                <tr><th>Người tạo</th><td><?= Html::encode($model->createdUser ? $model->createdUser->username : $model->created_by) ?></td></tr>
                                <tr><th>Ngày tạo</th><td><?= $model->created_at ? Yii::$app->formatter->asDate($model->created_at, 'php:d/m/Y H:i:s') : '' ?></td></tr>
                                <tr><th>Người sửa</th><td><?= Html::encode($model->updatedUser ? $model->updatedUser->username : $model->updated_by) ?></td></tr>
                                <tr><th>Ngày sửa</th><td><?= $model->updated_at ? Yii::$app->formatter->asDate($model->updated_at, 'php:d/m/Y H:i:s') : '' ?></td></tr>
                            </tbody>
                        </table>

                        <h5 class="fw-bold text-primary mb-3"><i class="fa fa-project-diagram me-1"></i> Các dự án đã được phân bổ</h5>
                        <?php
                        $allocatedProjectsRaw = (new \yii\db\Query())
                            ->select(['d.id as duan_id', 'd.ten as duan_ten', 'd.ma as duan_ma', 'dd.id as dot_id', 'dd.ten as dot_ten'])
                            ->from('duan_dtc d')
                            ->innerJoin('dot_dangky dd', 'dd.duan_id = d.id')
                            ->innerJoin('dot_canho dc', 'dc.dot_id = dd.id')
                            ->innerJoin('can_ho ch', 'ch.id = dc.canho_id')
                            ->where(['ch.chungcu_id' => $model->id])
                            ->distinct()
                            ->all();
                        
                        $allocatedProjects = [];
                        foreach ($allocatedProjectsRaw as $row) {
                            $dId = $row['duan_id'];
                            if (!isset($allocatedProjects[$dId])) {
                                $allocatedProjects[$dId] = [
                                    'id' => $row['duan_id'],
                                    'ma' => $row['duan_ma'],
                                    'ten' => $row['duan_ten'],
                                    'dots' => []
                                ];
                            }
                            $allocatedProjects[$dId]['dots'][] = [
                                'id' => $row['dot_id'],
                                'ten' => $row['dot_ten']
                            ];
                        }
                        $allocatedProjects = array_values($allocatedProjects);
                        ?>
                        <?php if (!empty($allocatedProjects)): ?>
                            <table class="table table-bordered table-sm mb-4">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center" style="width: 50px;">STT</th>
                                        <th>Mã dự án</th>
                                        <th>Tên dự án</th>
                                        <th>Đợt đăng ký</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($allocatedProjects as $index => $project): ?>
                                        <tr>
                                            <td class="text-center"><?= $index + 1 ?></td>
                                            <td><?= Html::encode($project['ma']) ?></td>
                                            <td>
                                                <?= Html::a(Html::encode($project['ten']), ['/quanly/duan-dtc/view', 'id' => $project['id']], [
                                                    'target' => '_blank', 
                                                    'data-pjax' => 0,
                                                    'class' => 'text-decoration-none fw-semibold'
                                                ]) ?>
                                            </td>
                                            <td>
                                                <?php
                                                $dotLinks = array_map(function($dot) {
                                                    return Html::a(Html::encode($dot['ten']), ['/quanly/dot-dangky/view', 'id' => $dot['id']], [
                                                        'target' => '_blank',
                                                        'role' => 'modal-remote',
                                                        'data-pjax' => 0,
                                                        'class' => 'text-decoration-none'
                                                    ]);
                                                }, $project['dots']);
                                                echo implode('<br>', $dotLinks);
                                                ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="alert alert-light border text-center text-muted mb-4">
                                Chưa có dự án nào được phân bổ tại chung cư này.
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Cột phải: Bản đồ và Hình ảnh -->
                    <div class="col-md-5">
                        <h5 class="fw-bold text-primary mb-3"><i class="fa fa-map me-1"></i> Vị trí trên bản đồ</h5>
                        <div id="map" style="width: 100%; height: 350px; margin-bottom: 10px; border: 1px solid #ddd; border-radius: 4px;"></div>
                        <div class="p-3 bg-light text-center mb-3">
                            <div class="row mb-0">
                                <div class="col-6 border-end">
                                    <small class="text-muted fw-bold d-block text-uppercase mb-1">Vĩ độ</small>
                                    <span id="view-lat" class="fw-semibold text-dark"><?= Html::encode($model->lat) ?></span>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted fw-bold d-block text-uppercase mb-1">Kinh độ</small>
                                    <span id="view-long" class="fw-semibold text-dark"><?= Html::encode($model->long) ?></span>
                                </div>
                            </div>
                        </div>

                        <?php if (!empty($images)): ?>
                        <h5 class="fw-bold text-primary mb-3"><i class="fa fa-images me-1"></i> Hình ảnh thực tế</h5>
                        <div class="row">
                            <?php foreach ($images as $img): ?>
                                <div class="col-4 mb-3">
                                    <a href="javascript:void(0)" class="image-lightbox" data-bs-toggle="modal" data-bs-target="#lightboxModal" data-src="<?= Url::to('@web/' . $img->file_path) ?>">
                                        <?= Html::img(Url::to('@web/' . $img->file_path), ['class' => 'img-thumbnail w-100 shadow-sm', 'style' => 'height: 100px; object-fit: cover; cursor: pointer;']) ?>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Lightbox Modal -->
                        <div class="modal fade" id="lightboxModal" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-xl">
                                <div class="modal-content bg-transparent border-0 shadow-none">
                                    <div class="modal-header border-0 pb-0">
                                        <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal" aria-label="Close" style="filter: invert(1) grayscale(100%) brightness(200%);"></button>
                                    </div>
                                    <div class="modal-body text-center pt-0">
                                        <img id="lightboxImage" src="" class="img-fluid rounded shadow" style="max-height: 85vh;">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php else: ?>
                        <div class="alert alert-light border border-light text-center">
                            <i class="fa fa-image text-muted d-block mb-2" style="font-size: 2rem;"></i>
                            <span class="text-muted">Chưa có hình ảnh thực tế</span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

        </div>
    </div>

    <div class="col-lg-12">
        <div class="block block-themed">
            <div class="block-header">
                <h3 class="block-title">Danh sách căn hộ</h3>
            </div>
            <div class="block-content">
                                <?php 
                $tiendoList = ArrayHelper::map(DmTiendobotri::find()->all(), 'id', 'ten');
                $hinhthucbotriList = ArrayHelper::map(DmHinhthucbotri::find()->where(['status' => 1])->orderBy('ten')->all(), 'id', 'ten');
                $form = ActiveForm::begin([
                'action' => ['view', 'id' => $model->id],
                'method' => 'get',
                'options' => [
                    'data-pjax' => 1,
                    'data-pjax-container' => 'canho-pjax-container'
                ],
            ]); ?>
            <div class="row">
                <div class="col-md-3 mb-3">
                    <?= $form->field($searchModel, 'sohieu_can')->textInput(['placeholder' => 'Số hiệu căn...'])->label('Số hiệu căn') ?>
                </div>

                <div class="col-md-3 mb-3">
                    <?= $form->field($searchModel, 'hinhthucbotri_id')->widget(Select2::class, [
                        'data' => $hinhthucbotriList,
                        'options' => ['placeholder' => '-- Chọn hình thức --'],
                        'pluginOptions' => [
                            'allowClear' => true,
                        ],
                    ])->label('Hình thức bố trí') ?>
                </div>

                <div class="col-md-3 mb-3">
                    <?= $form->field($searchModel, 'tiendo_id')->widget(Select2::class, [
                        'data' => $tiendoList,
                        'options' => ['placeholder' => '-- Chọn tiến độ --'],
                        'pluginOptions' => [
                            'allowClear' => true,
                        ],
                    ])->label('Tiến độ bố trí') ?>
                </div>

                <div class="col-md-3 mb-3">
                     <label class="control-label">Diện tích (m²)</label>
                    <div class="input-group">
                        <?= Html::activeTextInput($searchModel, 'dientich_from', ['class' => 'form-control', 'type' => 'number', 'placeholder' => 'Từ']) ?>
                        <span class="input-group-text">-</span>
                        <?= Html::activeTextInput($searchModel, 'dientich_to', ['class' => 'form-control', 'type' => 'number', 'placeholder' => 'Đến']) ?>
                    </div>
                </div>

                <div class="col-md-12 pb-3">
                    <?= Html::submitButton('<i class="fa fa-search"></i> Tìm kiếm', ['class' => 'btn btn-primary btn-sm']) ?>
                    <?= Html::a('<i class="fa fa-sync"></i> Làm mới', ['view', 'id' => $model->id], ['class' => 'btn btn-secondary btn-sm']) ?>
                </div>
            </div>
            <?php ActiveForm::end(); ?>


                <?php
                $gridColumns = [
                    ['class' => 'kartik\grid\SerialColumn', 'width' => '50px'],
                    [
                        'attribute' => 'sohieu_can',
                        'label' => 'Số hiệu căn',
                        'format' => 'raw',
                        'value' => function($model) {
                            return Html::tag('span', Html::encode($model->sohieu_can), ['class' => 'fw-bold text-primary']);
                        }
                    ],
                    // [
                    //     'attribute' => 'ma_dinhdanh',
                    //     'label' => 'Mã định danh',
                    // ],
                    [
                        'attribute' => 'tang',
                        'label' => 'Tầng',
                        'headerOptions' => ['class' => 'text-center'],
                        'contentOptions' => ['class' => 'text-center'],
                    ],
                    [
                        'attribute' => 'khoi',
                        'label' => 'Khối/Block',
                        'headerOptions' => ['class' => 'text-center'],
                        'contentOptions' => ['class' => 'text-center'],
                    ],
                    [
                        'attribute' => 'dientich',
                        'label' => 'Diện tích (m²)',
                        'hAlign' => 'right',
                    ],
                    [   
                        'attribute' => 'hinhthucbotri_id',
                        'label' => 'Hình thức bố trí',
                        'headerOptions' => ['class' => 'text-center'],
                        'contentOptions' => ['class' => 'text-center'],
                        'filter' => $hinhthucbotriList,
                        'value' => function ($model) {
                            return $model->hinhthucbotri ? $model->hinhthucbotri->ten : ($model->hinhthuc_botri ?: '');
                        }
                    ],
                    
                    [
                        'attribute' => 'tiendo_id',
                        'label' => 'Tiến độ',
                        'headerOptions' => ['class' => 'text-center'],
                        'contentOptions' => ['class' => 'text-center'],
                        'filter' => $tiendoList,
                        'value' => function($model) use ($tiendoList) {
                            return $model->tiendo_id ? ($tiendoList[$model->tiendo_id] ?? 'N/A') : '';
                        },
                    ],
                    [
                        'class' => 'kartik\grid\ActionColumn',
                        'header' => 'Thao tác',
                        'template' => '{view}',
                        'width' => '80px',
                        'buttons' => [
                            'view' => function ($url, $model, $key) {
                                return Html::a('<i class="fa fa-eye"></i>', ['/quanly/can-ho/view', 'id' => $model->id], [
                                    'class' => 'btn btn-sm btn-info',
                                    'target' => '_blank',
                                    'data-pjax' => 0,
                                    'title' => 'Xem chi tiết'
                                ]);
                            },
                        ],
                    ],
                ];
                ?>

                <h5 class="fw-bold mb-3"><i class="fa fa-building me-1"></i> Danh sách Căn hộ (<?= $dataProvider->getTotalCount() ?>)</h5>
                <div class="mb-4">
                    <?= GridView::widget([
                        'id' => 'canho-grid',
                        'dataProvider' => $dataProvider,
                        'columns' => $gridColumns,
                        'pjax' => true,
                        'pjaxSettings' => [
                            'options' => [
                                'id' => 'canho-pjax-container',
                                'timeout' => 5000, // Tăng thời gian chờ lên 5 giây để tránh lỗi full load
                                'enablePushState' => false, // Giữ nguyên URL sạch (view?id=...) khi phân trang/lọc
                            ],
                        ],
                        'striped' => true,
                        'hover' => true,
                        'responsive' => true,
                        'panel' => [
                            'type' => 'light',
                            'heading' => false,
                            'before' => false,
                            'after' => false,
                        ],
                        'toolbar' => [
                            ExportMenu::widget([
                                'dataProvider' => $dataProvider,
                                'columns' => $gridColumns,
                                'target' => ExportMenu::TARGET_BLANK,
                                'exportConfig' => [
                                    ExportMenu::FORMAT_TEXT => false,
                                    ExportMenu::FORMAT_HTML => false,
                                    ExportMenu::FORMAT_PDF => false,
                                ],
                                'dropdownOptions' => [
                                    'label' => 'Xuất file',
                                    'class' => 'btn btn-outline-secondary btn-sm',
                                ],
                                'pjaxContainerId' => 'canho-pjax-container', // Ràng buộc ExportMenu với Pjax để không lỗi JS
                            ]),
                        ],
                    ]); ?>
                </div>

                <div class="row mb-3 mt-3">
                    <div class="col-lg-12">
                        <?php if (!Yii::$app->request->isAjax){ ?>
                            <?php if (AuthService::canEditChungCu($model)): ?>
                                <?= Html::a('<i class="fa fa-pen"></i> Cập nhật', ['update', 'id' => $model->id], ['class' => 'btn btn-primary float-start']) ?>
                            <?php endif; ?>
                            <?php if (AuthService::canEditCanHoCore()): ?>
                                <?= Html::a('<i class="fa fa-plus"></i> Thêm căn hộ', ['can-ho/create','chungcu_id'=>$model->id], ['class' => 'btn btn-success float-start ms-2']) ?>
                            <?php endif; ?>
                            <?= Html::a('<i class="fa fa-history me-1"></i> Lịch sử thay đổi', ['/version/index', 'table' => $model::tableName(), 'id' => $model->id], ['class' => 'btn btn-info text-white float-start ms-2']) ?>
                            <?= Html::a('<i class="fa fa-angle-left"></i> Quay lại', ['index'], ['class' => 'btn btn-outline-secondary float-end']) ?>
                        <?php } ?>
                    </div>
                </div>
            </div>
            </div>
        </div>
    </div>
</div>


<script>
    document.addEventListener("DOMContentLoaded", function() {
        var lat = <?= $model->lat ? $model->lat : '10.7769' ?>;
        var long = <?= $model->long ? $model->long : '106.7009' ?>;
        var defaultPos = [lat, long];
        
        var map = L.map('map').setView(defaultPos, 15);

        L.tileLayer('https://bando.tphcm.gov.vn/service/gisp/tile/HCMGIS/{z}/{x}/{y}', {
            attribution: 'Bản đồ TP.HCM',
            maxZoom: 20
        }).addTo(map);

        <?php if($model->lat && $model->long): ?>
        L.marker(defaultPos).addTo(map)
            .bindPopup("<b><?= Html::encode($model->ten_chungcu) ?></b><br><?= Html::encode($model->diachi_full) ?>")
            .openPopup();
        <?php endif; ?>
        
        setTimeout(function(){ map.invalidateSize(); }, 500);

        document.querySelectorAll('.image-lightbox').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                document.getElementById('lightboxImage').src = this.getAttribute('data-src');
            });
        });
    });
</script>