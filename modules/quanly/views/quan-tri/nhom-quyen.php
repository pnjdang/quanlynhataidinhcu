<?php

use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $groups hcmgis\user\models\AuthGroup[] */
/* @var $q string */
/* @var $groupStats array */
/* @var $adminGroupId int|null */
/* @var $presets array */
/* @var $syncStat array */
/* @var $totalActiveActions int */

$this->registerCssFile('@web/css/rbac-admin.css');
$this->title = 'Quản lý nhóm quyền';
?>
<div class="w-page">
    <nav class="w-crumb" aria-label="breadcrumb">
        <?= Html::a('Trang chủ', Yii::$app->homeUrl) ?><i class="fa fa-angle-right" aria-hidden="true"></i>
        <span>Quản trị hệ thống</span><i class="fa fa-angle-right" aria-hidden="true"></i>
        <span aria-current="page"><?= Html::encode($this->title) ?></span>
    </nav>

    <div class="w-head">
        <div class="w-head__text">
            <h1 class="w-title"><i class="fa fa-shield-alt text-primary me-2" aria-hidden="true"></i><?= Html::encode($this->title) ?></h1>
            <p class="w-subtitle">Phân quyền trực quan theo Ma trận Chức năng nghiệp vụ (tự động đồng bộ <?= number_format($totalActiveActions) ?> hành động kỹ thuật &amp; các API tra cứu dùng chung).</p>
        </div>
        <div class="w-head__actions">
            <?= Html::beginForm(['sync-actions'], 'post', ['style' => 'margin: 0; display: inline-block;']) ?>
                <button type="submit" class="btn btn-outline-secondary" title="Quét lại controller và cập nhật danh sách hành động ngay lập tức">
                    <i class="fa fa-sync-alt me-1" aria-hidden="true"></i> Đồng bộ hành động
                </button>
            <?= Html::endForm() ?>

            <?= Html::beginForm(['seed-defaults'], 'post', ['style' => 'margin: 0; display: inline-block;', 'onsubmit' => 'return confirm("Đồng bộ 8 nhóm quyền chuẩn (theo 7 loại tài khoản + Admin) và tự gán tài khoản chưa có nhóm?");']) ?>
                <button type="submit" class="btn btn-outline-success" title="Khởi tạo nhóm quyền chuẩn theo auth_loaitaikhoan và gán user chưa có nhóm">
                    <i class="fa fa-layer-group me-1" aria-hidden="true"></i> Đồng bộ nhóm chuẩn
                </button>
            <?= Html::endForm() ?>

            <div class="dropdown d-inline-block">
                <button type="button" class="btn btn-outline-primary dropdown-toggle" data-toggle="dropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fa fa-magic me-1" aria-hidden="true"></i> Tạo nhanh từ mẫu
                </button>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-right" style="min-width: 300px;">
                    <?php foreach ($presets as $pKey => $pInfo): ?>
                        <a class="dropdown-item py-2" href="<?= Url::to(['nhom-quyen-form', 'preset' => $pKey]) ?>">
                            <div class="fw-bold text-dark"><?= Html::encode($pInfo['name']) ?></div>
                            <div class="small text-muted text-wrap"><?= Html::encode($pInfo['description']) ?></div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <?= Html::a('<i class="fa fa-plus me-1" aria-hidden="true"></i> Tạo nhóm quyền mới', ['nhom-quyen-form'], ['class' => 'btn btn-primary']) ?>
        </div>
    </div>

    <div class="w-toolbar">
        <?= Html::beginForm(['nhom-quyen'], 'get', ['class' => 'w-search w-search--with-btn', 'role' => 'search']) ?>
            <input class="w-search__input" type="search" name="q" value="<?= Html::encode($q) ?>"
                   placeholder="Tìm tên hoặc mô tả nhóm quyền..." aria-label="Tìm kiếm">
            <button type="submit" class="w-search__btn btn btn-primary" title="Tìm kiếm" aria-label="Tìm kiếm">
                <i class="fa fa-search" aria-hidden="true"></i>
            </button>
        <?= Html::endForm() ?>
        <div class="w-grow"></div>
        <?php if ($q !== ''): ?>
            <?= Html::a('<i class="fa fa-times me-1"></i> Bỏ lọc', ['nhom-quyen'], ['class' => 'btn btn-alt-secondary']) ?>
        <?php endif; ?>
        <?= Html::a('<i class="fa fa-users me-1"></i> Quản lý người dùng', ['nguoi-dung'], ['class' => 'btn btn-alt-secondary']) ?>
        <?= Html::a('<i class="fa fa-sliders-h me-1"></i> Cấu hình hệ thống', ['/quanly/cau-hinh/index'], ['class' => 'btn btn-alt-secondary']) ?>
    </div>

    <div class="w-panel w-panel--full p-0 overflow-hidden">
        <?php if (empty($groups)): ?>
            <div class="text-center py-5 w-muted">
                <i class="fa fa-users-slash fa-2x mb-2 d-block"></i>
                Chưa có nhóm quyền nào trong cơ sở dữ liệu. Hãy bấm <strong>"Đồng bộ nhóm chuẩn"</strong> hoặc <strong>"Tạo nhóm quyền mới"</strong>.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover table-vcenter mb-0">
                    <thead>
                        <tr>
                            <th style="width: 60px;" class="text-center">ID</th>
                            <th>Tên nhóm quyền</th>
                            <th>Mô tả</th>
                            <th class="text-center" style="width: 165px;">Chức năng đã cấp</th>
                            <th class="text-center" style="width: 130px;">Thành viên</th>
                            <th class="text-end" style="width: 190px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($groups as $g):
                            $gid = (int) $g->id;
                            $st = $groupStats[$gid] ?? ['members' => 0, 'actions' => 0, 'features' => 0, 'total_features' => 0];
                            $isAdmGroup = ($adminGroupId !== null && $gid === $adminGroupId);
                        ?>
                            <tr>
                                <td class="text-center text-muted w-num">#<?= $gid ?></td>
                                <td>
                                    <a href="<?= Url::to(['nhom-quyen-form', 'id' => $gid]) ?>" class="fw-bold text-dark">
                                        <?= Html::encode($g->name) ?>
                                    </a>
                                    <?php if ($isAdmGroup): ?>
                                        <span class="badge bg-primary-light text-primary ms-1">Hệ thống (Admin)</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-muted small"><?= Html::encode($g->description ?: '—') ?></td>
                                <td class="text-center">
                                    <span class="badge bg-info-light text-primary-dark w-num" title="<?= $st['actions'] ?> action kỹ thuật">
                                        <?= $st['features'] ?> / <?= $st['total_features'] ?> chức năng
                                    </span>
                                </td>
                                <td class="text-center">
                                    <?= Html::a(
                                        '<span class="badge bg-gray-light text-dark w-num">' . $st['members'] . ' tài khoản</span>',
                                        ['nguoi-dung', 'group_id' => $gid],
                                        ['title' => 'Xem danh sách thành viên trong nhóm']
                                    ) ?>
                                </td>
                                <td class="text-end" style="white-space: nowrap;">
                                    <?= Html::a(
                                        '<i class="fa fa-edit me-1"></i> Phân quyền',
                                        ['nhom-quyen-form', 'id' => $gid],
                                        ['class' => 'btn btn-sm btn-primary']
                                    ) ?>
                                    <?php if (!$isAdmGroup): ?>
                                        <?= Html::beginForm(['nhom-quyen-xoa', 'id' => $gid], 'post', [
                                            'class' => 'd-inline ms-1',
                                            'onsubmit' => 'return confirm("Xác nhận xóa nhóm quyền này? Các tài khoản thuộc nhóm sẽ mất quyền tương ứng.");',
                                        ]) ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa nhóm quyền">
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
