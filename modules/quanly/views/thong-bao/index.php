<?php

use yii\helpers\Html;
use yii\helpers\Json;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $activeTab string */
/* @var $onlyUnread bool */
/* @var $notifications app\modules\quanly\models\SysNotification[] */
/* @var $unreadCount int */
/* @var $allowedMetaList array */
/* @var $savedPrefMap array */

$this->registerCssFile('@web/css/rbac-admin.css');
$this->title = 'Trung tâm thông báo';

$markReadUrl = Url::to(['mark-read']);
$markAllUrl = Url::to(['mark-all-read']);
?>
<div class="w-page">
    <nav class="w-crumb" aria-label="breadcrumb">
        <?= Html::a('Trang chủ', Yii::$app->homeUrl) ?><i class="fa fa-angle-right" aria-hidden="true"></i>
        <span aria-current="page"><?= Html::encode($this->title) ?></span>
    </nav>

    <div class="w-head">
        <div class="w-head__text">
            <h1 class="w-title"><i class="fa fa-bell text-warning me-2" aria-hidden="true"></i><?= Html::encode($this->title) ?></h1>
            <p class="w-subtitle">Theo dõi các đợt đăng ký mới, phê duyệt quy trình, cập nhật hợp đồng, nhắc hạn bố trí và tùy chỉnh thông báo muốn nhận.</p>
        </div>
        <div class="w-head__actions">
            <?php if ($unreadCount > 0): ?>
                <button type="button" class="btn btn-outline-primary" id="btn-tb-page-read-all">
                    <i class="fa fa-check-double me-1"></i> Đánh dấu tất cả đã đọc (<?= (int) $unreadCount ?>)
                </button>
            <?php endif; ?>
        </div>
    </div>

    <nav class="nav nav-tabs nav-tabs-alt mb-3">
        <a class="nav-link <?= $activeTab === 'all' ? 'active' : '' ?>" href="<?= Url::to(['index', 'tab' => 'all']) ?>">
            <i class="fa fa-inbox me-1"></i> Hộp thông báo
            <?php if ($unreadCount > 0): ?>
                <span class="badge rounded-pill bg-danger text-white ms-1"><?= (int) $unreadCount ?> chưa đọc</span>
            <?php endif; ?>
        </a>
        <a class="nav-link <?= $activeTab === 'prefs' ? 'active' : '' ?>" href="<?= Url::to(['index', 'tab' => 'prefs']) ?>">
            <i class="fa fa-sliders-h me-1"></i> Cài đặt thông báo của tôi
        </a>
    </nav>

    <?php if ($activeTab === 'all'): ?>
        <div class="w-toolbar mb-3">
            <div class="btn-group btn-group-sm">
                <?= Html::a('Tất cả', ['index', 'tab' => 'all'], ['class' => 'btn ' . (!$onlyUnread ? 'btn-primary' : 'btn-alt-secondary')]) ?>
                <?= Html::a('Chỉ chưa đọc', ['index', 'tab' => 'all', 'only_unread' => 1], ['class' => 'btn ' . ($onlyUnread ? 'btn-primary' : 'btn-alt-secondary')]) ?>
            </div>
        </div>

        <div class="w-panel w-panel--full p-0 overflow-hidden">
            <?php if (empty($notifications)): ?>
                <div class="text-center py-5 w-muted">
                    <i class="fa fa-bell-slash fa-2x mb-2 d-block"></i>
                    <?= $onlyUnread ? 'Bạn không có thông báo chưa đọc nào.' : 'Hộp thông báo hiện đang trống.' ?>
                </div>
            <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($notifications as $n): ?>
                        <a href="<?= Html::encode($n->link_url ?: '#') ?>"
                           class="list-group-item list-group-item-action d-flex align-items-start gap-3 py-3 tb-page-item <?= $n->is_read ? '' : 'bg-light' ?>"
                           data-id="<?= (int) $n->id ?>"
                           data-read="<?= $n->is_read ? '1' : '0' ?>">
                            <div class="pt-1">
                                <i class="<?= Html::encode($n->icon ?: 'fa fa-bell text-primary') ?> fa-lg"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center gap-2">
                                    <span class="<?= $n->is_read ? 'text-dark' : 'fw-bold text-dark' ?>">
                                        <?= Html::encode($n->title) ?>
                                        <?php if (!$n->is_read): ?>
                                            <span class="badge bg-primary text-white ms-1">Mới</span>
                                        <?php endif; ?>
                                    </span>
                                    <span class="small text-muted text-nowrap"><?= Html::encode($n->getTimeAgo()) ?></span>
                                </div>
                                <?php if (!empty($n->message)): ?>
                                    <div class="small text-muted mt-1"><?= Html::encode($n->message) ?></div>
                                <?php endif; ?>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="w-panel w-panel--full">
            <h2 class="w-panel__title mb-1">Tùy chọn thông báo theo quyền tài khoản</h2>
            <p class="small text-muted mb-3">
                Chỉ hiển thị các loại thông báo thuộc chức năng bạn đã được phân quyền (đồng bộ với bảng <code>sys_user_notif_pref</code>).
            </p>
            <?= Html::beginForm(['index', 'tab' => 'prefs'], 'post') ?>
                <?php if (empty($allowedMetaList)): ?>
                    <div class="alert alert-light border text-muted small">
                        Tài khoản của bạn hiện chưa có loại thông báo nào thuộc phạm vi quyền đang gán.
                    </div>
                <?php else: ?>
                    <div class="d-flex flex-column gap-2 mb-3">
                        <?php foreach ($allowedMetaList as $nt):
                            $tKey = $nt['type'];
                            $checked = array_key_exists($tKey, $savedPrefMap) ? (bool) $savedPrefMap[$tKey] : true;
                        ?>
                            <label class="border rounded px-3 py-2 d-flex align-items-start gap-2 mb-0" style="cursor: pointer;">
                                <input type="checkbox" class="mt-1" name="notifTypes[]" value="<?= Html::encode($tKey) ?>" <?= $checked ? 'checked' : '' ?>>
                                <span>
                                    <strong class="d-block text-dark"><?= Html::encode($nt['label']) ?></strong>
                                    <span class="small text-muted"><?= Html::encode($nt['desc']) ?></span>
                                </span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-save me-1"></i> Lưu cài đặt thông báo
                    </button>
                <?php endif; ?>
            <?= Html::endForm() ?>
        </div>
    <?php endif; ?>
</div>

<?php
$markReadJs = Json::encode($markReadUrl);
$markAllJs = Json::encode($markAllUrl);
$js = <<<JS
(function () {
    $(document).on('click', '.tb-page-item', function () {
        var id = $(this).data('id');
        if ($(this).data('read') === 0 || $(this).data('read') === '0') {
            if (navigator.sendBeacon) {
                var fd = new FormData();
                fd.append('id', id);
                navigator.sendBeacon({$markReadJs}, fd);
            } else {
                $.post({$markReadJs}, { id: id });
            }
        }
    });

    $('#btn-tb-page-read-all').on('click', function () {
        $.post({$markAllJs}, {}, function () {
            window.location.reload();
        }, 'json');
    });
})();
JS;
$this->registerJs($js);
?>
