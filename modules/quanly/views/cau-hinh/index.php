<?php

use app\modules\quanly\services\SysConfigService;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $activeTab string */
/* @var $groups array */
/* @var $registry array */
/* @var $fieldMap array */
/* @var $values array */
/* @var $users array */

$this->registerCssFile('@web/css/rbac-admin.css');
$this->title = 'Cấu hình hệ thống';

$userIndex = [];
foreach ($users as $u) {
    $userIndex[(int) $u['id']] = $u;
}

$renderUserPicker = function ($configKey) use ($registry, $fieldMap, $values, $users, $userIndex) {
    $meta = $registry[$configKey];
    $field = $fieldMap[$configKey];
    $selectedIds = array_map('intval', $values[$configKey] ?? []);
    $pickerId = 'picker-' . $field;
    ?>
    <div class="col-lg-8 mb-3">
        <div class="border rounded bg-white p-3 h-100 ch-picker" id="<?= Html::encode($pickerId) ?>" data-field="<?= Html::encode($field) ?>">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                <label class="fw-bold text-dark mb-0"><?= Html::encode($meta['label']) ?></label>
                <span class="badge bg-info-light text-primary-dark ch-count"><?= count($selectedIds) ?> tài khoản</span>
            </div>
            <p class="text-muted small mb-2"><?= Html::encode($meta['description']) ?></p>

            <div class="input-group input-group-sm mb-2">
                <input type="search" class="form-control ch-search" placeholder="Tìm tên cán bộ hoặc tên đăng nhập..." autocomplete="off">
                <button type="button" class="btn btn-outline-secondary ch-clear" title="Bỏ chọn tất cả tài khoản">Bỏ chọn</button>
            </div>

            <div class="ch-user-list border rounded p-2 mb-2" style="max-height: 240px; overflow-y: auto; background: #fbfcfe;">
                <?php foreach ($users as $u):
                    $uid = (int) $u['id'];
                    $isAdmin = SysConfigService::isAdmin($uid);
                    $displayName = trim((string) $u['fullname']) ?: $u['username'];
                    $checked = in_array($uid, $selectedIds, true);
                    $haystack = mb_strtolower($displayName . ' ' . $u['username'] . ' ' . ($u['email'] ?? ''));
                ?>
                    <label class="d-flex align-items-center justify-content-between px-2 py-1 rounded ch-user-row mb-1"
                           data-search="<?= Html::encode($haystack) ?>"
                           style="cursor: pointer; margin: 0;">
                        <span class="d-flex align-items-center gap-2">
                            <input type="checkbox"
                                   class="ch-user-cb"
                                   name="Config[<?= Html::encode($field) ?>][]"
                                   value="<?= $uid ?>"
                                   data-label="<?= Html::encode($displayName . ' (@' . $u['username'] . ')') ?>"
                                   <?= $checked ? 'checked' : '' ?>>
                            <span>
                                <strong><?= Html::encode($displayName) ?></strong>
                                <span class="text-muted small">@<?= Html::encode($u['username']) ?></span>
                            </span>
                        </span>
                        <?php if ($isAdmin): ?>
                            <span class="badge bg-primary-light text-primary" title="Mặc định luôn có quyền Admin">Admin (mặc định)</span>
                        <?php endif; ?>
                    </label>
                <?php endforeach; ?>
            </div>

            <div class="ch-chips d-flex flex-wrap gap-1">
                <?php if (empty($selectedIds)): ?>
                    <span class="text-muted small fst-italic">Chưa chọn thêm tài khoản chuyên viên nào (hiện chỉ có Admin &amp; nhóm được phân quyền).</span>
                <?php else: ?>
                    <?php foreach ($selectedIds as $sid):
                        $su = $userIndex[$sid] ?? null;
                        $sLabel = $su ? ((trim((string) $su['fullname']) ?: $su['username']) . ' (@' . $su['username'] . ')') : ('User #' . $sid);
                    ?>
                        <span class="badge bg-info-light text-primary-dark d-inline-flex align-items-center gap-1 px-2 py-1">
                            <?= Html::encode($sLabel) ?>
                            <button type="button" class="btn-link border-0 bg-transparent p-0 ms-1 text-danger fw-bold ch-rm" data-uid="<?= $sid ?>" aria-label="Gỡ">&times;</button>
                        </span>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php
};
?>
<div class="w-page">
    <nav class="w-crumb" aria-label="breadcrumb">
        <?= Html::a('Trang chủ', Yii::$app->homeUrl) ?><i class="fa fa-angle-right" aria-hidden="true"></i>
        <span>Quản trị hệ thống</span><i class="fa fa-angle-right" aria-hidden="true"></i>
        <span aria-current="page"><?= Html::encode($this->title) ?></span>
    </nav>

    <div class="w-head">
        <div class="w-head__text">
            <h1 class="w-title"><i class="fa fa-sliders-h text-primary me-2" aria-hidden="true"></i><?= Html::encode($this->title) ?></h1>
            <p class="w-subtitle">Thiết lập thông số vận hành động, tham số lọc quỹ nhà/đất và ngưỡng nhắc hạn thông báo (chỉ Admin).</p>
        </div>
        <div class="w-head__actions">
            <?= Html::a('<i class="fa fa-shield-alt me-1"></i> Nhóm quyền', ['/quanly/quan-tri/nhom-quyen'], ['class' => 'btn btn-alt-secondary']) ?>
            <?= Html::a('<i class="fa fa-users me-1"></i> Người dùng', ['/quanly/quan-tri/nguoi-dung'], ['class' => 'btn btn-alt-secondary']) ?>
        </div>
    </div>

    <?php $form = ActiveForm::begin(['id' => 'sys-config-form', 'action' => ['index', 'tab' => $activeTab], 'method' => 'post']); ?>
    <input type="hidden" name="active_tab" id="ch-active-tab" value="<?= Html::encode($activeTab) ?>">

    <nav class="nav nav-tabs nav-tabs-alt mb-3" id="ch-tabs" role="tablist">
        <?php foreach ($groups as $gKey => $gInfo): ?>
            <a href="<?= Url::to(['index', 'tab' => $gKey]) ?>"
               class="nav-link <?= $activeTab === $gKey ? 'active' : '' ?>"
               data-ch-tab="<?= Html::encode($gKey) ?>"
               role="tab">
                <i class="<?= Html::encode($gInfo['icon']) ?> me-1" aria-hidden="true"></i>
                <?= Html::encode($gInfo['title']) ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <?php foreach ($groups as $gKey => $gInfo): ?>
        <div id="ch-pane-<?= Html::encode($gKey) ?>" class="ch-pane" style="<?= $activeTab === $gKey ? '' : 'display:none;' ?>">
            <div class="w-panel w-panel--full mb-3">
                <h2 class="h5 fw-bold mb-1"><?= Html::encode($gInfo['title']) ?></h2>
                <p class="text-muted small mb-3"><?= Html::encode($gInfo['desc']) ?></p>

                <div class="row">
                    <?php foreach ($registry as $cKey => $meta):
                        if (!empty($meta['hidden']) || $meta['group'] !== $gKey) continue;
                        $field = $fieldMap[$cKey] ?? null;
                        if (!$field) continue;
                    ?>
                        <?php if ($meta['type'] === 'user_ids'): ?>
                            <?php $renderUserPicker($cKey); ?>
                        <?php elseif ($meta['type'] === 'bool'): ?>
                            <div class="col-lg-12 mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="cfg-<?= Html::encode($field) ?>"
                                           name="Config[<?= Html::encode($field) ?>]" value="1"
                                           <?= !empty($values[$cKey]) ? 'checked' : '' ?>>
                                    <label class="form-check-label fw-bold text-dark" for="cfg-<?= Html::encode($field) ?>">
                                        <?= Html::encode($meta['label']) ?>
                                    </label>
                                </div>
                                <div class="small text-muted ms-4"><?= Html::encode($meta['description']) ?></div>
                            </div>
                        <?php else: ?>
                            <div class="col-lg-6 mb-3">
                                <label class="fw-bold text-dark mb-1" for="cfg-<?= Html::encode($field) ?>">
                                    <?= Html::encode($meta['label']) ?>
                                </label>
                                <input type="text"
                                       id="cfg-<?= Html::encode($field) ?>"
                                       name="Config[<?= Html::encode($field) ?>]"
                                       class="form-control"
                                       maxlength="255"
                                       value="<?= Html::encode((string) ($values[$cKey] ?? '')) ?>">
                                <small class="form-text text-muted mt-1"><?= Html::encode($meta['description']) ?></small>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>

    <div class="d-flex align-items-center justify-content-between border-top pt-3 mt-2">
        <span class="text-muted small"><i class="fa fa-lock me-1"></i> Mọi thay đổi áp dụng ngay lập tức sau khi bấm Lưu cấu hình.</span>
        <button type="submit" class="btn btn-primary px-4">
            <i class="fa fa-save me-1" aria-hidden="true"></i> Lưu cấu hình
        </button>
    </div>

    <?php ActiveForm::end(); ?>
</div>

<?php
$js = <<<JS
(function () {
    function norm(s) {
        return String(s || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/đ/g, 'd');
    }

    $(document).on('click', '#ch-tabs [data-ch-tab]', function (e) {
        e.preventDefault();
        var tab = $(this).attr('data-ch-tab');
        $('#ch-tabs .nav-link').removeClass('active');
        $(this).addClass('active');
        $('.ch-pane').hide();
        $('#ch-pane-' + tab).fadeIn(120);
        $('#ch-active-tab').val(tab);
        $('#sys-config-form').attr('action', $(this).attr('href'));
        if (window.history && window.history.replaceState) {
            window.history.replaceState(null, '', $(this).attr('href'));
        }
    });

    function refreshChips(picker) {
        var checked = picker.find('.ch-user-cb:checked');
        picker.find('.ch-count').text(checked.length + ' tài khoản');
        var box = picker.find('.ch-chips');
        if (!checked.length) {
            box.html('<span class="text-muted small fst-italic">Chưa chọn thêm tài khoản chuyên viên nào (hiện chỉ có Admin &amp; nhóm được phân quyền).</span>');
            return;
        }
        var html = '';
        checked.each(function () {
            var uid = $(this).val();
            var lbl = $(this).data('label');
            html += '<span class="badge bg-info-light text-primary-dark d-inline-flex align-items-center gap-1 px-2 py-1">' +
                $('<div>').text(lbl).html() +
                '<button type="button" class="btn-link border-0 bg-transparent p-0 ms-1 text-danger fw-bold ch-rm" data-uid="' + uid + '" aria-label="Gỡ">&times;</button>' +
                '</span>';
        });
        box.html(html);
    }

    $(document).on('input', '.ch-picker .ch-search', function () {
        var q = norm($(this).val().trim());
        var picker = $(this).closest('.ch-picker');
        picker.find('.ch-user-row').each(function () {
            var hay = norm($(this).attr('data-search'));
            $(this).toggle(q === '' || hay.indexOf(q) !== -1);
        });
    });

    $(document).on('change', '.ch-picker .ch-user-cb', function () {
        refreshChips($(this).closest('.ch-picker'));
    });

    $(document).on('click', '.ch-picker .ch-rm', function () {
        var uid = $(this).data('uid');
        var picker = $(this).closest('.ch-picker');
        picker.find('.ch-user-cb[value="' + uid + '"]').prop('checked', false);
        refreshChips(picker);
    });

    $(document).on('click', '.ch-picker .ch-clear', function () {
        var picker = $(this).closest('.ch-picker');
        picker.find('.ch-user-cb').prop('checked', false);
        refreshChips(picker);
    });
})();
JS;
$this->registerJs($js);
?>
