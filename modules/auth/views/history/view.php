<?php

use yii\helpers\Html;
use gitc\version\models\Version;

/* @var $this yii\web\View */
/* @var $model gitc\version\models\Version */
/* @var $entityConfig array|null */
/* @var $targetRecord mixed */
/* @var $changes array */

$entityLabel = $entityConfig['label'] ?? $model->object_type;
$targetTitle = "ID #{$model->object_id}";
if ($targetRecord && isset($entityConfig['identifier'])) {
    $targetTitle = $entityConfig['identifier']($targetRecord);
}
?>

<div class="history-view">
    <!-- Thẻ tóm tắt thông tin thao tác -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="block block-rounded block-bordered mb-0 p-3 h-100 bg-body-light">
                <div class="d-flex align-items-center mb-2">
                    <span class="btn btn-sm <?= Html::encode($model->getActionBadgeClass()) ?> rounded-circle me-2 p-2">
                        <i class="fa <?= Html::encode($model->getActionIcon()) ?>"></i>
                    </span>
                    <div>
                        <div class="fs-sm text-muted">Loại thao tác</div>
                        <div class="fw-bold fs-6"><?= Html::encode($model->getActionLabel()) ?></div>
                    </div>
                </div>
                <div class="fs-sm">
                    <span class="text-muted">Người thực hiện:</span> <strong class="text-dark"><?= Html::encode($model->username ?: 'Hệ thống') ?></strong>
                </div>
                <div class="fs-sm">
                    <span class="text-muted">Thời gian:</span> <strong class="text-dark"><?= date('d/m/Y H:i:s', strtotime($model->created_at)) ?></strong>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="block block-rounded block-bordered mb-0 p-3 h-100 bg-body-light">
                <div class="d-flex align-items-center mb-2">
                    <span class="btn btn-sm btn-alt-primary rounded-circle me-2 p-2">
                        <i class="<?= Html::encode($entityConfig['icon'] ?? 'fa fa-cube') ?>"></i>
                    </span>
                    <div>
                        <div class="fs-sm text-muted">Đối tượng thao tác</div>
                        <div class="fw-bold fs-6"><?= Html::encode($entityLabel) ?></div>
                    </div>
                </div>
                <div class="fs-sm">
                    <span class="text-muted">Tên / Mã:</span> <strong><?= Html::encode($targetTitle) ?></strong>
                </div>
                <div class="fs-sm mt-1">
                    <span class="text-muted">Trạng thái hiện tại:</span>
                    <?php 
                    $isDeleted = (!$targetRecord || ($targetRecord->hasAttribute('status') && (int)$targetRecord->status === 0));
                    if (!$isDeleted): ?>
                        <span class="badge bg-success"><i class="fa fa-check-circle me-1"></i>Đang hoạt động trong CSDL</span>
                    <?php else: ?>
                        <span class="badge bg-danger"><i class="fa fa-trash-alt me-1"></i>Đã bị xóa khỏi hệ thống (ngừng hoạt động)</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Bảng chi tiết thay đổi dữ liệu -->
    <div class="block block-rounded block-bordered mb-0">
        <div class="block-header block-header-default">
            <h5 class="block-title mb-0">
                <i class="fa fa-list-alt me-1"></i>
                <?php if ($model->action === Version::ACTION_UPDATE): ?>
                    Các trường dữ liệu đã thay đổi (<?= count($changes) ?> trường)
                <?php elseif ($model->action === Version::ACTION_CREATE): ?>
                    Dữ liệu khởi tạo ban đầu (<?= count($changes) ?> thuộc tính)
                <?php else: ?>
                    Dữ liệu lưu vết trước khi xóa (<?= count($changes) ?> thuộc tính)
                <?php endif; ?>
            </h5>
        </div>
        <div class="block-content p-0">
            <?php if (empty($changes)): ?>
                <div class="alert alert-info m-3 mb-3">
                    <i class="fa fa-info-circle me-1"></i>
                    <?= $model->action === Version::ACTION_DELETE ? 'Bản ghi đã được xóa mà không lưu chi tiết các trường.' : 'Không có thông tin chi tiết các trường thay đổi.' ?>
                </div>
            <?php else: ?>
                <div class="table-responsive" style="max-height: 450px; overflow-y: auto;">
                    <table class="table table-bordered table-striped table-vcenter mb-0">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th style="width: 25%;">Trường dữ liệu</th>
                                <?php if ($model->action !== Version::ACTION_CREATE): ?>
                                    <th style="width: <?= $model->action === Version::ACTION_DELETE ? '75%' : '37.5%' ?>;">
                                        <?= $model->action === Version::ACTION_DELETE ? 'Dữ liệu trước khi xóa' : 'Trước khi thay đổi' ?>
                                    </th>
                                <?php endif; ?>
                                <?php if ($model->action !== Version::ACTION_DELETE): ?>
                                    <th style="width: <?= $model->action === Version::ACTION_CREATE ? '75%' : '37.5%' ?>;">
                                        <?= $model->action === Version::ACTION_CREATE ? 'Giá trị ban đầu' : 'Sau khi thay đổi' ?>
                                    </th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($changes as $c): ?>
                                <tr>
                                    <td class="fw-semibold text-primary font-monospace fs-sm"><?= Html::encode($c['attribute']) ?></td>
                                    <?php if ($model->action !== Version::ACTION_CREATE): ?>
                                        <td class="fs-sm"><?= $c['old'] ?></td>
                                    <?php endif; ?>
                                    <?php if ($model->action !== Version::ACTION_DELETE): ?>
                                        <td class="fs-sm bg-success bg-opacity-10"><?= $c['new'] ?></td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
