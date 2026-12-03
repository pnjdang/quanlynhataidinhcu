<?php

use app\services\UtilityService;
use yii\helpers\Html;
use yii\helpers\Url;
use app\modules\services\AuthService;

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\DotDangky */
/* @var $units array */

$backUrl = method_exists($this->context, 'getBackListUrl') ? $this->context->getBackListUrl() : ['index'];
$backLabel = method_exists($this->context, 'getBackListLabel') ? $this->context->getBackListLabel() : 'Danh sách đợt đăng ký';
$ctxParams = method_exists($this->context, 'withContextParams') ? $this->context->withContextParams(['id' => $model->id]) : ['id' => $model->id];

$this->title = 'Chi tiết đợt đăng ký - ' . $model->ten;
$this->params['breadcrumbs'][] = ['label' => $backLabel, 'url' => $backUrl];
$this->params['breadcrumbs'][] = $this->title;

// Thống kê nhanh từ danh sách căn hộ / nền đất đã chọn
if (!isset($units)) {
    $units = [];
    $canHos = \app\modules\quanly\models\CanHo::find()
        ->alias('ch')->innerJoin('dot_canho dc', 'dc.canho_id = ch.id')
        ->with(['chungcu'])->where(['dc.dot_id' => $model->id])
        ->orderBy(['ch.chungcu_id' => SORT_ASC, 'ch.khoi' => SORT_ASC, 'ch.tang' => SORT_ASC, 'ch.sohieu_can' => SORT_ASC])
        ->all();
    $nenDats = \app\modules\quanly\models\NenDat::find()
        ->alias('nd')->innerJoin('dot_nendat dn', 'dn.nendat_id = nd.id')
        ->with(['khuTdc'])->where(['dn.dot_id' => $model->id])
        ->orderBy(['nd.khu_tdc_id' => SORT_ASC, 'nd.sohieu_can' => SORT_ASC])
        ->all();
    foreach ($canHos as $ch) {
        $units[] = [
            'type' => 'canho',
            'id' => $ch->id,
            'code' => $ch->sohieu_can ?: ('Căn #' . $ch->id),
            'building' => $ch->chungcu ? $ch->chungcu->ten_chungcu : '-',
            'sub_info' => 'Khối ' . ($ch->khoi ?: '-') . ' / Tầng ' . ($ch->tang ?: '-'),
            'dientich' => $ch->dientich,
            'giatri_hd' => $ch->giatri_hd,
            'chuho' => $ch->chuho_1,
            'is_boctham' => in_array($ch->trangthai_boctham, [true, 1, '1', 't', 'true'], true),
            'view_url' => Url::to(['/quanly/can-ho/view', 'id' => $ch->id]),
        ];
    }
    foreach ($nenDats as $nd) {
        $subInfo = [];
        if (!empty($nd->khoi)) $subInfo[] = 'Khối ' . $nd->khoi;
        if (!empty($nd->soto_bando) || !empty($nd->sothua)) {
            $subInfo[] = 'Thửa ' . ($nd->sothua ?: '-') . '/Tờ ' . ($nd->soto_bando ?: '-');
        }
        $units[] = [
            'type' => 'nendat',
            'id' => $nd->id,
            'code' => $nd->sohieu_can ?: ('Nền #' . $nd->id),
            'building' => $nd->khuTdc ? $nd->khuTdc->ten_khu : '-',
            'sub_info' => !empty($subInfo) ? implode(' - ', $subInfo) : '-',
            'dientich' => $nd->dientich,
            'giatri_hd' => $nd->giatri_hd,
            'chuho' => $nd->chuho_1,
            'is_boctham' => in_array($nd->trangthai_boctham, [true, 1, '1', 't', 'true'], true),
            'view_url' => Url::to(['/quanly/nen-dat/view', 'id' => $nd->id]),
        ];
    }
}

$totalUnits = count($units);
$totalCanho = 0;
$totalNendat = 0;
$canhoDaBoctham = 0;
$nendatDaBoctham = 0;
$totalDaBoctham = 0;

foreach ($units as $u) {
    if ($u['type'] === 'canho') {
        $totalCanho++;
        if (!empty($u['is_boctham'])) {
            $canhoDaBoctham++;
        }
    } else {
        $totalNendat++;
        if (!empty($u['is_boctham'])) {
            $nendatDaBoctham++;
        }
    }
    if (!empty($u['is_boctham'])) {
        $totalDaBoctham++;
    }
}

$nhucauCanho = (float)($model->nhucau_canho ?: ($model->duanDtc->nhucau_canho ?? 0));
$nhucauNendat = (float)($model->nhucau_nendat ?: ($model->duanDtc->nhucau_nendat ?? 0));
?>

<div class="dot-dangky-view">
    <!-- Thông tin chung & Dự án -->
    <div class="row mb-4">
        <!-- Thông tin chung -->
        <div class="col-md-6 mb-3 mb-md-0">
            <div class="block block-themed h-100 mb-0 shadow-sm">
                <div class="block-header bg-primary">
                    <h3 class="block-title"><i class="fa fa-info-circle me-1"></i> Thông tin chung đợt đăng ký</h3>
                    <div class="block-options">
                        <?= Html::a('<i class="fa fa-history me-1"></i> Lịch sử thay đổi', ['/version/index', 'table' => $model::tableName(), 'id' => $model->id], ['class' => 'btn btn-sm btn-alt-info text-white me-1']) ?>
                        <?php if (AuthService::canRoute('update')): ?>
                        <a href="<?= Url::to(array_merge(['update'], $ctxParams)) ?>" class="btn btn-sm btn-light">
                            <i class="fa fa-edit me-1"></i> Chỉnh sửa đợt
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="block-content">
                    <table class="table table-borderless table-striped table-vcenter">
                        <tbody>
                            <tr>
                                <th style="width: 35%;">Tên đợt</th>
                                <td class="fw-semibold text-primary"><?= Html::encode($model->ten) ?></td>
                            </tr>
                            <tr>
                                <th>Thời hạn</th>
                                <td><?= Yii::$app->formatter->asDate($model->thoihan, 'php:d/m/Y') ?></td>
                            </tr>
                            <tr>
                                <th>File đính kèm</th>
                                <td>
                                    <?php
                                    $files = (new \yii\db\Query())->select(['id', 'file_name', 'file_path'])->from('sys_files')->where(['object_id' => $model->id])->all();
                                    if (!empty($files)) {
                                        echo '<ul class="list-group list-group-flush mb-0">';
                                        foreach ($files as $file) {
                                            ?>
                                            <li class="list-group-item px-0 py-1" id="file-item-<?= $file['id'] ?>">
                                                <a href="<?= Url::to(['download-file', 'id' => $file['id']]) ?>" target="_blank" class="text-decoration-none">
                                                    <i class="fa fa-paperclip me-1"></i> <?= Html::encode($file['file_name']) ?>
                                                </a>
                                            </li>
                                            <?php
                                        }
                                        echo '</ul>';
                                    } else {
                                        echo '<span class="text-muted">Không có file đính kèm</span>';
                                    }
                                    ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Thông tin dự án -->
        <div class="col-md-6">
            <div class="block block-themed h-100 mb-0 shadow-sm">
                <div class="block-header bg-info">
                    <h3 class="block-title"><i class="fa fa-building me-1"></i> Thông tin dự án bồi thường</h3>
                </div>
                <div class="block-content">
                    <table class="table table-borderless table-striped table-vcenter">
                        <tbody>
                            <tr>
                                <th style="width: 35%;">Tên dự án</th>
                                <td class="fw-semibold"><?= $model->duanDtc ? Html::encode($model->duanDtc->ten) : '-' ?></td>
                            </tr>
                            <tr>
                                <th>Mã dự án</th>
                                <td><?= $model->duanDtc ? Html::encode($model->duanDtc->ma) : '-' ?></td>
                            </tr>
                            <tr>
                                <th>Chủ đầu tư</th>
                                <td><?= $model->duanDtc ? Html::encode($model->duanDtc->chudautu) : '-' ?></td>
                            </tr>
                            <tr>
                                <th>Quyết định pháp lý</th>
                                <td><?= $model->duanDtc ? Html::encode($model->duanDtc->so_qd_phaply) : '-' ?></td>
                            </tr>
                            <tr>
                                <th>Số hộ ảnh hưởng</th>
                                <td><?= $model->duanDtc ? Html::encode($model->duanDtc->soho_anhhuong) : '0' ?> hộ</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Thống kê Tái định cư -->
    <div class="block block-themed mb-4 shadow-sm">
        <div class="block-header bg-success">
            <h3 class="block-title"><i class="fa fa-chart-pie me-1"></i> Thống kê số liệu phân bổ &amp; tiến độ bốc thăm</h3>
        </div>
        <div class="block-content block-content-full">
            <div class="row text-center">
                <div class="col-md-6 border-end">
                    <h5 class="mb-3 text-primary"><i class="fa fa-building me-1"></i> CĂN HỘ CHUNG CƯ</h5>
                    <div class="row">
                        <div class="col-6 col-sm-3 mb-3">
                            <div class="fs-sm fw-bold text-muted text-uppercase mb-1">Nhu cầu dự kiến</div>
                            <div class="fs-4 text-dark"><?= Yii::$app->formatter->asDecimal($nhucauCanho, 0) ?></div>
                        </div>
                        <div class="col-6 col-sm-3 mb-3">
                            <div class="fs-sm fw-bold text-muted text-uppercase mb-1">Đã chọn vào đợt</div>
                            <div class="fs-4 text-info"><?= Yii::$app->formatter->asDecimal($totalCanho, 0) ?></div>
                        </div>
                        <div class="col-6 col-sm-3 mb-3">
                            <div class="fs-sm fw-bold text-muted text-uppercase mb-1">Đã bốc thăm</div>
                            <div class="fs-4 text-success"><?= Yii::$app->formatter->asDecimal($canhoDaBoctham, 0) ?></div>
                        </div>
                        <div class="col-6 col-sm-3 mb-3">
                            <div class="fs-sm fw-bold text-muted text-uppercase mb-1">Chưa bốc thăm</div>
                            <div class="fs-4 text-danger"><?= Yii::$app->formatter->asDecimal(max(0, $totalCanho - $canhoDaBoctham), 0) ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <h5 class="mb-3 text-success"><i class="fa fa-map me-1"></i> NỀN ĐẤT TÁI ĐỊNH CƯ</h5>
                    <div class="row">
                        <div class="col-6 col-sm-3 mb-3">
                            <div class="fs-sm fw-bold text-muted text-uppercase mb-1">Nhu cầu dự kiến</div>
                            <div class="fs-4 text-dark"><?= Yii::$app->formatter->asDecimal($nhucauNendat, 0) ?></div>
                        </div>
                        <div class="col-6 col-sm-3 mb-3">
                            <div class="fs-sm fw-bold text-muted text-uppercase mb-1">Đã chọn vào đợt</div>
                            <div class="fs-4 text-info"><?= Yii::$app->formatter->asDecimal($totalNendat, 0) ?></div>
                        </div>
                        <div class="col-6 col-sm-3 mb-3">
                            <div class="fs-sm fw-bold text-muted text-uppercase mb-1">Đã bốc thăm</div>
                            <div class="fs-4 text-success"><?= Yii::$app->formatter->asDecimal($nendatDaBoctham, 0) ?></div>
                        </div>
                        <div class="col-6 col-sm-3 mb-3">
                            <div class="fs-sm fw-bold text-muted text-uppercase mb-1">Chưa bốc thăm</div>
                            <div class="fs-4 text-danger"><?= Yii::$app->formatter->asDecimal(max(0, $totalNendat - $nendatDaBoctham), 0) ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Danh sách căn hộ / nền đất bốc thăm -->
    <div class="block block-themed shadow-sm mb-4">
        <div class="block-header bg-primary">
            <h3 class="block-title">
                <i class="fa fa-list-check me-2"></i>Danh sách căn hộ / nền đất đã chọn bốc thăm
            </h3>
            <div class="block-options">
                <a href="<?= Url::to(array_merge(['select-boctham'], $ctxParams)) ?>" class="btn btn-sm btn-light me-2">
                    <i class="fa fa-dice me-1"></i> Đến trang bốc thăm &amp; Ban hành QĐ
                </a>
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
                <label class="small text-muted mb-0 fw-semibold">Trạng thái bốc thăm:</label>
                <select id="filter-status" class="form-select form-select-sm" style="width: 170px;">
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
                            <th class="text-center" style="width: 160px;">Tình trạng bốc thăm</th>
                            <th class="text-center" style="width: 80px;">Xem</th>
                        </tr>
                    </thead>
                    <tbody id="tbody-units">
                        <?php if (empty($units)): ?>
                            <tr id="tr-no-data">
                                <td colspan="10" class="text-center py-4 text-muted">
                                    <i class="fa fa-info-circle me-1"></i> Chưa có căn hộ hoặc nền đất nào được chọn trong đợt này.
                                    <a href="<?= Url::to(['select-ccktdc', 'id' => $model->id]) ?>" class="ms-1 fw-bold">Chọn ở Bước 2</a>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($units as $idx => $u): ?>
                                <?php
                                $typeLabel = $u['type'] === 'canho' ? 'Căn hộ' : 'Nền đất';
                                $typeBadgeClass = $u['type'] === 'canho' ? 'bg-info text-dark' : 'bg-warning text-dark';
                                $isBocTham = !empty($u['is_boctham']);
                                ?>
                                <tr class="unit-row"
                                    data-id="<?= $u['id'] ?>"
                                    data-type="<?= $u['type'] ?>"
                                    data-status="<?= $isBocTham ? 'da_boctham' : 'chua_boctham' ?>"
                                    data-code="<?= Html::encode($u['code']) ?>"
                                    data-search="<?= Html::encode(mb_strtolower($u['code'] . ' ' . $u['building'] . ' ' . $u['sub_info'] . ' ' . ($u['chuho'] ?? ''), 'UTF-8')) ?>">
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
                                        <?php if (!empty($u['chuho'])): ?>
                                            <i class="fa fa-user text-muted me-1"></i><strong><?= Html::encode($u['chuho']) ?></strong>
                                        <?php else: ?>
                                            <span class="text-muted fst-italic">Chưa có thông tin</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center td-status">
                                        <?php if ($isBocTham): ?>
                                            <span class="badge bg-success py-2 px-2"><i class="fa fa-check-circle me-1"></i>Đã bốc thăm</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary py-2 px-2"><i class="fa fa-clock me-1"></i>Chưa bốc thăm</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="<?= $u['view_url'] ?>"
                                           target="_blank"
                                           class="btn btn-sm btn-info text-white"
                                           title="Xem chi tiết (mở tab mới)"
                                           data-pjax="0">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Back Button -->
    <div class="row pb-4">
        <div class="col-lg-12">
            <?= Html::a("<i class='fa fa-angle-left me-1'></i> Quay lại danh sách", $backUrl, [
                'class' => 'btn btn-secondary'
            ]) ?>
        </div>
    </div>
</div>

<?php
$this->registerCss(<<<CSS
.unit-row:hover {
    background-color: #f8faff !important;
}
CSS);

$js = <<<JS
(function($) {
    // ============================================
    // Lọc và tìm kiếm bảng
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
                \$row.find('.row-stt').text(visibleCount);
            } else {
                \$row.hide();
            }
        });

        $('#visible-row-count').text(visibleCount);
    }

    $('#unit-search-input').on('keyup input', filterTable);
    $('#filter-type, #filter-status').on('change', filterTable);
})(jQuery);
JS;

$this->registerJs($js);
?>