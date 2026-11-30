<?php

use yii\helpers\Html;
use yii\helpers\Json;

/* @var $this yii\web\View */
/* @var $model hcmgis\user\models\AuthGroup */
/* @var $sections array */
/* @var $features array */
/* @var $presets array */
/* @var $matrix array */
/* @var $extraActionsList array */
/* @var $selectedExtra array */

$this->registerCssFile('@web/css/rbac-admin.css');

$isNew = $model->isNewRecord;
$this->title = $isNew ? 'Tạo nhóm quyền mới' : ('Phân quyền nhóm: ' . $model->name);

$featuresBySection = [];
foreach ($sections as $sKey => $sLabel) {
    $featuresBySection[$sKey] = [];
}
foreach ($features as $fKey => $feat) {
    $sec = $feat['section'] ?? 'khac';
    $featuresBySection[$sec][$fKey] = $feat;
}
$selectedExtraMap = array_flip($selectedExtra);
?>
<div class="w-page">
    <nav class="w-crumb" aria-label="breadcrumb">
        <?= Html::a('Trang chủ', Yii::$app->homeUrl) ?><i class="fa fa-angle-right" aria-hidden="true"></i>
        <span>Quản trị hệ thống</span><i class="fa fa-angle-right" aria-hidden="true"></i>
        <?= Html::a('Quản lý nhóm quyền', ['nhom-quyen']) ?><i class="fa fa-angle-right" aria-hidden="true"></i>
        <span aria-current="page"><?= Html::encode($isNew ? 'Tạo mới' : $model->name) ?></span>
    </nav>

    <div class="w-head">
        <div class="w-head__text">
            <h1 class="w-title"><i class="fa fa-key text-primary me-2" aria-hidden="true"></i><?= Html::encode($this->title) ?></h1>
            <p class="w-subtitle">Chọn quyền trực tiếp theo từng chức năng. Khi chọn Thêm/Sửa/Xóa hoặc Đặc thù, hệ thống tự động cấp kèm quyền Xem và các API tra cứu liên quan.</p>
        </div>
        <div class="w-head__actions">
            <?= Html::a('<i class="fa fa-arrow-left me-1"></i> Quay lại danh sách', ['nhom-quyen'], ['class' => 'btn btn-alt-secondary']) ?>
        </div>
    </div>

    <?php if ($model->hasErrors()): ?>
        <div class="alert alert-danger">
            <?= Html::errorSummary($model) ?>
        </div>
    <?php endif; ?>

    <?= Html::beginForm(['nhom-quyen-form', 'id' => $isNew ? null : $model->id], 'post', ['id' => 'rbac-matrix-form']) ?>

    <div class="w-panel w-panel--full mb-3">
        <div class="row">
            <div class="col-md-5 mb-2">
                <label class="fw-bold mb-1" for="authgroup-name">Tên nhóm quyền <span class="text-danger">*</span></label>
                <input type="text" id="authgroup-name" name="AuthGroup[name]" class="form-control"
                       value="<?= Html::encode($model->name) ?>" placeholder="Ví dụ: Cán bộ Quản lý Quỹ nhà" required>
            </div>
            <div class="col-md-7 mb-2">
                <label class="fw-bold mb-1" for="authgroup-desc">Mô tả vai trò nhóm</label>
                <input type="text" id="authgroup-desc" name="AuthGroup[description]" class="form-control"
                       value="<?= Html::encode($model->description) ?>" placeholder="Mô tả ngắn gọn phạm vi phụ trách của nhóm...">
            </div>
        </div>

        <div class="border-top pt-3 mt-2">
            <div class="small fw-bold text-muted mb-2">
                <i class="fa fa-magic text-primary me-1" aria-hidden="true"></i> Áp dụng nhanh bộ quyền mẫu theo Loại tài khoản (có thể tick chỉnh thêm/bớt bên dưới):
            </div>
            <div class="d-flex flex-wrap gap-2">
                <?php foreach ($presets as $pKey => $pInfo): ?>
                    <button type="button"
                            class="btn btn-sm btn-outline-primary btn-apply-preset"
                            data-preset="<?= Html::encode($pKey) ?>"
                            title="<?= Html::encode($pInfo['description']) ?>">
                        <?= Html::encode($pInfo['name']) ?>
                    </button>
                <?php endforeach; ?>
                <button type="button" class="btn btn-sm btn-outline-danger ms-auto" id="btn-clear-all-matrix">
                    <i class="fa fa-eraser me-1"></i> Bỏ chọn tất cả
                </button>
            </div>
        </div>
    </div>

    <div class="w-panel w-panel--full mb-3">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div style="width: 360px; max-width: 100%;">
                <input type="search" id="matrix-filter-input" class="form-control form-control-sm"
                       placeholder="Lọc nhanh tên chức năng (vd: căn hộ, nền đất, bốc thăm, hợp đồng...)">
            </div>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <span class="small text-muted me-1">Chọn nhanh cả cột:</span>
                <?php foreach (['view' => 'Xem', 'create' => 'Thêm', 'update' => 'Sửa', 'delete' => 'Xóa', 'special' => 'Đặc thù'] as $cKey => $cLabel): ?>
                    <button type="button" class="btn btn-sm btn-alt-secondary btn-toggle-col" data-col="<?= $cKey ?>">
                        <?= $cLabel ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover table-vcenter mb-0 rbac-matrix-table" style="table-layout: fixed; width: 100%;">
                <thead class="bg-light">
                    <tr>
                        <th style="width: 72px; white-space: nowrap;" class="text-center">Cả dòng</th>
                        <th>Chức năng nghiệp vụ</th>
                        <th class="text-center" style="width: 60px; white-space: nowrap;">Xem</th>
                        <th class="text-center" style="width: 62px; white-space: nowrap;">Thêm</th>
                        <th class="text-center" style="width: 60px; white-space: nowrap;">Sửa</th>
                        <th class="text-center" style="width: 60px; white-space: nowrap;">Xóa</th>
                        <th style="width: 210px;">Quyền đặc thù</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sections as $sKey => $sLabel):
                        $secFeats = $featuresBySection[$sKey] ?? [];
                        if (empty($secFeats)) continue;
                    ?>
                        <tr class="table-active rbac-sec-row" data-section="<?= Html::encode($sKey) ?>">
                            <td class="text-center">
                                <input type="checkbox" class="rbac-sec-all" data-section="<?= Html::encode($sKey) ?>" title="Chọn/Bỏ tất cả phân khu này">
                            </td>
                            <td colspan="6" class="fw-bold text-primary">
                                <i class="fa fa-folder-open me-1" aria-hidden="true"></i> <?= Html::encode($sLabel) ?>
                            </td>
                        </tr>
                        <?php foreach ($secFeats as $fKey => $feat):
                            $caps = $feat['caps'];
                            $searchStr = mb_strtolower($feat['name'] . ' ' . $feat['description'] . ' ' . $sLabel);
                        ?>
                            <tr class="rbac-feat-row" data-feature="<?= Html::encode($fKey) ?>" data-section="<?= Html::encode($sKey) ?>" data-search="<?= Html::encode($searchStr) ?>">
                                <td class="text-center">
                                    <input type="checkbox" class="rbac-row-all" title="Chọn tất cả quyền của chức năng này">
                                </td>
                                <td style="white-space: normal; word-break: break-word;">
                                    <div class="fw-bold text-dark"><?= Html::encode($feat['name']) ?></div>
                                    <div class="small text-muted"><?= Html::encode($feat['description']) ?></div>
                                    <?php if (!empty($feat['dependency_note'])): ?>
                                        <div class="small text-info mt-1">
                                            <i class="fa fa-link me-1" aria-hidden="true"></i><?= Html::encode($feat['dependency_note']) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <?php foreach (['view', 'create', 'update', 'delete'] as $cap): ?>
                                    <td class="text-center">
                                        <?php if (isset($caps[$cap])): ?>
                                            <input type="checkbox"
                                                   class="rbac-cap-cb"
                                                   name="Matrix[<?= Html::encode($fKey) ?>][<?= $cap ?>]"
                                                   value="1"
                                                   data-feature="<?= Html::encode($fKey) ?>"
                                                   data-cap="<?= $cap ?>"
                                                   <?= !empty($matrix[$fKey][$cap]) ? 'checked' : '' ?>>
                                        <?php else: ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                <?php endforeach; ?>
                                <td>
                                    <?php if (isset($caps['special'])): ?>
                                        <label class="d-inline-flex align-items-center gap-1 mb-0 small fw-bold" style="cursor: pointer;">
                                            <input type="checkbox"
                                                   class="rbac-cap-cb"
                                                   name="Matrix[<?= Html::encode($fKey) ?>][special]"
                                                   value="1"
                                                   data-feature="<?= Html::encode($fKey) ?>"
                                                   data-cap="special"
                                                   <?= !empty($matrix[$fKey]['special']) ? 'checked' : '' ?>>
                                            <span><?= Html::encode($caps['special']['label']) ?></span>
                                        </label>
                                    <?php else: ?>
                                        <span class="text-muted small">—</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php if (!empty($extraActionsList)): ?>
        <div class="w-panel w-panel--full mb-3">
            <details <?= !empty($selectedExtra) ? 'open' : '' ?>>
                <summary class="fw-bold text-dark" style="cursor: pointer;">
                    <i class="fa fa-wrench text-muted me-1" aria-hidden="true"></i>
                    Nâng cao: Action kỹ thuật ngoài danh mục nghiệp vụ (<?= count($extraActionsList) ?> action — đang chọn <?= count($selectedExtra) ?>)
                </summary>
                <p class="small text-muted mt-2 mb-2">
                    Dùng khi cần cấp thêm các API hoặc route hệ thống đặc biệt không nằm trong Ma trận Chức năng phía trên.
                </p>
                <div class="row" style="max-height: 240px; overflow-y: auto;">
                    <?php foreach ($extraActionsList as $actName): ?>
                        <div class="col-md-4 col-sm-6 mb-1">
                            <label class="small d-flex align-items-center gap-1 mb-0" style="cursor: pointer;">
                                <input type="checkbox" name="ExtraActions[]" value="<?= Html::encode($actName) ?>"
                                       <?= isset($selectedExtraMap[$actName]) ? 'checked' : '' ?>>
                                <code class="text-dark"><?= Html::encode($actName) ?></code>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </details>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-end gap-2 mt-3">
        <?= Html::a('<i class="fa fa-sign-out-alt me-1" aria-hidden="true"></i> Thoát', ['nhom-quyen'], ['class' => 'btn btn-alt-secondary', 'title' => 'Thoát không lưu']) ?>
        <button type="submit" class="btn btn-primary px-4">
            <i class="fa fa-save me-1" aria-hidden="true"></i> Lưu phân quyền nhóm
        </button>
    </div>

    <?= Html::endForm() ?>
</div>

<?php
$presetsJson = Json::encode($presets);
$js = <<<JS
(function () {
    var presets = {$presetsJson};

    function syncRowAndSectionState() {
        $('.rbac-feat-row').each(function () {
            var row = $(this);
            var cbs = row.find('.rbac-cap-cb');
            var allChecked = cbs.length > 0 && cbs.filter(':checked').length === cbs.length;
            row.find('.rbac-row-all').prop('checked', allChecked);
        });
        $('.rbac-sec-all').each(function () {
            var sec = $(this).data('section');
            var secCbs = $('.rbac-feat-row[data-section="' + sec + '"] .rbac-cap-cb');
            var allChecked = secCbs.length > 0 && secCbs.filter(':checked').length === secCbs.length;
            $(this).prop('checked', allChecked);
        });
    }

    $(document).on('change', '.rbac-cap-cb', function () {
        var row = $(this).closest('.rbac-feat-row');
        var cap = $(this).data('cap');
        if (cap !== 'view' && $(this).is(':checked')) {
            row.find('.rbac-cap-cb[data-cap="view"]').prop('checked', true);
        } else if (cap === 'view' && !$(this).is(':checked')) {
            row.find('.rbac-cap-cb').prop('checked', false);
        }
        syncRowAndSectionState();
    });

    $(document).on('change', '.rbac-row-all', function () {
        var checked = $(this).is(':checked');
        $(this).closest('.rbac-feat-row').find('.rbac-cap-cb').prop('checked', checked);
        syncRowAndSectionState();
    });

    $(document).on('change', '.rbac-sec-all', function () {
        var sec = $(this).data('section');
        var checked = $(this).is(':checked');
        $('.rbac-feat-row[data-section="' + sec + '"] .rbac-cap-cb').prop('checked', checked);
        syncRowAndSectionState();
    });

    $('.btn-toggle-col').on('click', function () {
        var col = $(this).data('col');
        var cbs = $('.rbac-feat-row:visible .rbac-cap-cb[data-cap="' + col + '"]');
        var needCheck = cbs.filter(':checked').length < cbs.length;
        cbs.prop('checked', needCheck).trigger('change');
    });

    $('#btn-clear-all-matrix').on('click', function () {
        $('.rbac-cap-cb').prop('checked', false);
        syncRowAndSectionState();
    });

    $('.btn-apply-preset').on('click', function () {
        var key = $(this).data('preset');
        var p = presets[key];
        if (!p || !p.matrix) return;
        $('.rbac-cap-cb').prop('checked', false);
        $.each(p.matrix, function (fKey, caps) {
            $.each(caps, function (cap, enabled) {
                if (enabled) {
                    $('.rbac-cap-cb[data-feature="' + fKey + '"][data-cap="' + cap + '"]').prop('checked', true);
                }
            });
        });
        if (!$.trim($('#authgroup-name').val())) {
            $('#authgroup-name').val(p.name || '');
        }
        if (!$.trim($('#authgroup-desc').val())) {
            $('#authgroup-desc').val(p.description || '');
        }
        syncRowAndSectionState();
    });

    $('#matrix-filter-input').on('input', function () {
        var kw = $.trim($(this).val()).toLowerCase();
        $('.rbac-feat-row').each(function () {
            var match = kw === '' || ($(this).data('search') || '').indexOf(kw) !== -1;
            $(this).toggle(match);
        });
        $('.rbac-sec-row').each(function () {
            var sec = $(this).data('section');
            var hasVisible = $('.rbac-feat-row[data-section="' + sec + '"]:visible').length > 0;
            $(this).toggle(hasVisible);
        });
    });

    syncRowAndSectionState();
})();
JS;
$this->registerJs($js);
?>
