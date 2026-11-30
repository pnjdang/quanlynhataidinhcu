<?php

use yii\helpers\Html;
use yii\helpers\Json;

/* @var $this yii\web\View */
/* @var $model app\modules\auth\models\AuthUser */
/* @var $groups hcmgis\user\models\AuthGroup[] */
/* @var $adminGroupId int|null */
/* @var $selectedGroups array */
/* @var $notifTypes array */
/* @var $groupNotifMap array */
/* @var $savedNotifMap array */
/* @var $loaiTaiKhoans app\modules\auth\models\AuthLoaitaikhoan[] */
/* @var $phuongXas array */
/* @var $chuDauTus app\modules\danhmuc\models\DmChudautu[] */
/* @var $donviQuanLys app\modules\danhmuc\models\DonviQuanly[] */

$this->registerCssFile('@web/css/rbac-admin.css');

$isNew = $model->isNewRecord;
$this->title = $isNew ? 'Thêm tài khoản mới' : ('Cập nhật tài khoản: ' . $model->username);
$selectedGroupMap = array_flip(array_map('intval', $selectedGroups));
$isRootAdminUser = !$isNew && strtolower((string) $model->username) === 'admin';
?>
<div class="w-page">
    <nav class="w-crumb" aria-label="breadcrumb">
        <?= Html::a('Trang chủ', Yii::$app->homeUrl) ?><i class="fa fa-angle-right" aria-hidden="true"></i>
        <span>Quản trị hệ thống</span><i class="fa fa-angle-right" aria-hidden="true"></i>
        <?= Html::a('Quản lý người dùng', ['nguoi-dung']) ?><i class="fa fa-angle-right" aria-hidden="true"></i>
        <span aria-current="page"><?= Html::encode($isNew ? 'Thêm mới' : $model->username) ?></span>
    </nav>

    <div class="w-head">
        <div class="w-head__text">
            <h1 class="w-title"><i class="fa fa-user-cog text-primary me-2" aria-hidden="true"></i><?= Html::encode($this->title) ?></h1>
            <p class="w-subtitle">Thiết lập thông tin đăng nhập, phạm vi dữ liệu (Phường/Chủ đầu tư/Đơn vị quản lý), nhóm quyền RBAC và nhận thông báo.</p>
        </div>
        <div class="w-head__actions">
            <?= Html::a('<i class="fa fa-arrow-left me-1"></i> Quay lại danh sách', ['nguoi-dung'], ['class' => 'btn btn-alt-secondary']) ?>
        </div>
    </div>

    <?= Html::beginForm(['nguoi-dung-form', 'id' => $isNew ? null : $model->id], 'post') ?>
    <div class="row">
        <div class="col-lg-6 mb-3">
            <div class="w-panel w-panel--full h-100">
                <h2 class="w-panel__title mb-3"><i class="fa fa-id-card text-primary me-1"></i> Thông tin tài khoản &amp; Phạm vi dữ liệu</h2>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold mb-1">Tên đăng nhập <span class="text-danger">*</span></label>
                        <input type="text" name="AuthUser[username]" class="form-control"
                               value="<?= Html::encode($model->username) ?>"
                               <?= $isNew ? 'required' : 'readonly' ?>
                               placeholder="vd: canbo_phuong">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold mb-1">Họ và tên</label>
                        <input type="text" name="AuthUser[fullname]" class="form-control"
                               value="<?= Html::encode($model->fullname) ?>" placeholder="Họ tên cán bộ">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold mb-1">Email</label>
                        <input type="email" name="AuthUser[email]" class="form-control"
                               value="<?= Html::encode($model->email) ?>" placeholder="email@donvi.gov.vn">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold mb-1"><?= $isNew ? 'Mật khẩu *' : 'Mật khẩu mới (để trống nếu giữ nguyên)' ?></label>
                        <input type="password" name="AuthUser[password_plain]" class="form-control"
                               <?= $isNew ? 'required minlength="6"' : 'minlength="6"' ?>
                               placeholder="Tối thiểu 6 ký tự">
                    </div>
                </div>

                <!-- Khối Phạm vi dữ liệu (Data Scoping) -->
                <div class="border-top pt-3 mb-3">
                    <h3 class="h6 fw-bold mb-2"><i class="fa fa-map-marker-alt text-info me-1"></i> Phạm vi dữ liệu (Data Scoping)</h3>
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <label class="small fw-bold mb-1">Loại tài khoản (ngữ cảnh cũ)</label>
                            <select name="AuthUser[loaitaikhoan_id]" class="form-select form-select-sm">
                                <option value="">-- Không chọn --</option>
                                <?php foreach ($loaiTaiKhoans as $ltk): ?>
                                    <option value="<?= (int) $ltk->id ?>" <?= (int) $model->loaitaikhoan_id === (int) $ltk->id ? 'selected' : '' ?>>
                                        <?= Html::encode($ltk->ten) ?> (<?= Html::encode($ltk->code) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="small fw-bold mb-1">Phường / Xã phụ trách</label>
                            <select name="AuthUser[phuongxa_id]" class="form-select form-select-sm">
                                <option value="">-- Tất cả Phường/Xã --</option>
                                <?php foreach ($phuongXas as $px): ?>
                                    <option value="<?= (int) $px['id'] ?>" <?= (int) $model->phuongxa_id === (int) $px['id'] ? 'selected' : '' ?>>
                                        <?= Html::encode($px['ten']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="small fw-bold mb-1">Chủ đầu tư phụ trách</label>
                            <select name="AuthUser[chudautu_id]" class="form-select form-select-sm">
                                <option value="">-- Không giới hạn Chủ đầu tư --</option>
                                <?php foreach ($chuDauTus as $cdt): ?>
                                    <option value="<?= (int) $cdt->id ?>" <?= (int) $model->chudautu_id === (int) $cdt->id ? 'selected' : '' ?>>
                                        <?= Html::encode($cdt->ten ?? ('Chủ đầu tư #' . $cdt->id)) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="small fw-bold mb-1">Đơn vị quản lý vận hành</label>
                            <select name="AuthUser[donvi_quanly_id]" class="form-select form-select-sm">
                                <option value="">-- Không giới hạn ĐVQL --</option>
                                <?php foreach ($donviQuanLys as $dv): ?>
                                    <option value="<?= (int) $dv->id ?>" <?= (int) $model->donvi_quanly_id === (int) $dv->id ? 'selected' : '' ?>>
                                        <?= Html::encode($dv->ten ?? ('Đơn vị #' . $dv->id)) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-4 border-top pt-3 mb-3">
                    <label class="d-inline-flex align-items-center gap-2 mb-0" style="cursor: pointer;">
                        <input type="checkbox" id="cb-user-is-admin" name="AuthUser[is_admin]" value="1"
                               <?= ($model->is_admin || $isRootAdminUser) ? 'checked' : '' ?>
                               <?= $isRootAdminUser ? 'disabled' : '' ?>>
                        <span><strong>Quản trị viên toàn hệ thống (Admin)</strong></span>
                    </label>
                    <?php if ($isRootAdminUser): ?>
                        <input type="hidden" name="AuthUser[is_admin]" value="1">
                    <?php endif; ?>

                    <label class="d-inline-flex align-items-center gap-2 mb-0" style="cursor: pointer;">
                        <input type="hidden" name="AuthUser[active]" value="0">
                        <input type="checkbox" name="AuthUser[active]" value="1"
                               <?= ($model->active === null || (int) $model->active === 1 || $isNew) ? 'checked' : '' ?>
                               <?= $isRootAdminUser ? 'disabled' : '' ?>>
                        <span>Đang kích hoạt (được phép đăng nhập)</span>
                    </label>
                    <?php if ($isRootAdminUser): ?>
                        <input type="hidden" name="AuthUser[active]" value="1">
                    <?php endif; ?>
                </div>

                <h3 class="h6 fw-bold border-top pt-3 mb-2">
                    <i class="fa fa-users text-primary me-1"></i> Gán Nhóm quyền truy cập (RBAC)
                </h3>
                <?php if (empty($groups)): ?>
                    <div class="alert alert-warning small mb-0">
                        Chưa có nhóm quyền nào. Hãy vào <?= Html::a('Quản lý nhóm quyền', ['nhom-quyen']) ?> và bấm <strong>"Đồng bộ nhóm chuẩn"</strong>.
                    </div>
                <?php else: ?>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($groups as $g):
                            $gid = (int) $g->id;
                            $isAdmGrp = ($adminGroupId !== null && $gid === $adminGroupId);
                        ?>
                            <label class="border rounded px-3 py-2 d-flex align-items-start gap-2 mb-0" style="cursor: pointer; background: #fbfcfe;">
                                <input type="checkbox"
                                       class="qt-group-cb mt-1"
                                       name="groupIds[]"
                                       value="<?= $gid ?>"
                                       data-is-admin-group="<?= $isAdmGrp ? '1' : '0' ?>"
                                       <?= isset($selectedGroupMap[$gid]) ? 'checked' : '' ?>>
                                <span>
                                    <strong><?= Html::encode($g->name) ?></strong>
                                    <?php if ($isAdmGrp): ?>
                                        <span class="badge bg-primary-light text-primary ms-1">Admin</span>
                                    <?php endif; ?>
                                    <?php if (!empty($g->description)): ?>
                                        <div class="small text-muted"><?= Html::encode($g->description) ?></div>
                                    <?php endif; ?>
                                </span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-lg-6 mb-3">
            <div class="w-panel w-panel--full h-100">
                <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                    <h2 class="w-panel__title mb-0"><i class="fa fa-bell text-warning me-1"></i> Thông báo muốn nhận</h2>
                    <button type="button" class="btn btn-sm btn-alt-secondary" id="btn-toggle-all-notifs">Chọn / Bỏ tất cả</button>
                </div>
                <p class="small text-muted mb-3">
                    Hệ thống tự động chỉ hiển thị các loại thông báo thuộc phạm vi quyền đã gán bên trái để đồng bộ lên Chuông thông báo trên thanh tiêu đề.
                </p>

                <div id="notif-empty-hint" class="alert alert-light border text-muted small" style="display:none;">
                    Tài khoản hiện chưa được gán nhóm quyền nào có thông báo đi kèm. Hãy tick chọn ít nhất một Nhóm quyền ở cột bên trái.
                </div>

                <div class="d-flex flex-column gap-2" id="notif-pref-list">
                    <?php foreach ($notifTypes as $nt):
                        $tKey = $nt['type'];
                        $checked = array_key_exists($tKey, $savedNotifMap) ? (bool) $savedNotifMap[$tKey] : true;
                    ?>
                        <label class="border rounded px-3 py-2 d-flex align-items-start gap-2 mb-0 notif-pref-item"
                               data-type="<?= Html::encode($tKey) ?>"
                               style="cursor: pointer;">
                            <input type="checkbox"
                                   class="notif-pref-cb mt-1"
                                   name="notifTypes[]"
                                   value="<?= Html::encode($tKey) ?>"
                                   <?= $checked ? 'checked' : '' ?>>
                            <span>
                                <strong class="text-dark d-block"><?= Html::encode($nt['label']) ?></strong>
                                <span class="small text-muted"><?= Html::encode($nt['desc']) ?></span>
                            </span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2">
        <?= Html::a('<i class="fa fa-sign-out-alt me-1" aria-hidden="true"></i> Thoát', ['nguoi-dung'], ['class' => 'btn btn-alt-secondary', 'title' => 'Thoát không lưu']) ?>
        <button type="submit" class="btn btn-primary px-4">
            <i class="fa fa-save me-1" aria-hidden="true"></i> Lưu tài khoản
        </button>
    </div>
    <?= Html::endForm() ?>
</div>

<?php
$groupNotifJson = Json::encode($groupNotifMap);
$js = <<<JS
(function () {
    var groupNotifMap = {$groupNotifJson};

    function refreshVisibleNotifications() {
        var isAdmin = $('#cb-user-is-admin').is(':checked') || $('.qt-group-cb[data-is-admin-group="1"]:checked').length > 0;
        var allowed = {};
        if (!isAdmin) {
            $('.qt-group-cb:checked').each(function () {
                var gid = String($(this).val());
                var map = groupNotifMap[gid] || {};
                $.each(map, function (tKey, ok) {
                    if (ok) allowed[tKey] = true;
                });
            });
        }

        var visibleCount = 0;
        $('.notif-pref-item').each(function () {
            var item = $(this);
            var tKey = item.data('type');
            var show = isAdmin ? true : !!allowed[tKey];
            item.toggle(show);
            item.find('.notif-pref-cb').prop('disabled', !show);
            if (show) visibleCount++;
        });
        $('#notif-empty-hint').toggle(visibleCount === 0);
    }

    $(document).on('change', '.qt-group-cb, #cb-user-is-admin', refreshVisibleNotifications);

    $('#btn-toggle-all-notifs').on('click', function () {
        var visibleCbs = $('.notif-pref-item:visible .notif-pref-cb');
        var needCheck = visibleCbs.filter(':checked').length < visibleCbs.length;
        visibleCbs.prop('checked', needCheck);
    });

    refreshVisibleNotifications();
})();
JS;
$this->registerJs($js);
?>
