<?php

use app\modules\quanly\services\SysConfigService;
use yii\helpers\Html;
use yii\helpers\Json;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $users app\modules\auth\models\AuthUser[] */
/* @var $groups hcmgis\user\models\AuthGroup[] */
/* @var $groupById array */
/* @var $userGroupMap array */
/* @var $q string */
/* @var $groupId string */
/* @var $activeFilter string */

$this->registerCssFile('@web/css/rbac-admin.css');
$this->title = 'Quản lý người dùng';
$resetUrl = Url::to(['nguoi-dung-doi-mat-khau']);
?>
<div class="w-page">
    <nav class="w-crumb" aria-label="breadcrumb">
        <?= Html::a('Trang chủ', Yii::$app->homeUrl) ?><i class="fa fa-angle-right" aria-hidden="true"></i>
        <span>Quản trị hệ thống</span><i class="fa fa-angle-right" aria-hidden="true"></i>
        <span aria-current="page"><?= Html::encode($this->title) ?></span>
    </nav>

    <div class="w-head">
        <div class="w-head__text">
            <h1 class="w-title"><i class="fa fa-user-shield text-primary me-2" aria-hidden="true"></i><?= Html::encode($this->title) ?></h1>
            <p class="w-subtitle">Quản lý tài khoản cán bộ, gán Nhóm quyền (RBAC), Phạm vi dữ liệu (Phường/CĐT/ĐVQL) và tùy chọn nhận thông báo.</p>
        </div>
        <div class="w-head__actions">
            <?= Html::a('<i class="fa fa-shield-alt me-1"></i> Quản lý nhóm quyền', ['nhom-quyen'], ['class' => 'btn btn-alt-secondary']) ?>
            <?= Html::a('<i class="fa fa-user-plus me-1"></i> Thêm tài khoản mới', ['nguoi-dung-form'], ['class' => 'btn btn-primary']) ?>
        </div>
    </div>

    <div class="w-toolbar flex-wrap gap-2">
        <?= Html::beginForm(['nguoi-dung'], 'get', ['class' => 'w-search w-search--with-btn', 'role' => 'search']) ?>
            <?php if ($groupId !== ''): ?>
                <input type="hidden" name="group_id" value="<?= Html::encode($groupId) ?>">
            <?php endif; ?>
            <?php if ($activeFilter !== ''): ?>
                <input type="hidden" name="active" value="<?= Html::encode($activeFilter) ?>">
            <?php endif; ?>
            <input class="w-search__input" type="search" name="q" value="<?= Html::encode($q) ?>"
                   placeholder="Tìm tên đăng nhập, họ tên, email..." aria-label="Tìm kiếm">
            <button type="submit" class="w-search__btn btn btn-primary" title="Tìm kiếm" aria-label="Tìm kiếm">
                <i class="fa fa-search" aria-hidden="true"></i>
            </button>
        <?= Html::endForm() ?>

        <form method="get" action="<?= Url::to(['nguoi-dung']) ?>" class="d-flex flex-wrap gap-2 align-items-center">
            <input type="hidden" name="q" value="<?= Html::encode($q) ?>">
            <select name="group_id" class="form-select form-select-sm" style="width: 220px;" onchange="this.form.submit()">
                <option value="">-- Tất cả nhóm quyền --</option>
                <?php foreach ($groups as $g): ?>
                    <option value="<?= (int) $g->id ?>" <?= (string) $g->id === (string) $groupId ? 'selected' : '' ?>>
                        <?= Html::encode($g->name) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <select name="active" class="form-select form-select-sm" style="width: 170px;" onchange="this.form.submit()">
                <option value="">-- Tất cả trạng thái --</option>
                <option value="1" <?= $activeFilter === '1' ? 'selected' : '' ?>>Đang hoạt động</option>
                <option value="0" <?= $activeFilter === '0' ? 'selected' : '' ?>>Đang bị khóa</option>
            </select>
            <?php if ($q !== '' || $groupId !== '' || $activeFilter !== ''): ?>
                <?= Html::a('<i class="fa fa-times me-1"></i> Bỏ lọc', ['nguoi-dung'], ['class' => 'btn btn-sm btn-alt-secondary']) ?>
            <?php endif; ?>
        </form>
    </div>

    <div class="w-panel w-panel--full p-0 overflow-hidden">
        <?php if (empty($users)): ?>
            <div class="text-center py-5 w-muted">
                <i class="fa fa-user-times fa-2x mb-2 d-block"></i>
                Không có tài khoản nào phù hợp với điều kiện lọc.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover table-vcenter mb-0">
                    <thead>
                        <tr>
                            <th style="width: 60px;" class="text-center">ID</th>
                            <th>Tài khoản / Họ tên</th>
                            <th>Loại TK &amp; Phạm vi dữ liệu</th>
                            <th>Nhóm quyền đang gán</th>
                            <th class="text-center" style="width: 120px;">Trạng thái</th>
                            <th class="text-end" style="width: 220px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u):
                            $uid = (int) $u->id;
                            $gids = $userGroupMap[$uid] ?? [];
                            $isAdmin = SysConfigService::isAdmin($uid);
                            $isActive = ($u->active === null || (int) $u->active === 1);
                            $isSelfOrRoot = ($uid === (int) Yii::$app->user->id || strtolower((string) $u->username) === 'admin');

                            $scopeTags = [];
                            if ($u->loaitaikhoan) {
                                $scopeTags[] = 'Loại: ' . $u->loaitaikhoan->ten;
                            }
                            if ($u->phuongxa) {
                                $scopeTags[] = 'Phường/Xã: ' . $u->phuongxa->ten;
                            }
                            if ($u->chudautu) {
                                $scopeTags[] = 'CĐT: ' . ($u->chudautu->ten ?? ('#' . $u->chudautu_id));
                            }
                            if ($u->donviQuanly) {
                                $scopeTags[] = 'ĐVQL: ' . ($u->donviQuanly->ten ?? ('#' . $u->donvi_quanly_id));
                            }
                        ?>
                            <tr>
                                <td class="text-center text-muted w-num">#<?= $uid ?></td>
                                <td>
                                    <a href="<?= Url::to(['nguoi-dung-form', 'id' => $uid]) ?>" class="fw-bold text-dark">
                                        <?= Html::encode(trim((string) $u->fullname) ?: $u->username) ?>
                                    </a>
                                    <?php if ($isAdmin): ?>
                                        <span class="badge bg-primary-light text-primary ms-1">Admin</span>
                                    <?php endif; ?>
                                    <div class="small text-muted">@<?= Html::encode($u->username) ?><?= $u->email ? (' · ' . Html::encode($u->email)) : '' ?></div>
                                </td>
                                <td class="small">
                                    <?php if (empty($scopeTags)): ?>
                                        <span class="text-muted">Toàn địa bàn / Không giới hạn</span>
                                    <?php else: ?>
                                        <?php foreach ($scopeTags as $st): ?>
                                            <div class="text-dark"><?= Html::encode($st) ?></div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (empty($gids)): ?>
                                        <span class="text-muted small fst-italic">Chưa gán nhóm quyền</span>
                                    <?php else: ?>
                                        <div class="d-flex flex-wrap gap-1">
                                            <?php foreach ($gids as $gid):
                                                $gObj = $groupById[$gid] ?? null;
                                                if (!$gObj) continue;
                                            ?>
                                                <span class="badge bg-info-light text-primary-dark"><?= Html::encode($gObj->name) ?></span>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($isActive): ?>
                                        <span class="badge bg-success-light text-success">Hoạt động</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger-light text-danger">Đã khóa</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end" style="white-space: nowrap;">
                                    <?= Html::a('<i class="fa fa-edit"></i> Sửa', ['nguoi-dung-form', 'id' => $uid], ['class' => 'btn btn-sm btn-primary']) ?>
                                    <button type="button"
                                            class="btn btn-sm btn-alt-secondary btn-reset-pass"
                                            data-id="<?= $uid ?>"
                                            data-username="<?= Html::encode($u->username) ?>"
                                            title="Đổi mật khẩu">
                                        <i class="fa fa-key" aria-hidden="true"></i>
                                    </button>
                                    <?php if (!$isSelfOrRoot): ?>
                                        <?= Html::beginForm(['nguoi-dung-toggle-active', 'id' => $uid], 'post', ['class' => 'd-inline']) ?>
                                            <button type="submit"
                                                    class="btn btn-sm <?= $isActive ? 'btn-outline-warning' : 'btn-outline-success' ?>"
                                                    title="<?= $isActive ? 'Khóa tài khoản' : 'Mở khóa tài khoản' ?>">
                                                <i class="fa <?= $isActive ? 'fa-lock' : 'fa-unlock' ?>" aria-hidden="true"></i>
                                            </button>
                                        <?= Html::endForm() ?>
                                        <?= Html::beginForm(['nguoi-dung-xoa', 'id' => $uid], 'post', [
                                            'class' => 'd-inline',
                                            'onsubmit' => 'return confirm("Xác nhận xóa tài khoản ' . Html::encode($u->username) . '?");',
                                        ]) ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa tài khoản">
                                                <i class="fa fa-trash" aria-hidden="true"></i>
                                            </button>
                                        <?= Html::endForm() ?>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal đổi mật khẩu nhanh -->
<div class="modal fade" id="modal-qt-reset-pass" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="fa fa-key text-primary me-1"></i> Đổi mật khẩu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="qt-pass-uid" value="">
                <p class="small mb-2">Tài khoản: <strong id="qt-pass-uname"></strong></p>
                <input type="password" id="qt-pass-val" class="form-control" placeholder="Nhập mật khẩu mới (>= 6 ký tự)">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Đóng</button>
                <button type="button" class="btn btn-primary" id="btn-qt-save-pass">Cập nhật</button>
            </div>
        </div>
    </div>
</div>

<?php
$resetUrlJs = Json::encode($resetUrl);
$js = <<<JS
(function () {
    $(document).on('click', '.btn-reset-pass', function () {
        $('#qt-pass-uid').val($(this).data('id'));
        $('#qt-pass-uname').text($(this).data('username'));
        $('#qt-pass-val').val('');
        var modalEl = document.getElementById('modal-qt-reset-pass');
        if (window.bootstrap && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        } else {
            $('#modal-qt-reset-pass').modal('show');
        }
    });

    $('#btn-qt-save-pass').on('click', function () {
        var uid = $('#qt-pass-uid').val();
        var pass = $('#qt-pass-val').val();
        if (!pass || pass.length < 6) {
            alert('Mật khẩu mới phải có ít nhất 6 ký tự.');
            $('#qt-pass-val').focus();
            return;
        }
        var btn = $(this).prop('disabled', true);
        var url = {$resetUrlJs} + ({$resetUrlJs}.indexOf('?') === -1 ? '?' : '&') + 'id=' + encodeURIComponent(uid);
        $.post(url, { password: pass }, function (res) {
            btn.prop('disabled', false);
            if (res && res.success) {
                var modalEl = document.getElementById('modal-qt-reset-pass');
                if (window.bootstrap && bootstrap.Modal) {
                    bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                } else {
                    $('#modal-qt-reset-pass').modal('hide');
                }
                alert(res.message);
            } else {
                alert((res && res.message) ? res.message : 'Không thể đổi mật khẩu.');
            }
        }, 'json').fail(function () {
            btn.prop('disabled', false);
            alert('Có lỗi kết nối máy chủ.');
        });
    });
})();
JS;
$this->registerJs($js);
?>
