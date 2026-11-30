<?php
/**
 * Widget Chuông thông báo trên thanh #page-header (views/layouts/topmenu/header.php).
 * Kết nối trực tiếp NotificationService + bảng sys_user_notif_pref.
 *
 * @var yii\web\View $this
 */

use app\modules\quanly\services\NotificationService;
use yii\helpers\Html;
use yii\helpers\Json;
use yii\helpers\Url;

if (!Yii::$app->has('user', true) || Yii::$app->user->isGuest) {
    return;
}

$userId = (int) Yii::$app->user->id;
try {
    NotificationService::syncRemindersForUser($userId);
    $initialUnread = NotificationService::getUnreadCount($userId);
} catch (\Throwable $e) {
    $initialUnread = 0;
}
$summaryUrl = Url::to(['/quanly/thong-bao/summary']);
$markReadUrl = Url::to(['/quanly/thong-bao/mark-read']);
$markAllUrl = Url::to(['/quanly/thong-bao/mark-all-read']);
$inboxUrl = Url::to(['/quanly/thong-bao/index']);
$prefsUrl = Url::to(['/quanly/thong-bao/index', 'tab' => 'prefs']);
?>
<div class="dropdown d-inline-block ms-2" id="hdr-notif-wrap">
    <button type="button"
            class="btn btn-alt-secondary position-relative"
            id="page-header-notif-dropdown"
            data-toggle="dropdown"
            data-bs-toggle="dropdown"
            aria-haspopup="true"
            aria-expanded="false"
            title="Thông báo của bạn"
            aria-label="Thông báo">
        <i class="fa fa-fw fa-bell" aria-hidden="true"></i>
        <span id="hdr-notif-badge"
              class="badge bg-danger text-white rounded-pill position-absolute"
              style="top: -5px; right: -5px; font-size: 10px; line-height: 1.2; padding: 2px 5px; <?= $initialUnread > 0 ? '' : 'display:none;' ?>">
            <?= $initialUnread > 99 ? '99+' : $initialUnread ?>
        </span>
    </button>

    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right dropdown-menu-end p-0 shadow"
         aria-labelledby="page-header-notif-dropdown"
         style="width: 360px; max-width: 92vw;">
        <div class="px-3 py-2 border-bottom bg-light d-flex align-items-center justify-content-between">
            <strong class="text-dark small text-uppercase">Thông báo</strong>
            <button type="button" class="btn btn-link btn-sm p-0 text-primary text-decoration-none" id="hdr-notif-read-all">
                Đánh dấu tất cả đã đọc
            </button>
        </div>

        <div id="hdr-notif-list" style="max-height: 340px; overflow-y: auto;">
            <div class="p-3 text-center text-muted small">Đang tải thông báo...</div>
        </div>

        <div class="px-3 py-2 border-top bg-light d-flex justify-content-between align-items-center small">
            <a href="<?= Html::encode($inboxUrl) ?>" class="fw-bold text-primary text-decoration-none">
                <i class="fa fa-list me-1" aria-hidden="true"></i> Xem tất cả
            </a>
            <a href="<?= Html::encode($prefsUrl) ?>" class="text-muted text-decoration-none">
                <i class="fa fa-cog me-1" aria-hidden="true"></i> Cài đặt
            </a>
        </div>
    </div>
</div>

<?php
$summaryJs = Json::encode($summaryUrl);
$markReadJs = Json::encode($markReadUrl);
$markAllJs = Json::encode($markAllUrl);
$bellJs = <<<JS
(function () {
    var lastFetchAt = 0;

    function esc(s) {
        return String(s == null ? '' : s)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function updateBadge(n) {
        n = parseInt(n || 0, 10);
        var b = $('#hdr-notif-badge');
        if (n > 0) {
            b.text(n > 99 ? '99+' : n).show();
        } else {
            b.hide();
        }
    }

    function renderItems(items) {
        var box = $('#hdr-notif-list');
        if (!items || !items.length) {
            box.html('<div class="p-4 text-center text-muted small"><i class="fa fa-bell-slash d-block mb-1"></i>Chưa có thông báo mới.</div>');
            return;
        }
        var html = '';
        for (var i = 0; i < items.length; i++) {
            var it = items[i];
            var unreadCls = it.is_read ? '' : 'bg-light';
            var titleCls = it.is_read ? 'text-dark' : 'fw-bold text-dark';
            var dotHtml = it.is_read ? '' : '<span class="badge bg-primary text-white ms-1">Mới</span>';
            var msgHtml = it.message ? '<div class="small text-muted text-truncate">' + esc(it.message) + '</div>' : '';
            html += '<a href="' + esc(it.link_url || '#') + '" class="dropdown-item py-2 px-3 border-bottom d-flex align-items-start gap-2 hdr-notif-item ' + unreadCls + '" data-id="' + it.id + '" data-read="' + (it.is_read ? 1 : 0) + '" style="white-space: normal;">'
                + '<span class="pt-1"><i class="' + esc(it.icon) + '"></i></span>'
                + '<span class="flex-grow-1" style="min-width: 0;">'
                + '<span class="d-block small ' + titleCls + '">' + esc(it.title) + dotHtml + '</span>'
                + msgHtml
                + '<span class="d-block text-muted" style="font-size: 11px;">' + esc(it.time_ago) + '</span>'
                + '</span></a>';
        }
        box.html(html);
    }

    function loadSummary(withList) {
        var now = Date.now();
        if (withList && now - lastFetchAt < 1500 && $('#hdr-notif-list .hdr-notif-item').length) {
            return;
        }
        lastFetchAt = now;
        $.getJSON({$summaryJs}, function (res) {
            if (!res || !res.success) return;
            updateBadge(res.unread);
            if (withList) {
                renderItems(res.items || []);
            }
        });
    }

    $('#hdr-notif-wrap').on('show.bs.dropdown', function () {
        loadSummary(true);
    });
    $('#page-header-notif-dropdown').on('click', function () {
        loadSummary(true);
    });

    $(document).on('click', '.hdr-notif-item', function () {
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

    $('#hdr-notif-read-all').on('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        $.post({$markAllJs}, {}, function (res) {
            updateBadge(0);
            $('.hdr-notif-item').removeClass('bg-light').data('read', 1);
            $('.hdr-notif-item .badge').remove();
            $('.hdr-notif-item .fw-bold').removeClass('fw-bold');
        }, 'json');
    });

    setInterval(function () {
        if (document.visibilityState === 'visible') {
            loadSummary(false);
        }
    }, 60000);
})();
JS;
$this->registerJs($bellJs);
?>
