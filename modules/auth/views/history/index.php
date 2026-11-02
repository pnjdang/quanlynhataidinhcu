<?php

use app\widgets\gridview\GridView;
use yii\helpers\Html;
use yii\helpers\Url;
use app\widgets\crud\CrudAsset;
use yii\bootstrap5\Modal;

CrudAsset::register($this);

/* @var $this yii\web\View */
/* @var $searchModel app\modules\auth\models\VersionSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $entityTypes array */
/* @var $stats array */
/* @var $targetMap array */
/* @var $activeType string */

$this->title = 'Quản trị lịch sử thay đổi dữ liệu';
$this->params['breadcrumbs'][] = ['label' => 'Quản trị hệ thống'];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="history-index">
    <!-- 1. Thẻ thống kê tổng quan (4 Stat Cards) -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="block block-rounded block-link-shadow mb-0 text-center p-3 border-start border-primary border-4 shadow-sm bg-white">
                <div class="fs-sm fw-semibold text-uppercase text-muted mb-1">
                    <i class="fa fa-history text-primary me-1"></i> Tổng thao tác
                </div>
                <div class="fs-2 fw-bold text-dark"><?= number_format($stats['total']) ?></div>
                <div class="fs-xs text-muted">Toàn bộ lịch sử hệ thống</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="block block-rounded block-link-shadow mb-0 text-center p-3 border-start border-success border-4 shadow-sm bg-white">
                <div class="fs-sm fw-semibold text-uppercase text-muted mb-1">
                    <i class="fa fa-plus-circle text-success me-1"></i> Tạo mới
                </div>
                <div class="fs-2 fw-bold text-success"><?= number_format($stats['creates']) ?></div>
                <div class="fs-xs text-muted">Khởi tạo bản ghi mới</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="block block-rounded block-link-shadow mb-0 text-center p-3 border-start border-info border-4 shadow-sm bg-white">
                <div class="fs-sm fw-semibold text-uppercase text-muted mb-1">
                    <i class="fa fa-edit text-info me-1"></i> Cập nhật
                </div>
                <div class="fs-2 fw-bold text-info"><?= number_format($stats['updates']) ?></div>
                <div class="fs-xs text-muted">Lần chỉnh sửa dữ liệu</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="block block-rounded block-link-shadow mb-0 text-center p-3 border-start border-danger border-4 shadow-sm bg-white">
                <div class="fs-sm fw-semibold text-uppercase text-muted mb-1">
                    <i class="fa fa-trash-alt text-danger me-1"></i> Đã xóa
                </div>
                <div class="fs-2 fw-bold text-danger"><?= number_format($stats['deletes']) ?></div>
                <div class="fs-xs text-danger fw-semibold">Lưu vết bản ghi đã xóa</div>
            </div>
        </div>
    </div>

    <!-- 2. Thanh Tabs lọc nhanh theo từng Phân hệ Đối tượng -->
    <div class="block block-rounded mb-3">
        <ul class="nav nav-tabs nav-tabs-alt align-items-center flex-nowrap overflow-auto px-3 pt-2" style="white-space: nowrap;">
            <li class="nav-item">
                <a class="nav-link <?= $activeType === 'all' ? 'active fw-bold' : '' ?>" href="<?= Url::to(['index', 'VersionSearch[object_type]' => 'all']) ?>">
                    <i class="fa fa-layer-group me-1"></i> Tất cả phân hệ
                    <span class="badge bg-secondary ms-1"><?= number_format($stats['total']) ?></span>
                </a>
            </li>
            <?php foreach ($entityTypes as $typeKey => $typeConf): ?>
                <?php
                $count = $stats['byEntity'][$typeKey] ?? 0;
                $isActive = ($activeType === $typeKey);
                ?>
                <li class="nav-item">
                    <a class="nav-link <?= $isActive ? 'active fw-bold text-' . $typeConf['color'] : '' ?>" href="<?= Url::to(['index', 'VersionSearch[object_type]' => $typeKey]) ?>">
                        <i class="<?= Html::encode($typeConf['icon']) ?> me-1"></i> <?= Html::encode($typeConf['label']) ?>
                        <span class="badge <?= $isActive ? 'bg-' . $typeConf['color'] : 'bg-light text-dark border' ?> ms-1"><?= number_format($count) ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <!-- 3. Bộ lọc tìm kiếm chi tiết -->
    <?= $this->render('_search', [
        'model' => $searchModel,
        'activeType' => $activeType,
    ]) ?>

    <!-- 4. Bảng danh sách GridView -->
    <div id="ajaxCrudDatatable">
        <?= GridView::widget([
            'id' => 'crud-datatable',
            'dataProvider' => $dataProvider,
            'filterModel' => null, // Dùng form search ở trên để giao diện thoáng sạch
            'pjax' => true,
            'columns' => require(__DIR__ . '/_columns.php'),
            'toolbar' => [
                [
                    'content' =>
                        Html::a('<i class="fa fa-sync"></i> Làm mới', ['index', 'VersionSearch[object_type]' => $activeType], [
                            'class' => 'btn btn-alt-secondary me-1',
                            'title' => 'Làm mới bảng',
                        ]) .
                        '{export}'
                ],
            ],
            'striped' => true,
            'condensed' => true,
            'responsive' => true,
            'hover' => true,
            'panelPrefix' => 'block ',
            'panel' => [
                'type' => 'block-themed',
                'headingOptions' => ['class' => 'block-header bg-primary-dark d-block'],
                'heading' => '<h3 class="block-title text-white mb-0"><i class="fa fa-list me-1"></i> Nhật ký thay đổi dữ liệu: ' . ($activeType === 'all' ? 'Tất cả đối tượng' : ($entityTypes[$activeType]['label'] ?? $activeType)) . '</h3>',
                'footerOptions' => ['class' => 'ps-4 pb-3'],
            ]
        ]) ?>
    </div>
</div>

<!-- Modal xem chi tiết diff -->
<?php Modal::begin([
    "id" => "ajaxCrudModal",
    "size" => Modal::SIZE_LARGE,
    "footer" => "",
    'footerOptions' => ['class' => 'd-flex justify-content-between p-3'],
]) ?>
<?php Modal::end(); ?>
