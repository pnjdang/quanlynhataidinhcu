<?php
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\DotDangky */
/* @var $units array */

$this->title = 'Bước 3: Bốc thăm căn hộ / nền đất - ' . $model->ten;
$this->params['breadcrumbs'][] = ['label' => 'Danh sách đợt đăng ký', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->ten, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = $this->title;

// Thống kê nhanh
$totalUnits = count($units);
$totalCanho = 0;
$totalNendat = 0;
$totalDaBoctham = 0;

foreach ($units as $u) {
    if ($u['type'] === 'canho') {
        $totalCanho++;
    } else {
        $totalNendat++;
    }
    if (!empty($u['is_boctham'])) {
        $totalDaBoctham++;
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
                    <a class="nav-link" href="<?= Url::to(['update', 'id' => $model->id]) ?>">
                        <i class="fa fa-edit me-1"></i> 1. Nhập thông tin đợt
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= Url::to(['select-ccktdc', 'id' => $model->id]) ?>">
                        <i class="fa fa-building me-1"></i> 2. Chọn căn hộ/nền đất
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active fw-bold" href="<?= Url::to(['select-boctham', 'id' => $model->id]) ?>">
                        <i class="fa fa-dice me-1"></i> 3. Bốc thăm căn hộ/nền đất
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
                        <div class="fs-4 fw-bold text-dark" id="stat-total-units"><?= number_format($totalUnits) ?></div>
                        <div class="small text-muted">Căn hộ &amp; nền đất</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon bg-info-subtle text-info rounded-3 p-3 me-3">
                        <i class="fa fa-building fa-2x"></i>
                    </div>
                    <div>
                        <div class="text-muted small text-uppercase fw-semibold">Căn hộ chung cư</div>
                        <div class="fs-4 fw-bold text-info" id="stat-total-canho"><?= number_format($totalCanho) ?></div>
                        <div class="small text-muted">Chung cư</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon bg-warning-subtle text-warning rounded-3 p-3 me-3">
                        <i class="fa fa-map-marked-alt fa-2x"></i>
                    </div>
                    <div>
                        <div class="text-muted small text-uppercase fw-semibold">Nền đất TĐC</div>
                        <div class="fs-4 fw-bold text-warning" id="stat-total-nendat"><?= number_format($totalNendat) ?></div>
                        <div class="small text-muted">Khu TĐC</div>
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
                            <span class="badge bg-success-subtle text-success fw-bold" id="stat-percent"><?= $percentBoctham ?>%</span>
                        </div>
                        <div class="fs-4 fw-bold text-success">
                            <span id="stat-boctham"><?= number_format($totalDaBoctham) ?></span> / <?= number_format($totalUnits) ?>
                        </div>
                        <div class="progress mt-1" style="height: 6px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: <?= $percentBoctham ?>%" id="stat-progress-bar"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Block -->
    <div class="block block-themed shadow-sm mb-4">
        <div class="block-header bg-primary">
            <h3 class="block-title">
                <i class="fa fa-list-check me-2"></i>Danh sách căn hộ / nền đất bốc thăm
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
                <input type="text" id="unit-search-input" class="form-control border-start-0 ps-0" placeholder="Tìm theo mã căn/nền, chung cư, chủ hộ…" autocomplete="off">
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
                <select id="filter-status" class="form-select form-select-sm" style="width: 160px;">
                    <option value="all">Tất cả</option>
                    <option value="da_boctham">Đã bốc thăm</option>
                    <option value="chua_boctham">Chưa bốc thăm</option>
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
                            <th class="text-center" style="width: 100px;">Loại</th>
                            <th class="text-center" style="min-width: 130px;">Số hiệu căn / Nền</th>
                            <th style="min-width: 220px;">Chung cư / Khu TĐC</th>
                            <th style="min-width: 160px;">Thông tin vị trí</th>
                            <th class="text-end" style="width: 100px;">Diện tích</th>
                            <th class="text-end" style="min-width: 130px;">Giá trị HĐ</th>
                            <th style="min-width: 160px;">Chủ hộ</th>
                            <th class="text-center" style="width: 110px;">Đặc biệt</th>
                            <th class="text-center" style="min-width: 220px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody id="tbody-units">
                        <?php if (empty($units)): ?>
                            <tr id="tr-no-data">
                                <td colspan="10" class="text-center py-4 text-muted">
                                    <i class="fa fa-info-circle me-1"></i> Chưa có căn hộ hoặc nền đất nào được chọn trong đợt này.
                                    <a href="<?= Url::to(['select-ccktdc', 'id' => $model->id]) ?>" class="ms-1 fw-bold">Chọn ngay ở Bước 2</a>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($units as $idx => $u): ?>
                                <?php
                                $typeLabel = $u['type'] === 'canho' ? 'Căn hộ' : 'Nền đất';
                                $typeBadgeClass = $u['type'] === 'canho' ? 'bg-info text-dark' : 'bg-warning text-dark';
                                $isBocTham = !empty($u['is_boctham']);
                                $isDacBiet = !empty($u['trangthai_dacbiet']);
                                ?>
                                <tr class="unit-row"
                                    data-id="<?= $u['id'] ?>"
                                    data-type="<?= $u['type'] ?>"
                                    data-status="<?= $isBocTham ? 'da_boctham' : 'chua_boctham' ?>"
                                    data-code="<?= Html::encode($u['code']) ?>"
                                    data-search="<?= Html::encode(mb_strtolower($u['code'] . ' ' . $u['building'] . ' ' . $u['sub_info'] . ' ' . ($u['chuho'] ?? '') . ($isDacBiet ? ' đặc biệt' : ''), 'UTF-8')) ?>">
                                    <td class="text-center fw-semibold row-stt"><?= $idx + 1 ?></td>
                                    <td class="text-center">
                                        <span class="badge <?= $typeBadgeClass ?>"><?= $typeLabel ?></span>
                                    </td>
                                    <td class="text-center fw-bold text-primary">
                                        <?= Html::encode($u['code']) ?>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark"><?= Html::encode($u['building']) ?></div>
                                    </td>
                                    <td>
                                        <span class="text-muted"><?= Html::encode($u['sub_info']) ?></span>
                                    </td>
                                    <td class="text-end">
                                        <?= !empty($u['dientich']) ? number_format($u['dientich'], 1, ',', '.') . ' m²' : '-' ?>
                                    </td>
                                    <td class="text-end fw-semibold">
                                        <?= !empty($u['giatri_hd']) ? number_format($u['giatri_hd'], 0, ',', '.') . ' đ' : '-' ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($u['chuho_list'])): ?>
                                            <div class="chuho-names">
                                                <?php foreach ($u['chuho_list'] as $name): ?>
                                                    <div class="mb-1"><i class="fa fa-user text-muted me-1 small"></i><strong><?= Html::encode($name) ?></strong></div>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php elseif (!empty($u['chuho'])): ?>
                                            <div><i class="fa fa-user text-muted me-1 small"></i><strong><?= Html::encode($u['chuho']) ?></strong></div>
                                        <?php else: ?>
                                            <span class="text-muted fst-italic">Chưa có thông tin</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center td-dacbiet">
                                        <?php if ($isDacBiet): ?>
                                            <span class="badge bg-warning text-dark"><i class="fa fa-star me-1"></i>Có</span>
                                        <?php else: ?>
                                            <span class="badge bg-light text-muted border">Không</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <button type="button"
                                                    class="btn btn-sm <?= $isBocTham ? 'btn-success' : 'btn-outline-secondary' ?> btn-boctham"
                                                    data-id="<?= $u['id'] ?>"
                                                    data-type="<?= $u['type'] ?>"
                                                    data-code="<?= Html::encode($u['code']) ?>"
                                                    data-status="<?= $isBocTham ? '1' : '0' ?>"
                                                    title="<?= $isBocTham ? 'Bấm để đổi sang Chưa bốc thăm' : 'Bấm để đổi sang Đã bốc thăm' ?>">
                                                <i class="fa <?= $isBocTham ? 'fa-check-circle' : 'fa-clock' ?> me-1"></i>
                                                <span class="boctham-label"><?= $isBocTham ? 'Đã bốc thăm' : 'Chưa bốc thăm' ?></span>
                                            </button>
                                            <button type="button"
                                                    class="btn btn-sm btn-warning btn-open-update"
                                                    data-id="<?= $u['id'] ?>"
                                                    data-type="<?= $u['type'] ?>"
                                                    data-code="<?= Html::encode($u['code']) ?>"
                                                    title="Cập nhật thông tin">
                                                <i class="fa fa-pen"></i>
                                            </button>
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-danger btn-delete-unit"
                                                    data-id="<?= $u['id'] ?>"
                                                    data-type="<?= $u['type'] ?>"
                                                    data-code="<?= Html::encode($u['code']) ?>"
                                                    title="Xóa khỏi đợt">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="block-content block-content-full bg-body-light d-flex justify-content-between align-items-center">
            <a href="<?= Url::to(['select-ccktdc', 'id' => $model->id]) ?>" class="btn btn-secondary">
                <i class="fa fa-arrow-left me-1"></i> Quay lại Bước 2
            </a>
            <a href="<?= Url::to(['view', 'id' => $model->id]) ?>" class="btn btn-success px-4">
                <i class="fa fa-check me-1"></i> Hoàn tất đợt đăng ký
            </a>
        </div>
    </div>
</div>

<!-- Modal Bốc Thăm / Cập Nhật -->
<div class="modal fade" id="modal-boctham" tabindex="-1" aria-labelledby="modalBocthamLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white py-3">
                <h5 class="modal-title mb-0" id="modalBocthamLabel">
                    <i class="fa fa-pen me-2"></i>Cập nhật thông tin căn hộ / nền đất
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
$updateCanhoUrl = Url::to(['update-canho']);
$toggleBocthamUrl = Url::to(['toggle-boctham']);
$dotId = (int)$model->id;

$this->registerCss(<<<CSS
.stat-card {
    border-radius: .65rem;
    transition: transform .15s ease-in-out, box-shadow .15s ease-in-out;
}
.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 .5rem 1rem rgba(0,0,0,.08) !important;
}
.stat-icon {
    width: 56px;
    height: 56px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
.unit-row:hover {
    background-color: #f8faff !important;
}
#modal-boctham .modal-dialog {
    max-width: 95vw !important;
    width: 95vw !important;
}
@media (min-width: 1400px) {
    #modal-boctham .modal-dialog {
        max-width: 1450px !important;
        width: 95% !important;
    }
}
#modal-boctham .modal-header {
    border-top-left-radius: .5rem;
    border-top-right-radius: .5rem;
}
CSS);

$js = <<<JS
(function($) {
    var dotId = {$dotId};
    var deleteUrl = '{$deleteUrl}';
    var updateCanhoUrl = '{$updateCanhoUrl}';
    var toggleBocthamUrl = '{$toggleBocthamUrl}';
    var bocthamModalEl = document.getElementById('modal-boctham');
    var bocthamModal = new bootstrap.Modal(bocthamModalEl);

    // ============================================
    // 1. Lọc và tìm kiếm bảng
    // ============================================
    function filterTable() {
        var query = $('#unit-search-input').val().toLowerCase().trim();
        var typeFilter = $('#filter-type').val();
        var statusFilter = $('#filter-status').val();
        var visibleCount = 0;

        $('.unit-row').each(function() {
            var \$row = $(this);
            var searchTxt = \$row.data('search') || '';
            var type = \$row.data('type') || '';
            var status = \$row.data('status') || '';

            var matchSearch = (query === '' || searchTxt.indexOf(query) !== -1);
            var matchType = (typeFilter === 'all' || type === typeFilter);
            var matchStatus = (statusFilter === 'all' || status === statusFilter);

            if (matchSearch && matchType && matchStatus) {
                \$row.show();
                visibleCount++;
            } else {
                \$row.hide();
            }
        });

        $('#visible-row-count').text(visibleCount);
    }

    $('#unit-search-input').on('keyup input', filterTable);
    $('#filter-type, #filter-status').on('change', filterTable);

    // ============================================
    // 2. Cập nhật thống kê nhanh khi toggle
    // ============================================
    function updateStats() {
        var totalUnits = $('.unit-row').length;
        var totalDaBoctham = $('.unit-row[data-status="da_boctham"]').length;
        var percent = totalUnits > 0 ? Math.round((totalDaBoctham / totalUnits) * 100) : 0;

        $('#stat-boctham').text(totalDaBoctham.toLocaleString('vi-VN'));
        $('#stat-percent').text(percent + '%');
        $('#stat-progress-bar').css('width', percent + '%');
    }

    // ============================================
    // 3. Thay đổi trạng thái bốc thăm (Ajax)
    // ============================================
    $(document).on('click', '.btn-boctham', function(e) {
        e.preventDefault();
        var \$btn = $(this);
        var unitId = \$btn.data('id');
        var unitType = \$btn.data('type');
        var unitCode = \$btn.data('code') || ('#' + unitId);
        var originalHtml = \$btn.html();

        \$btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i>');

        $.ajax({
            url: toggleBocthamUrl,
            type: 'POST',
            dataType: 'json',
            data: {
                dot_id: dotId,
                type: unitType,
                unit_id: unitId,
                _csrf: yii.getCsrfToken()
            },
            success: function(res) {
                \$btn.prop('disabled', false);
                if (res && res.success) {
                    var isBocTham = !!res.is_boctham;
                    \$btn.attr('data-status', isBocTham ? '1' : '0');
                    if (isBocTham) {
                        \$btn.removeClass('btn-outline-secondary').addClass('btn-success');
                        \$btn.html('<i class="fa fa-check-circle me-1"></i><span class="boctham-label">Đã bốc thăm</span>');
                        \$btn.attr('title', 'Bấm để đổi sang Chưa bốc thăm');
                        \$btn.closest('tr').attr('data-status', 'da_boctham').data('status', 'da_boctham');
                    } else {
                        \$btn.removeClass('btn-success').addClass('btn-outline-secondary');
                        \$btn.html('<i class="fa fa-clock me-1"></i><span class="boctham-label">Chưa bốc thăm</span>');
                        \$btn.attr('title', 'Bấm để đổi sang Đã bốc thăm');
                        \$btn.closest('tr').attr('data-status', 'chua_boctham').data('status', 'chua_boctham');
                    }
                    updateStats();
                    filterTable();
                } else {
                    \$btn.html(originalHtml);
                    alert(res && res.message ? res.message : 'Không thể cập nhật trạng thái.');
                }
            },
            error: function(xhr) {
                \$btn.prop('disabled', false).html(originalHtml);
                alert('Lỗi kết nối: ' + (xhr.responseText || xhr.statusText));
            }
        });
    });

    // ============================================
    // 4. Mở Modal Cập nhật thông tin (update_canho)
    // ============================================
    $(document).on('click', '.btn-open-update', function(e) {
        e.preventDefault();
        var unitId = $(this).data('id');
        var unitType = $(this).data('type');
        var unitCode = $(this).data('code') || ('#' + unitId);

        $('#modalBocthamLabel').html('<i class="fa fa-pen me-2"></i>Cập nhật thông tin: <strong>' + unitCode + '</strong>');
        $('#modal-boctham-content').html(
            '<div class="text-center py-5">' +
            '  <div class="spinner-border text-primary" role="status"></div>' +
            '  <div class="mt-2 text-muted fw-semibold">Đang tải thông tin...</div>' +
            '</div>'
        );

        bocthamModal.show();

        var loadUrl = updateCanhoUrl + '?id=' + unitId + '&dot_id=' + dotId + '&type=' + unitType + '&_t=' + new Date().getTime();

        // Dùng jQuery .load() để nạp nội dung Ajax và thực thi scripts Kartik widget tự động
        $('#modal-boctham-content').load(loadUrl, function(response, status, xhr) {
            if (status === 'error') {
                $('#modal-boctham-content').html(
                    '<div class="alert alert-danger mb-0"><i class="fa fa-exclamation-triangle me-1"></i> Không thể tải form: ' + xhr.statusText + '</div>'
                );
            }
        });
    });

    // ============================================
    // 5. Xử lý Submit Form Cập nhật (Ajax)
    // ============================================
    $(document).on('submit', '#form-boctham-modal', function(e) {
        e.preventDefault();
        var form = this;
        var \$form = $(form);
        var \$btn = \$form.find('#btn-save-canho, #btn-confirm-boctham');
        var originalBtnHtml = \$btn.html();

        \$btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Đang lưu...');

        var formData = new FormData(form);

        $.ajax({
            url: \$form.attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(res) {
                if (res && res.success) {
                    bocthamModal.hide();
                    alert(res.message || 'Lưu thông tin thành công!');
                    location.reload();
                } else {
                    var errorMsg = (res && res.message) ? res.message : 'Có lỗi xảy ra khi lưu.';
                    alert(errorMsg);
                    \$btn.prop('disabled', false).html(originalBtnHtml);
                }
            },
            error: function(xhr) {
                alert('Lỗi hệ thống khi gửi dữ liệu: ' + (xhr.responseText || xhr.statusText));
                \$btn.prop('disabled', false).html(originalBtnHtml);
            }
        });
    });

    // ============================================
    // 6. Xóa căn hộ / nền đất khỏi đợt
    // ============================================
    $(document).on('click', '.btn-delete-unit', function(e) {
        e.preventDefault();
        var unitId = $(this).data('id');
        var unitType = $(this).data('type');
        var unitCode = $(this).data('code') || ('#' + unitId);
        var typeLabel = unitType === 'canho' ? 'Căn hộ' : 'Nền đất';

        if (!confirm('Bạn có chắc chắn muốn xóa ' + typeLabel + ' ' + unitCode + ' khỏi đợt đăng ký này?')) {
            return;
        }

        var csrfToken = yii.getCsrfToken();

        $.ajax({
            url: deleteUrl,
            type: 'POST',
            dataType: 'json',
            data: {
                dot_id: dotId,
                type: unitType,
                unit_id: unitId,
                _csrf: csrfToken
            },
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
