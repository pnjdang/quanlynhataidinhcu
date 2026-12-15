<?php
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\DotDangky */
/* @var $units array */

$backUrl = method_exists($this->context, 'getBackListUrl') ? $this->context->getBackListUrl() : ['index'];
$backLabel = method_exists($this->context, 'getBackListLabel') ? $this->context->getBackListLabel() : 'Danh sách đợt đăng ký';
$ctxParams = method_exists($this->context, 'withContextParams') ? $this->context->withContextParams(['id' => $model->id]) : ['id' => $model->id];

$this->title = 'Bước 3: Bốc thăm & Ban hành QĐ bố trí - ' . $model->ten;
$this->params['breadcrumbs'][] = ['label' => $backLabel, 'url' => $backUrl];
$this->params['breadcrumbs'][] = ['label' => $model->ten, 'url' => array_merge(['view'], $ctxParams)];
$this->params['breadcrumbs'][] = $this->title;

$totalUnits = count($units);
$totalCanho = 0;
$totalNendat = 0;
$totalDaBoctham = 0;
$totalDaCoQd = 0;

foreach ($units as $u) {
    if ($u['type'] === 'canho') {
        $totalCanho++;
    } else {
        $totalNendat++;
    }
    if (!empty($u['is_boctham'])) {
        $totalDaBoctham++;
    }
    if (in_array((int) ($u['tiendo_id'] ?? 1), [2, 3], true)) {
        $totalDaCoQd++;
    }
}
$percentBoctham = $totalUnits > 0 ? round(($totalDaBoctham / $totalUnits) * 100) : 0;
?>

<div class="dot-dangky-select-boctham">
    <!-- Stepper Navigation -->
    <div class="row mb-4">
        <div class="col-12">
            <ul class="nav nav-pills nav-fill bg-white p-2 rounded shadow-sm">
                <li class="nav-item">
                    <a class="nav-link" href="<?= Url::to(array_merge(['update'], $ctxParams)) ?>">
                        <i class="fa fa-edit me-1"></i> 1. Nhập thông tin đợt
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= Url::to(array_merge(['select-ccktdc'], $ctxParams)) ?>">
                        <i class="fa fa-building me-1"></i> 2. Chọn căn hộ/nền đất
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active fw-bold" href="<?= Url::to(array_merge(['select-boctham'], $ctxParams)) ?>">
                        <i class="fa fa-dice me-1"></i> 3. Bốc thăm &amp; Ban hành QĐ
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Overview Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card stat-card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon bg-primary-subtle text-primary rounded-3 p-3 me-3">
                        <i class="fa fa-home fa-2x"></i>
                    </div>
                    <div>
                        <div class="text-muted small text-uppercase fw-semibold">Tổng quỹ đã chọn</div>
                        <div class="fs-4 fw-bold text-dark"><?= number_format($totalUnits) ?></div>
                        <div class="small text-muted"><?= $totalCanho ?> căn hộ · <?= $totalNendat ?> nền đất</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon bg-success-subtle text-success rounded-3 p-3 me-3">
                        <i class="fa fa-dice fa-2x"></i>
                    </div>
                    <div class="w-100">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="text-muted small text-uppercase fw-semibold">Đã bốc thăm</div>
                            <span class="badge bg-success-subtle text-success fw-bold"><?= $percentBoctham ?>%</span>
                        </div>
                        <div class="fs-4 fw-bold text-success">
                            <?= number_format($totalDaBoctham) ?> / <?= number_format($totalUnits) ?>
                        </div>
                        <div class="progress mt-1" style="height: 6px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: <?= $percentBoctham ?>%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon bg-info-subtle text-info rounded-3 p-3 me-3">
                        <i class="fa fa-file-signature fa-2x"></i>
                    </div>
                    <div>
                        <div class="text-muted small text-uppercase fw-semibold">Đã chuyển HS / QĐ</div>
                        <div class="fs-4 fw-bold text-info"><?= number_format($totalDaCoQd) ?></div>
                        <div class="small text-muted">Đã ban hành QĐ bố trí</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon bg-warning-subtle text-warning rounded-3 p-3 me-3">
                        <i class="fa fa-clock fa-2x"></i>
                    </div>
                    <div>
                        <div class="text-muted small text-uppercase fw-semibold">Chưa có QĐ</div>
                        <div class="fs-4 fw-bold text-warning"><?= number_format(max(0, $totalUnits - $totalDaCoQd)) ?></div>
                        <div class="small text-muted">Cần bốc thăm / ban hành QĐ</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Block -->
    <div class="block block-themed shadow-sm mb-4">
        <div class="block-header bg-primary">
            <h3 class="block-title">
                <i class="fa fa-list-check me-2"></i>Danh sách căn hộ / nền đất thực hiện Bốc thăm &amp; Ban hành QĐ bố trí
            </h3>
            <div class="block-options">
                <span class="badge bg-white text-primary fw-bold px-3 py-2">
                    Tổng: <span id="badge-total-count"><?= $totalUnits ?></span> mục
                </span>
            </div>
        </div>

        <!-- Filter & Search Toolbar -->
        <div class="p-3 border-bottom bg-body-light d-flex flex-wrap align-items-center gap-3">
            <div class="input-group" style="max-width: 360px;">
                <span class="input-group-text bg-white border-end-0"><i class="fa fa-search text-muted"></i></span>
                <input type="text" id="unit-search-input" class="form-control border-start-0 ps-0" placeholder="Tìm theo mã căn/nền, chung cư, chủ hộ, số QĐ…" autocomplete="off">
            </div>

            <div class="d-flex align-items-center gap-2">
                <label class="small text-muted mb-0 fw-semibold">Loại hình:</label>
                <select id="filter-type" class="form-select form-select-sm" style="width: 140px;">
                    <option value="all">Tất cả</option>
                    <option value="canho">Căn hộ</option>
                    <option value="nendat">Nền đất</option>
                </select>
            </div>

            <div class="d-flex align-items-center gap-2">
                <label class="small text-muted mb-0 fw-semibold">Trạng thái:</label>
                <select id="filter-status" class="form-select form-select-sm" style="width: 180px;">
                    <option value="all">Tất cả</option>
                    <option value="da_boctham">Đã bốc thăm</option>
                    <option value="chua_boctham">Chưa bốc thăm</option>
                    <option value="da_qd">Đã ban hành QĐ</option>
                </select>
            </div>

            <div class="ms-auto text-muted small">
                Hiển thị <strong id="visible-row-count"><?= $totalUnits ?></strong> / <?= $totalUnits ?> dòng
            </div>
        </div>

        <div class="block-content p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-vcenter table-hover mb-0" id="table-boctham" style="font-size: 13px;">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" style="width: 45px;">#</th>
                            <th class="text-center" style="width: 95px;">Loại</th>
                            <th class="text-center" style="min-width: 120px;">Mã căn / Nền</th>
                            <th style="min-width: 210px;">Chung cư / Khu TĐC</th>
                            <th style="min-width: 165px;">Chủ hộ</th>
                            <th style="min-width: 190px;">Tiến độ &amp; Quyết định</th>
                            <th class="text-center" style="min-width: 280px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody id="tbody-units">
                        <?php if (empty($units)): ?>
                            <tr id="tr-no-data">
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="fa fa-info-circle me-1"></i> Chưa có căn hộ hoặc nền đất nào được chọn trong đợt này.
                                    <a href="<?= Url::to(array_merge(['select-ccktdc'], $ctxParams)) ?>" class="ms-1 fw-bold">Chọn ngay ở Bước 2</a>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($units as $idx => $u): ?>
                                <?php
                                $typeLabel = $u['type'] === 'canho' ? 'Căn hộ' : 'Nền đất';
                                $typeBadgeClass = $u['type'] === 'canho' ? 'bg-info text-white' : 'bg-warning text-dark';
                                $isBocTham = !empty($u['is_boctham']);
                                $isDacBiet = !empty($u['trangthai_dacbiet']);
                                $tdId = (int) ($u['tiendo_id'] ?? 1);
                                $tdName = $u['tiendo_name'] ?? 'Chưa bố trí';
                                $tdClass = ($tdId === 2) ? 'bg-success text-white' : (($tdId === 3) ? 'bg-primary text-white' : 'bg-secondary text-white');
                                $hasQd = in_array($tdId, [2, 3], true) || !empty($u['so_qd']);
                                $btFilesCount = (int) ($u['boctham_files_count'] ?? 0);
                                ?>
                                <tr class="unit-row"
                                    data-id="<?= $u['id'] ?>"
                                    data-type="<?= $u['type'] ?>"
                                    data-status="<?= $isBocTham ? 'da_boctham' : 'chua_boctham' ?>"
                                    data-hasqd="<?= $hasQd ? '1' : '0' ?>"
                                    data-search="<?= Html::encode(mb_strtolower($u['code'] . ' ' . ($u['madinhdanh'] ?? '') . ' ' . $u['building'] . ' ' . $u['sub_info'] . ' ' . ($u['chuho'] ?? '') . ' ' . ($u['so_qd'] ?? ''), 'UTF-8')) ?>">
                                    <td class="text-center fw-semibold row-stt"><?= $idx + 1 ?></td>
                                    <td class="text-center">
                                        <span class="badge <?= $typeBadgeClass ?>"><?= $typeLabel ?></span>
                                        <?php if ($isDacBiet): ?>
                                            <div class="mt-1"><span class="badge bg-warning text-dark"><i class="fa fa-star me-1"></i>Đặc biệt</span></div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="<?= Html::encode($u['view_url']) ?>" target="_blank" class="fw-bold text-primary text-decoration-none">
                                            <?= Html::encode($u['code']) ?>
                                        </a>
                                        <?php if (!empty($u['madinhdanh'])): ?>
                                            <div class="small text-muted">#<?= Html::encode($u['madinhdanh']) ?></div>
                                        <?php endif; ?>
                                        <div class="small text-muted"><?= !empty($u['dientich']) ? number_format($u['dientich'], 1, ',', '.') . ' m²' : '' ?></div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark"><?= Html::encode($u['building']) ?></div>
                                        <div class="small text-muted"><?= Html::encode($u['sub_info']) ?></div>
                                    </td>
                                    <td>
                                        <?php if (!empty($u['chuho_list'])): ?>
                                            <?php foreach ($u['chuho_list'] as $name): ?>
                                                <div class="mb-1"><i class="fa fa-user text-muted me-1 small"></i><strong><?= Html::encode($name) ?></strong></div>
                                            <?php endforeach; ?>
                                        <?php elseif (!empty($u['chuho'])): ?>
                                            <div><i class="fa fa-user text-muted me-1 small"></i><strong><?= Html::encode($u['chuho']) ?></strong></div>
                                        <?php else: ?>
                                            <span class="text-muted fst-italic">Chưa cập nhật chủ hộ</span>
                                        <?php endif; ?>
                                        <?php if ($isBocTham): ?>
                                            <span class="badge bg-success text-white mt-1"><i class="fa fa-check-circle me-1"></i>Đã bốc thăm<?= $btFilesCount > 0 ? " ({$btFilesCount} file)" : '' ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-light text-muted border mt-1"><i class="fa fa-clock me-1"></i>Chưa bốc thăm</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge <?= $tdClass ?> mb-1"><?= Html::encode($tdName) ?></span>
                                        <?php if (!empty($u['so_qd'])): ?>
                                            <div class="small text-dark">QĐ: <strong><?= Html::encode($u['so_qd']) ?></strong>
                                                <?php if ((int)($u['qd_count'] ?? 0) > 1): ?>
                                                    <span class="badge bg-info text-white">+<?= ((int)$u['qd_count']) - 1 ?></span>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                        <?php if (!empty($u['qd_khong_sudung'])): ?>
                                            <div class="mt-1"><span class="badge bg-danger text-white">QĐ không sử dụng nữa</span></div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center text-nowrap">
                                        <button type="button"
                                                class="btn btn-sm <?= $isBocTham ? 'btn-outline-success' : 'btn-success' ?> btn-open-boctham me-1"
                                                data-id="<?= $u['id'] ?>"
                                                data-type="<?= $u['type'] ?>"
                                                data-code="<?= Html::encode($u['code']) ?>"
                                                title="Mở cửa sổ Bốc thăm (Pháp lý, Chủ hộ & Minh chứng bốc thăm)">
                                            <i class="fa fa-dice me-1"></i>Bốc thăm
                                        </button>
                                        <button type="button"
                                                class="btn btn-sm <?= ($tdId >= 2) ? 'btn-outline-primary' : 'btn-primary' ?> btn-open-banhanh-qd me-1"
                                                data-id="<?= $u['id'] ?>"
                                                data-type="<?= $u['type'] ?>"
                                                data-code="<?= Html::encode($u['code']) ?>"
                                                title="Mở cửa sổ Ban hành Quyết định bố trí">
                                            <i class="fa fa-file-signature me-1"></i>Ban hành QĐ
                                        </button>
                                        <button type="button"
                                                class="btn btn-sm btn-outline-info btn-open-timeline me-1"
                                                data-id="<?= $u['id'] ?>"
                                                data-type="<?= $u['type'] ?>"
                                                data-code="<?= Html::encode($u['code']) ?>"
                                                title="Xem lộ trình xử lý hồ sơ & tệp đính kèm">
                                            <i class="fa fa-route"></i>
                                        </button>
                                        <?php if ($tdId !== 2): ?>
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-danger btn-delete-unit"
                                                    data-id="<?= $u['id'] ?>"
                                                    data-type="<?= $u['type'] ?>"
                                                    data-code="<?= Html::encode($u['code']) ?>"
                                                    title="Xóa khỏi đợt">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="dot-sticky-spacer"></div>
        <div class="dot-sticky-action-bar">
            <div class="content py-0">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <a href="<?= Url::to(array_merge(['select-ccktdc'], $ctxParams)) ?>" class="btn btn-secondary">
                        <i class="fa fa-arrow-left me-1"></i> Quay lại Bước 2
                    </a>
                    <a href="<?= Url::to(array_merge(['view'], $ctxParams)) ?>" class="btn btn-success px-4">
                        <i class="fa fa-check me-1"></i> Hoàn tất &amp; Xem chi tiết đợt
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Bốc Thăm / Ban Hành QĐ / Lộ Trình -->
<div class="modal fade" id="modal-boctham" tabindex="-1" aria-labelledby="modalBocthamLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white py-3">
                <h5 class="modal-title mb-0 text-white" id="modalBocthamLabel">
                    <i class="fa fa-dice me-2"></i>Xử lý hồ sơ căn hộ / nền đất
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>
            <div class="modal-body p-3" id="modal-boctham-content">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status"></div>
                    <div class="mt-2 text-muted fw-semibold">Đang tải thông tin...</div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$deleteUrl = Url::to(['delete-unit-from-dot']);
$bocthamModalUrl = Url::to(['boctham-modal']);
$banhanhQdModalUrl = Url::to(['banhanh-qd-modal']);
$timelineUrl = Url::to(['timeline']);
$dotId = (int)$model->id;

$this->registerCss(<<<CSS
.stat-card { border-radius: .65rem; transition: transform .15s ease-in-out, box-shadow .15s ease-in-out; }
.stat-card:hover { transform: translateY(-2px); box-shadow: 0 .5rem 1rem rgba(0,0,0,.08) !important; }
.stat-icon { width: 56px; height: 56px; display: inline-flex; align-items: center; justify-content: center; }
.dot-sticky-action-bar {
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    z-index: 1030;
    background: rgba(255, 255, 255, 0.96);
    backdrop-filter: blur(8px);
    border-top: 1px solid #dee2e6;
    box-shadow: 0 -4px 16px rgba(15, 23, 42, 0.08);
    padding: 0.75rem 0;
}
.dot-sticky-spacer {
    height: 76px;
}
.unit-row:hover { background-color: #f8faff !important; }
#modal-boctham .modal-dialog { max-width: 95vw !important; width: 95vw !important; }
@media (min-width: 1400px) {
    #modal-boctham .modal-dialog { max-width: 1380px !important; width: 95% !important; }
}
CSS);

$js = <<<JS
(function($) {
    var dotId = {$dotId};
    var deleteUrl = '{$deleteUrl}';
    var bocthamModalUrl = '{$bocthamModalUrl}';
    var banhanhQdModalUrl = '{$banhanhQdModalUrl}';
    var timelineUrl = '{$timelineUrl}';
    var modalEl = document.getElementById('modal-boctham');
    var modalObj = new bootstrap.Modal(modalEl);

    function filterTable() {
        var query = $('#unit-search-input').val().toLowerCase().trim();
        var typeFilter = $('#filter-type').val();
        var statusFilter = $('#filter-status').val();
        var visibleCount = 0;

        $('.unit-row').each(function() {
            var \$row = $(this);
            var searchTxt = (\$row.data('search') || '').toString();
            var type = \$row.data('type') || '';
            var status = \$row.data('status') || '';
            var hasqd = String(\$row.data('hasqd') || '0');

            var matchSearch = (query === '' || searchTxt.indexOf(query) !== -1);
            var matchType = (typeFilter === 'all' || type === typeFilter);
            var matchStatus = (statusFilter === 'all')
                || (statusFilter === 'da_qd' && hasqd === '1')
                || (statusFilter !== 'da_qd' && status === statusFilter);

            if (matchSearch && matchType && matchStatus) {
                \$row.show();
                visibleCount++;
                \$row.find('.row-stt').text(visibleCount);
            } else {
                \$row.hide();
            }
        });
        $('#visible-row-count').text(visibleCount);
    }

    $('#unit-search-input').on('keyup input', filterTable);
    $('#filter-type, #filter-status').on('change', filterTable);

    function openAjaxModal(titleHtml, url) {
        $('#modalBocthamLabel').html(titleHtml);
        $('#modal-boctham-content').html(
            '<div class="text-center py-5">' +
            '  <div class="spinner-border text-primary" role="status"></div>' +
            '  <div class="mt-2 text-muted fw-semibold">Đang tải thông tin...</div>' +
            '</div>'
        );
        modalObj.show();
        $('#modal-boctham-content').load(url, function(response, status, xhr) {
            if (status === 'error') {
                $('#modal-boctham-content').html(
                    '<div class="alert alert-danger mb-0"><i class="fa fa-exclamation-triangle me-1"></i> Không thể tải dữ liệu: ' + (xhr.statusText || 'Lỗi hệ thống') + '</div>'
                );
            }
        });
    }

    $(document).on('click', '.btn-open-boctham', function(e) {
        e.preventDefault();
        var id = $(this).data('id'), type = $(this).data('type'), code = $(this).data('code') || ('#' + id);
        openAjaxModal(
            '<i class="fa fa-dice me-2"></i>Cập nhật Bốc thăm: <strong>' + code + '</strong>',
            bocthamModalUrl + '?id=' + id + '&dot_id=' + dotId + '&type=' + type + '&_t=' + Date.now()
        );
    });

    $(document).on('click', '.btn-open-banhanh-qd', function(e) {
        e.preventDefault();
        var id = $(this).data('id'), type = $(this).data('type'), code = $(this).data('code') || ('#' + id);
        openAjaxModal(
            '<i class="fa fa-file-signature me-2"></i>Ban hành Quyết định bố trí: <strong>' + code + '</strong>',
            banhanhQdModalUrl + '?id=' + id + '&dot_id=' + dotId + '&type=' + type + '&_t=' + Date.now()
        );
    });

    $(document).on('click', '.btn-open-timeline', function(e) {
        e.preventDefault();
        var id = $(this).data('id'), type = $(this).data('type'), code = $(this).data('code') || ('#' + id);
        openAjaxModal(
            '<i class="fa fa-route me-2"></i>Lộ trình xử lý hồ sơ: <strong>' + code + '</strong>',
            timelineUrl + '?id=' + id + '&type=' + type + '&_t=' + Date.now()
        );
    });

    // Ghi nhận nút bấm Lưu nháp / Lưu và chuyển HS trước khi submit form Ban hành QĐ
    $(document).on('click', '.btn-qd-submit', function() {
        var act = $(this).data('action') || 'draft';
        $('#qd-submit-action-input').val(act);
    });

    $(document).on('submit', '#form-boctham-modal, #form-banhanh-qd-modal', function(e) {
        e.preventDefault();
        var form = this;
        var \$form = $(form);
        var \$btns = \$form.find('button[type="submit"]');
        var \$clickedBtn = \$form.find('button[type="submit"][data-action="' + ($('#qd-submit-action-input').val() || 'draft') + '"]');
        if (!\$clickedBtn.length) \$clickedBtn = \$btns.first();
        var origHtml = \$clickedBtn.html();

        \$btns.prop('disabled', true);
        \$clickedBtn.html('<i class="fa fa-spinner fa-spin me-1"></i> Đang xử lý...');

        $.ajax({
            url: \$form.attr('action'),
            type: 'POST',
            data: new FormData(form),
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(res) {
                if (res && res.success) {
                    modalObj.hide();
                    alert(res.message || 'Lưu thông tin thành công!');
                    location.reload();
                } else {
                    alert((res && res.message) ? res.message : 'Có lỗi xảy ra khi lưu.');
                    \$btns.prop('disabled', false);
                    \$clickedBtn.html(origHtml);
                }
            },
            error: function(xhr) {
                alert('Lỗi hệ thống khi gửi dữ liệu: ' + (xhr.responseText || xhr.statusText));
                \$btns.prop('disabled', false);
                \$clickedBtn.html(origHtml);
            }
        });
    });

    $(document).on('click', '.btn-delete-unit', function(e) {
        e.preventDefault();
        var unitId = $(this).data('id');
        var unitType = $(this).data('type');
        var unitCode = $(this).data('code') || ('#' + unitId);
        var typeLabel = unitType === 'canho' ? 'Căn hộ' : 'Nền đất';

        if (!confirm('Bạn có chắc chắn muốn xóa ' + typeLabel + ' ' + unitCode + ' khỏi đợt đăng ký này?')) {
            return;
        }
        $.ajax({
            url: deleteUrl,
            type: 'POST',
            dataType: 'json',
            data: { dot_id: dotId, type: unitType, unit_id: unitId, _csrf: yii.getCsrfToken() },
            success: function(res) {
                if (res && res.success) {
                    alert(res.message || 'Đã xóa thành công!');
                    location.reload();
                } else {
                    alert('Lỗi: ' + (res && res.message ? res.message : 'Không thể xóa.'));
                }
            },
            error: function(xhr) {
                alert('Lỗi kết nối: ' + (xhr.responseText || xhr.statusText));
            }
        });
    });
})(jQuery);
JS;
$this->registerJs($js);
?>
