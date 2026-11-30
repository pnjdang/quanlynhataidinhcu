<?php

use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\auth\models\AuthUser */
/* @var $activeTab string */
/* @var $groups hcmgis\user\models\AuthGroup[] */
/* @var $isAdmin bool */
/* @var $errors array */

$this->registerCssFile('@web/css/rbac-admin.css');

$this->title = 'Tài khoản cá nhân';
$displayName = trim((string) $model->fullname) ?: $model->username;
$initial = mb_strtoupper(mb_substr($displayName, 0, 1));
?>
<div class="w-page">
    <nav class="w-crumb" aria-label="breadcrumb">
        <?= Html::a('Trang chủ', Yii::$app->homeUrl) ?><i class="fa fa-angle-right" aria-hidden="true"></i>
        <span aria-current="page"><?= Html::encode($this->title) ?></span>
    </nav>

    <div class="w-head">
        <div class="w-head__text">
            <h1 class="w-title"><i class="fa fa-user-circle text-primary me-2" aria-hidden="true"></i><?= Html::encode($this->title) ?></h1>
            <p class="w-subtitle">Quản lý thông tin hồ sơ cá nhân, phạm vi dữ liệu công tác, nhóm quyền đang tham gia và thay đổi mật khẩu đăng nhập.</p>
        </div>
        <div class="w-head__actions">
            <?= Html::a('<i class="fa fa-bell me-1"></i> Cài đặt thông báo của tôi', ['/quanly/thong-bao/index', 'tab' => 'prefs'], ['class' => 'btn btn-alt-secondary']) ?>
        </div>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger mb-3">
            <ul class="mb-0 ps-3">
                <?php foreach ($errors as $err): ?>
                    <li><?= Html::encode($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-4 mb-3">
            <div class="w-panel w-panel--full h-100 text-center">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary text-white fw-bold mb-3"
                     style="width: 76px; height: 76px; font-size: 30px;">
                    <?= Html::encode($initial) ?>
                </div>
                <h2 class="h5 fw-bold mb-1"><?= Html::encode($displayName) ?></h2>
                <div class="text-muted small mb-2">@<?= Html::encode($model->username) ?></div>

                <div class="mb-3">
                    <?php if ($isAdmin): ?>
                        <span class="badge bg-primary-light text-primary me-1">Quản trị viên (Admin)</span>
                    <?php endif; ?>
                    <span class="badge bg-success-light text-success">Đang hoạt động</span>
                </div>

                <div class="border-top pt-3 text-start text-left">
                    <div class="small text-muted mb-1"><i class="fa fa-envelope me-1"></i> Email:</div>
                    <div class="fw-bold text-dark small mb-3"><?= Html::encode($model->email ?: 'Chưa cập nhật') ?></div>

                    <?php if ($model->loaitaikhoan || $model->phuongxa || $model->chudautu || $model->donviQuanly): ?>
                        <div class="small text-muted mb-1"><i class="fa fa-building me-1"></i> Phạm vi công tác:</div>
                        <div class="small text-dark mb-3">
                            <?php if ($model->loaitaikhoan): ?>
                                <div>Loại TK: <strong><?= Html::encode($model->loaitaikhoan->ten) ?></strong></div>
                            <?php endif; ?>
                            <?php if ($model->phuongxa): ?>
                                <div>Phường/Xã: <strong><?= Html::encode($model->phuongxa->ten) ?></strong></div>
                            <?php endif; ?>
                            <?php if ($model->chudautu): ?>
                                <div>Chủ đầu tư: <strong><?= Html::encode($model->chudautu->ten ?? ('#' . $model->chudautu_id)) ?></strong></div>
                            <?php endif; ?>
                            <?php if ($model->donviQuanly): ?>
                                <div>ĐV Quản lý: <strong><?= Html::encode($model->donviQuanly->ten ?? ('#' . $model->donvi_quanly_id)) ?></strong></div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <div class="small text-muted mb-1"><i class="fa fa-shield-alt me-1"></i> Nhóm quyền đang thuộc về:</div>
                    <?php if (empty($groups)): ?>
                        <div class="small text-muted fst-italic">Chưa gán nhóm quyền</div>
                    <?php else: ?>
                        <div class="d-flex flex-wrap gap-1">
                            <?php foreach ($groups as $g): ?>
                                <span class="badge bg-info-light text-primary-dark"><?= Html::encode($g->name) ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-8 mb-3">
            <div class="w-panel w-panel--full h-100">
                <nav class="nav nav-tabs nav-tabs-alt mb-3" id="tk-tabs">
                    <a class="nav-link <?= $activeTab === 'profile' ? 'active' : '' ?>"
                       href="<?= Url::to(['/quanly/tai-khoan/index', 'tab' => 'profile']) ?>"
                       data-tk-tab="profile">
                        <i class="fa fa-id-card me-1" aria-hidden="true"></i> Thông tin cá nhân
                    </a>
                    <a class="nav-link <?= $activeTab === 'password' ? 'active' : '' ?>"
                       href="<?= Url::to(['/quanly/tai-khoan/index', 'tab' => 'password']) ?>"
                       data-tk-tab="password">
                        <i class="fa fa-lock me-1" aria-hidden="true"></i> Đổi mật khẩu
                    </a>
                </nav>

                <div id="tk-pane-profile" class="tk-pane" style="<?= $activeTab === 'profile' ? '' : 'display:none;' ?>">
                    <?= Html::beginForm(['/quanly/tai-khoan/index', 'tab' => 'profile'], 'post') ?>
                        <input type="hidden" name="form_action" value="profile">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold mb-1" for="tk-username">Tên đăng nhập</label>
                                <input type="text" id="tk-username" class="form-control bg-light" value="<?= Html::encode($model->username) ?>" readonly>
                                <div class="small text-muted mt-1">Tên đăng nhập là định danh cố định, không thể thay đổi.</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold mb-1" for="tk-fullname">Họ và tên <span class="text-danger">*</span></label>
                                <input type="text" id="tk-fullname" name="fullname" class="form-control"
                                       value="<?= Html::encode($model->fullname) ?>" required maxlength="255" placeholder="Nhập họ và tên">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="fw-bold mb-1" for="tk-email">Email liên hệ</label>
                                <input type="email" id="tk-email" name="email" class="form-control"
                                       value="<?= Html::encode($model->email) ?>" maxlength="255" placeholder="email@donvi.gov.vn">
                            </div>
                        </div>
                        <div class="border-top pt-3 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fa fa-save me-1" aria-hidden="true"></i> Lưu thông tin cá nhân
                            </button>
                        </div>
                    <?= Html::endForm() ?>
                </div>

                <div id="tk-pane-password" class="tk-pane" style="<?= $activeTab === 'password' ? '' : 'display:none;' ?>">
                    <?= Html::beginForm(['/quanly/tai-khoan/index', 'tab' => 'password'], 'post') ?>
                        <input type="hidden" name="form_action" value="password">
                        <div class="mb-3">
                            <label class="fw-bold mb-1" for="tk-cur-pass">Mật khẩu hiện tại <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" id="tk-cur-pass" name="current_password" class="form-control" required placeholder="Nhập mật khẩu đang dùng">
                                <button type="button" class="btn btn-outline-secondary tk-toggle-pw" data-target="#tk-cur-pass" title="Hiện/ẩn mật khẩu">
                                    <i class="fa fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold mb-1" for="tk-new-pass">Mật khẩu mới <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="password" id="tk-new-pass" name="new_password" class="form-control" required minlength="6" placeholder="Ít nhất 6 ký tự">
                                    <button type="button" class="btn btn-outline-secondary tk-toggle-pw" data-target="#tk-new-pass" title="Hiện/ẩn mật khẩu">
                                        <i class="fa fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold mb-1" for="tk-cfm-pass">Xác nhận mật khẩu mới <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="password" id="tk-cfm-pass" name="confirm_password" class="form-control" required minlength="6" placeholder="Nhập lại mật khẩu mới">
                                    <button type="button" class="btn btn-outline-secondary tk-toggle-pw" data-target="#tk-cfm-pass" title="Hiện/ẩn mật khẩu">
                                        <i class="fa fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="border-top pt-3 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fa fa-key me-1" aria-hidden="true"></i> Cập nhật mật khẩu
                            </button>
                        </div>
                    <?= Html::endForm() ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$js = <<<JS
(function () {
    $(document).on('click', '#tk-tabs [data-tk-tab]', function (e) {
        e.preventDefault();
        var tab = $(this).data('tk-tab');
        $('#tk-tabs .nav-link').removeClass('active');
        $(this).addClass('active');
        $('.tk-pane').hide();
        $('#tk-pane-' + tab).fadeIn(120);
        if (window.history && window.history.replaceState) {
            window.history.replaceState(null, '', $(this).attr('href'));
        }
    });

    $(document).on('click', '.tk-toggle-pw', function () {
        var inp = $($(this).data('target'));
        var isPw = inp.attr('type') === 'password';
        inp.attr('type', isPw ? 'text' : 'password');
        $(this).find('i').toggleClass('fa-eye fa-eye-slash');
    });
})();
JS;
$this->registerJs($js);
?>
