<?php

use app\modules\services\AuthService;
use app\widgets\echarts\EChartAsset;
use app\modules\quanly\models\ChungCu;
use app\modules\quanly\models\CanHo;
use app\modules\quanly\models\KhuTdc;
use app\modules\quanly\models\NenDat;
use app\modules\quanly\models\DuanDtc;
use app\modules\quanly\models\DuAn;
use app\modules\services\DanhmucServices;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use yii\helpers\Html;

EChartAsset::register($this);

$this->registerCss("
    #dashboard-index-container {
        font-size: 1.1rem;
    }
    #dashboard-index-container .section-title-modern {
        font-size: 1.4rem;
    }
    #dashboard-index-container .stat-card-modern .stat-label {
        font-size: 1.1rem !important;
    }
    #dashboard-index-container .stat-card-modern .stat-value {
        font-size: 2.2rem !important;
    }
    #dashboard-index-container .stat-card-modern .stat-icon,
    #dashboard-index-container .stat-card-modern .stat-icon i {
        font-size: 2rem !important;
    }
    #dashboard-index-container .block-header h3 {
        font-size: 1.5rem !important;
    }
    /* Muc 2: Bo cuc 2x4 hang Vang (Tong the) va hang Xanh duong (Quy trong) */
    .kpi-card-amber {
        background: linear-gradient(135deg, #fffbeb 0%, #ffffff 100%);
        border: 1px solid #fde68a;
        border-left: 5px solid #f59e0b;
        border-radius: 14px;
        padding: 16px 18px;
        height: 100%;
        box-shadow: 0 3px 12px rgba(245, 158, 11, 0.08);
        transition: transform .2s ease, box-shadow .2s ease;
    }
    .kpi-card-amber:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(245, 158, 11, 0.16);
    }
    .kpi-card-blue {
        background: linear-gradient(135deg, #eff6ff 0%, #ffffff 100%);
        border: 1px solid #bfdbfe;
        border-left: 5px solid #2563eb;
        border-radius: 14px;
        padding: 16px 18px;
        height: 100%;
        box-shadow: 0 3px 12px rgba(37, 99, 235, 0.08);
        transition: transform .2s ease, box-shadow .2s ease;
    }
    .kpi-card-blue:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.16);
    }
    .kpi-title {
        font-size: 1.1rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.2px;
        color: #334155;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
        line-height: 1.3;
    }
    .kpi-title i {
        font-size: 1.2rem;
    }
    .kpi-single-val {
        font-size: 2.25rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.15;
    }
    .kpi-card-amber .small,
    .kpi-card-blue .small {
        font-size: 0.98rem !important;
        line-height: 1.35;
    }
    .kpi-split-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }
    .kpi-split-item {
        display: block;
        text-decoration: none;
        background: rgba(255, 255, 255, 0.85);
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 12px;
        transition: all .15s ease;
    }
    .kpi-split-item:hover {
        background: #ffffff;
        border-color: #94a3b8;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
    }
    .kpi-split-label {
        font-size: 1rem;
        font-weight: 600;
        color: #475569;
        display: block;
        line-height: 1.3;
    }
    .kpi-split-val {
        font-size: 1.85rem;
        font-weight: 800;
        line-height: 1.2;
        margin-top: 4px;
        display: block;
    }
    @media (max-width: 767.98px) {
        .kpi-title {
            font-size: 1.15rem;
        }
        .kpi-single-val {
            font-size: 2.35rem;
        }
        .kpi-split-label {
            font-size: 1.05rem;
        }
        .kpi-split-val {
            font-size: 1.95rem;
        }
        .kpi-card-amber .small,
        .kpi-card-blue .small {
            font-size: 1.02rem !important;
        }
    }
    .hm-rank-row {
        cursor: pointer;
        transition: background-color .15s ease;
    }
    .hm-rank-row:hover {
        background-color: #fef3c7 !important;
    }
");

$danhmuc = DanhmucServices::getDanhmuc();
$phuongXaList = ArrayHelper::map($danhmuc['phuongxa'], 'id', 'ten');

// Variables are passed from SiteController

$chartData = \yii\helpers\Json::encode([
    'canHoData' => [
        'daBanGiao' => $countCanHoDaBanGiao ?? 0,
        'daBoTri' => $countCanHoDaBoTri ?? 0,
        'chuaBoTri' => $countCanHoChuaBoTri ?? 0,
    ],
    'nenDatData' => [
        'daBanGiao' => $countNenDatDaBanGiao ?? 0,
        'daBoTri' => $countNenDatDaBoTri ?? 0,
        'chuaBoTri' => $countNenDatChuaBoTri ?? 0,
    ],
    'hoSoData' => [
        'choDuyet' => $countHoSoDangKy ?? 0,
        'daDuyet' => $countHoSoDaPheDuyet ?? 0,
        'dangXuLy' => $countHoSoDangXuLy ?? 0,
        'tuChoi' => $countHoSoTuChoi ?? 0,
    ],
    'nhuCauData' => [
        'nhuCauCanHo' => $sumNhuCauCanHo ?? 0,
        'nhuCauNenDat' => $sumNhuCauNenDat ?? 0,
        'tongCanHo' => $countCanHo ?? 0,
        'tongNenDat' => $countNenDat ?? 0,
    ]
]);

$this->registerJs(<<<JS
$(document).ready(function () {
    // Tab functionality for Dashboard/Statistics
    $('.tab-toggle').on('click', function() {
        const targetId = $(this).data('target');

        // Don't do anything if the tab is already active
        if ($(this).hasClass('btn-primary')) {
            return;
        }

        // Toggle button styles
        $('.tab-toggle').removeClass('btn-primary').addClass('btn-alt-secondary');
        $(this).removeClass('btn-alt-secondary').addClass('btn-primary');

        // Toggle content visibility
        $('.sub-tab-content').removeClass('active-tab');
        $('#' + targetId).addClass('active-tab');

        // Special case for statistics tab to initialize/resize charts
        if (targetId === 'thongke-data') {
            setTimeout(function() {
                if (typeof initDashboardCharts === 'function') {
                    initDashboardCharts();
                }
            }, 10);
        }

        // Resize map when map tab is active
        if (targetId === 'bando-data') {
            setTimeout(function() {
                if (window.dashboardMapInstance) {
                    window.dashboardMapInstance.invalidateSize();
                }
            }, 200);
        }
    });

    // Load charts on document ready
    setTimeout(function() {
        initDashboardCharts();
    }, 200);

    // Resize map when fullscreen is toggled
    $(document).on('click', '[data-action="fullscreen_toggle"]', function() {
        var block = $(this).closest('.block');
        block.toggleClass('block-mode-fullscreen');

        // Toggle icon
        var icon = $(this).find('i');
        if (block.hasClass('block-mode-fullscreen')) {
            icon.removeClass('fa-expand').addClass('fa-compress');
        } else {
            icon.removeClass('fa-compress').addClass('fa-expand');
        }

        setTimeout(function() {
            if (window.dashboardMapInstance) {
                window.dashboardMapInstance.invalidateSize();
            }
        }, 300);
    });
});

function initOrResizeChart(elementId, options) {
    const chartDom = document.getElementById(elementId);
    if (chartDom) {
        let myChart = echarts.getInstanceByDom(chartDom);
        if (!myChart) {
            myChart = echarts.init(chartDom);
        }
        myChart.setOption(options);
        myChart.resize();
    }
}

function initDashboardCharts() {
    // Lấy dữ liệu từ PHP variables
    const chartData = {$chartData};
    const canHoData = chartData.canHoData;
    const nenDatData = chartData.nenDatData;
    const hoSoData = chartData.hoSoData;
    const nhuCauData = chartData.nhuCauData;

    // 1. Biểu đồ Tình trạng phân bổ Quỹ (Stacked Bar)
    const optionPhanBo = {
        title: { text: 'Tình trạng Quỹ nhà/đất', left: 'center', textStyle: { fontSize: 25, fontWeight: 'bold', color: '#1e293b' } },
        tooltip: { trigger: 'axis', axisPointer: { type: 'shadow' } },
        legend: { bottom: 0, textStyle: { fontSize: 16 } },
        grid: { left: '3%', right: '4%', bottom: '15%', containLabel: true },
        xAxis: { type: 'category', data: ['Căn hộ', 'Nền đất'], axisLabel: { fontSize: 16 } },
        yAxis: { type: 'value', axisLabel: { fontSize: 16 } },
        series: [
            { name: 'Đã bàn giao', type: 'bar', stack: 'total', barWidth: '40%', itemStyle: { color: '#3b82f6' }, data: [canHoData.daBanGiao, nenDatData.daBanGiao] },
            { name: 'Đã có QĐ bố trí', type: 'bar', stack: 'total', barWidth: '40%', itemStyle: { color: '#10b981' }, data: [canHoData.daBoTri, nenDatData.daBoTri] },
            { name: 'Trống/Chưa bố trí', type: 'bar', stack: 'total', barWidth: '40%', itemStyle: { color: '#f59e0b' }, data: [canHoData.chuaBoTri, nenDatData.chuaBoTri] }
        ]
    };

    // 2. Biểu đồ Trạng thái Hồ sơ (Donut Pie)
    const optionHoSo = {
        title: { text: 'Tiến độ xử lý Hồ sơ TĐC', left: 'center', textStyle: { fontSize: 25, fontWeight: 'bold', color: '#1e293b' } },
        tooltip: { trigger: 'item', formatter: '{a} <br/>{b}: {c} ({d}%)' },
        legend: { bottom: 0, textStyle: { fontSize: 16 } },
        series: [{
            name: 'Hồ sơ',
            type: 'pie',
            radius: ['45%', '70%'],
            avoidLabelOverlap: false,
            itemStyle: { borderRadius: 10, borderColor: '#fff', borderWidth: 2 },
            label: { show: false, position: 'center' },
            emphasis: { 
                label: { show: true, fontSize: 16, fontWeight: 'bold' } 
            },
            labelLine: { show: false },
            data: [
                { value: hoSoData.daDuyet, name: 'Đã duyệt', itemStyle: { color: '#10b981' } },
                { value: hoSoData.dangXuLy, name: 'Đang xử lý', itemStyle: { color: '#f59e0b' } },
                { value: hoSoData.choDuyet, name: 'Chờ duyệt', itemStyle: { color: '#4f46e5' } },
                { value: hoSoData.tuChoi, name: 'Từ chối/Khác', itemStyle: { color: '#ef4444' } }
            ]
        }]
    };

    // 3. Biểu đồ Nhu cầu vs Khả năng đáp ứng (Grouped Bar)
    const optionNhuCau = {
        title: { text: 'Nhu cầu dự kiến vs Quỹ hiện có', left: 'center', textStyle: { fontSize: 25, fontWeight: 'bold', color: '#1e293b' } },
        tooltip: { trigger: 'axis', axisPointer: { type: 'shadow' } },
        legend: { bottom: 0, textStyle: { fontSize: 16 } },
        grid: { left: '3%', right: '4%', bottom: '15%', containLabel: true },
        xAxis: { type: 'category', data: ['Căn hộ', 'Nền đất'], axisLabel: { fontSize: 16 } },
        yAxis: { type: 'value', axisLabel: { fontSize: 16 } },
        series: [
            { 
                name: 'Nhu cầu dự kiến', 
                type: 'bar', 
                barGap: 0,
                itemStyle: { color: '#ef4444', borderRadius: [4, 4, 0, 0] }, 
                data: [nhuCauData.nhuCauCanHo, nhuCauData.nhuCauNenDat] 
            },
            { 
                name: 'Quỹ hiện có', 
                type: 'bar', 
                itemStyle: { color: '#8b5cf6', borderRadius: [4, 4, 0, 0] }, 
                data: [nhuCauData.tongCanHo, nhuCauData.tongNenDat] 
            }
        ]
    };

    // Render charts
    initOrResizeChart('chart-phanbo', optionPhanBo);
    initOrResizeChart('chart-hoso', optionHoSo);
    initOrResizeChart('chart-nhucau', optionNhuCau);
}

// Xử lý tìm kiếm bằng AJAX Modal Fullscreen
$('#global-search-form').on('submit', function(e) {
    e.preventDefault();
    var form = $(this);
    var url = form.attr('action');
    var data = form.serialize();
    
    var searchModal = new bootstrap.Modal(document.getElementById('globalSearchModal'));
    searchModal.show();
    
    $('#globalSearchModalBody').html('<div class="text-center mt-5"><div class="spinner-border text-primary" role="status"></div><div class="mt-2 text-muted">Đang tìm kiếm dữ liệu...</div></div>');
    
    $.get(url, data, function(response) {
        $('#globalSearchModalBody').html(response);
    });
});

// Xử lý form tìm kiếm lại hoặc click chuyển trang / sắp xếp bên trong Modal
$(document).on('submit', '#globalSearchModalBody form', function(e) {
    e.preventDefault();
    var form = $(this);
    var url = form.attr('action');
    var data = form.serialize();
    $('#globalSearchModalBody').html('<div class="text-center mt-5"><div class="spinner-border text-primary" role="status"></div><div class="mt-2 text-muted">Đang tìm kiếm dữ liệu...</div></div>');
    $.get(url, data, function(response) {
        $('#globalSearchModalBody').html(response);
    });
});
$(document).on('click', '#globalSearchModalBody .pagination a, #globalSearchModalBody th a', function(e) {
    e.preventDefault();
    var url = $(this).attr('href');
    if (url) {
        $('#globalSearchModalBody').html('<div class="text-center mt-5"><div class="spinner-border text-primary" role="status"></div><div class="mt-2 text-muted">Đang tải dữ liệu...</div></div>');
        $.get(url, function(response) {
            $('#globalSearchModalBody').html(response);
        });
    }
});
JS
);
?>

<div class="block block-themed mt-3">
    <div class="block-header bg-primary-dark">
        <h3 class="block-title">
            <i class="fa fa-search me-2"></i> Tra cứu thông tin toàn hệ thống
        </h3>
    </div>
    <div class="block-content">
        <?= Html::beginForm(['site/search'], 'get', ['id' => 'global-search-form', 'class' => 'mb-4']) ?>
        <div class="input-group input-group-lg">
            <?= Html::textInput('q', Yii::$app->request->get('q'), [
                'class' => 'form-control',
                'placeholder' => 'Nhập từ khóa để tìm kiếm (tên dự án, tên hộ dân, mã định danh, cccd, địa chỉ, mã căn, mã nền...)'
            ]) ?>
            <?= Html::submitButton('<i class="fa fa-search"></i> Tìm kiếm', ['class' => 'btn btn-primary px-4']) ?>
        </div>
        <?= Html::endForm() ?>
    </div>
</div>

<div id="dashboard-index-container" class="block block-themed mt-3">
   <div class="block-header d-block">
      <h3 class="text-white m-0">Dashboard - Tổng quan</h3>
    </div>

    <div class="block-content tab-content pb-3 bg-light">

        
        <div class="tab-pane fade show active" id="tab-apartments" role="tabpanel" aria-labelledby="tab-apartments-tab" tabindex="0">


            <!-- Biểu đồ thống kê trực quan -->
            <h4 class="section-title-modern">Phân tích Số liệu trực quan</h4>
            <div class="row g-4 mt-2">
                <div class="col-md-4">
                    <div class="card shadow-sm border-0 rounded-4 h-100">
                        <div class="card-body">
                            <div id="chart-phanbo" style="height: 350px;"></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm border-0 rounded-4 h-100">
                        <div class="card-body">
                            <div id="chart-hoso" style="height: 350px;"></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm border-0 rounded-4 h-100">
                        <div class="card-body">
                            <div id="chart-nhucau" style="height: 350px;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- MỤC 2: Quản lý Chung cư / Căn hộ (Bố cục 2 hàng x 4 ô) -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mt-2">
                <h4 class="section-title-modern m-0">Quản lý Chung cư / Căn hộ</h4>
                <?php if (!empty($countCanHoQdKhongSuDung)): ?>
                    <a href="<?= Url::to(['/quanly/can-ho/index', 'CanHoSearch[qd_khong_sudung]' => 1]) ?>" target="_blank" class="badge bg-danger text-white text-decoration-none px-3 py-2">
                        <i class="fa fa-ban me-1"></i> Có <?= number_format($countCanHoQdKhongSuDung) ?> căn QĐ không sử dụng nữa
                    </a>
                <?php endif; ?>
            </div>

            <!-- Hàng 1 (Vàng): Tổng quan quỹ căn hộ -->
            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-3 mt-2">
                <div class="col">
                    <a href="<?= Url::to(['/quanly/chung-cu/index']) ?>" target="_blank" class="text-decoration-none d-block h-100">
                        <div class="kpi-card-amber">
                            <div class="kpi-title"><i class="fa fa-city text-warning"></i> Tổng số chung cư</div>
                            <div class="kpi-single-val"><?= number_format($countChungCu) ?></div>
                        </div>
                    </a>
                </div>
                <div class="col">
                    <a href="<?= Url::to(['/quanly/can-ho/index']) ?>" target="_blank" class="text-decoration-none d-block h-100">
                        <div class="kpi-card-amber">
                            <div class="kpi-title"><i class="fa fa-home text-warning"></i> Tổng số căn hộ</div>
                            <div class="kpi-single-val"><?= number_format($countCanHo) ?></div>
                            <div class="small text-muted mt-2">
                                Đã đưa vào PA bồi thường: <span class="fw-bold text-dark"><?= number_format($countCanHoDaDuaVaoPaBt ?? 0) ?></span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col">
                    <div class="kpi-card-amber">
                        <div class="kpi-title"><i class="fa fa-inbox text-warning"></i> TT QLN&amp;GĐXD tiếp nhận</div>
                        <div class="kpi-split-grid">
                            <a href="<?= Url::to(['/quanly/can-ho/index', 'CanHoSearch[da_tiepnhan]' => 1]) ?>" target="_blank" class="kpi-split-item">
                                <span class="kpi-split-label">Đã nhận</span>
                                <span class="kpi-split-val text-success"><?= number_format($canHoDaNhan) ?></span>
                            </a>
                            <a href="<?= Url::to(['/quanly/can-ho/index', 'CanHoSearch[da_tiepnhan]' => 0]) ?>" target="_blank" class="kpi-split-item">
                                <span class="kpi-split-label">Chưa nhận</span>
                                <span class="kpi-split-val text-warning"><?= number_format($canHoChuaNhan) ?></span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <a href="<?= Url::to(['/quanly/can-ho/index', 'CanHoSearch[tiendo_id]' => 2]) ?>" target="_blank" class="text-decoration-none d-block h-100">
                        <div class="kpi-card-amber">
                            <div class="kpi-title"><i class="fa fa-handshake text-warning"></i> Đã bàn giao cho người dân</div>
                            <div class="kpi-single-val text-primary"><?= number_format($countCanHoDaBanGiao) ?></div>
                            <div class="small text-muted mt-2">
                                Tạm cư: <span class="fw-bold text-primary"><?= number_format($countCanHoTamCu ?? 0) ?></span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Hàng 2 (Xanh dương): Quỹ căn hộ trống (tính trên tập Tổng căn hộ trống) -->
            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-3 mt-1 mb-4">
                <div class="col">
                    <div class="kpi-card-blue">
                        <div class="kpi-title"><i class="fa fa-tasks text-primary"></i> Lựa chọn vào Đợt (trống)</div>
                        <div class="kpi-split-grid">
                            <a href="<?= Url::to(['/quanly/can-ho/index', 'CanHoSearch[trong_only]' => 1, 'CanHoSearch[da_chon]' => 1]) ?>" target="_blank" class="kpi-split-item">
                                <span class="kpi-split-label">UBND P-X đã chọn</span>
                                <span class="kpi-split-val text-primary"><?= number_format($canHoTrongDaChon) ?></span>
                            </a>
                            <a href="<?= Url::to(['/quanly/can-ho/index', 'CanHoSearch[trong_only]' => 1, 'CanHoSearch[da_chon]' => 0]) ?>" target="_blank" class="kpi-split-item">
                                <span class="kpi-split-label">Chưa chọn</span>
                                <span class="kpi-split-val text-secondary"><?= number_format($canHoTrongChuaChon) ?></span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="kpi-card-blue">
                        <div class="kpi-title"><i class="fa fa-ticket-alt text-primary"></i> Kết quả bốc thăm (trống)</div>
                        <div class="kpi-split-grid">
                            <a href="<?= Url::to(['/quanly/can-ho/index', 'CanHoSearch[trong_only]' => 1, 'CanHoSearch[trangthai_boctham]' => 1]) ?>" target="_blank" class="kpi-split-item">
                                <span class="kpi-split-label">Đã bốc thăm</span>
                                <span class="kpi-split-val text-success"><?= number_format($canHoTrongDaBocTham) ?></span>
                            </a>
                            <a href="<?= Url::to(['/quanly/can-ho/index', 'CanHoSearch[trong_only]' => 1, 'CanHoSearch[trangthai_boctham]' => 0]) ?>" target="_blank" class="kpi-split-item">
                                <span class="kpi-split-label">Chưa bốc thăm</span>
                                <span class="kpi-split-val text-danger"><?= number_format($canHoTrongChuaBocTham) ?></span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="kpi-card-blue">
                        <div class="kpi-title"><i class="fa fa-file-signature text-primary"></i> Quyết định bố trí (trống)</div>
                        <div class="kpi-split-grid">
                            <a href="<?= Url::to(['/quanly/can-ho/index', 'CanHoSearch[tiendo_id]' => 3]) ?>" target="_blank" class="kpi-split-item">
                                <span class="kpi-split-label">Đã ban hành QĐ</span>
                                <span class="kpi-split-val text-success"><?= number_format($canHoTrongDaCoQd) ?></span>
                            </a>
                            <a href="<?= Url::to(['/quanly/can-ho/index', 'CanHoSearch[tiendo_id]' => 1]) ?>" target="_blank" class="kpi-split-item">
                                <span class="kpi-split-label">Chưa ban hành QĐ</span>
                                <span class="kpi-split-val text-danger"><?= number_format($canHoTrongChuaCoQd) ?></span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <a href="<?= Url::to(['/quanly/can-ho/index', 'CanHoSearch[trong_only]' => 1]) ?>" target="_blank" class="text-decoration-none d-block h-100">
                        <div class="kpi-card-blue">
                            <div class="kpi-title"><i class="fa fa-door-open text-primary"></i> Tổng căn hộ trống</div>
                            <div class="kpi-single-val text-primary"><?= number_format($canHoTrong) ?></div>
                            <div class="small text-muted mt-2">Gồm Chưa bố trí &amp; Đã có QĐ bố trí</div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- MỤC 2: Quản lý Khu TĐC / Nền đất (Bố cục 2 hàng x 4 ô) -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mt-3">
                <h4 class="section-title-modern m-0">Quản lý Khu TĐC / Nền đất</h4>
                <div class="d-flex flex-wrap gap-2">
                    <?php if (!empty($countNenDatQdKhongSuDung)): ?>
                        <a href="<?= Url::to(['/quanly/nen-dat/index', 'NenDatSearch[qd_khong_sudung]' => 1]) ?>" target="_blank" class="badge bg-danger text-white text-decoration-none px-3 py-2">
                            <i class="fa fa-ban me-1"></i> Có <?= number_format($countNenDatQdKhongSuDung) ?> nền QĐ không sử dụng nữa
                        </a>
                    <?php endif; ?>
                    <?php if (!empty($countNenDatNullTiendo)): ?>
                        <a href="<?= Url::to(['/quanly/nen-dat/index', 'NenDatSearch[tiendo_id]' => '__NULL__']) ?>" target="_blank" class="badge bg-secondary text-white text-decoration-none px-3 py-2" title="Các nền đất này đang tạm loại trừ khỏi tổng vì chưa có tiến độ bố trí">
                            <i class="fa fa-exclamation-circle me-1"></i> <?= number_format($countNenDatNullTiendo) ?> nền chưa cập nhật tiến độ
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Hàng 1 (Vàng): Tổng quan quỹ nền đất -->
            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-3 mt-2">
                <div class="col">
                    <a href="<?= Url::to(['/quanly/khu-tdc/index']) ?>" target="_blank" class="text-decoration-none d-block h-100">
                        <div class="kpi-card-amber">
                            <div class="kpi-title"><i class="fa fa-map-marked-alt text-warning"></i> Tổng số Khu TĐC</div>
                            <div class="kpi-single-val"><?= number_format($countKhuTdc) ?></div>
                        </div>
                    </a>
                </div>
                <div class="col">
                    <a href="<?= Url::to(['/quanly/nen-dat/index']) ?>" target="_blank" class="text-decoration-none d-block h-100">
                        <div class="kpi-card-amber">
                            <div class="kpi-title"><i class="fa fa-vector-square text-warning"></i> Tổng số nền đất</div>
                            <div class="kpi-single-val"><?= number_format($countNenDat) ?></div>
                            <div class="small text-muted mt-2">
                                Đã đưa vào PA bồi thường: <span class="fw-bold text-dark"><?= number_format($countNenDatDaDuaVaoPaBt ?? 0) ?></span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col">
                    <div class="kpi-card-amber">
                        <div class="kpi-title"><i class="fa fa-inbox text-warning"></i> UBND P-X tiếp nhận</div>
                        <div class="kpi-split-grid">
                            <a href="<?= Url::to(['/quanly/nen-dat/index', 'NenDatSearch[da_tiepnhan]' => 1]) ?>" target="_blank" class="kpi-split-item">
                                <span class="kpi-split-label">Đã nhận</span>
                                <span class="kpi-split-val text-success"><?= number_format($nenDatDaNhan) ?></span>
                            </a>
                            <a href="<?= Url::to(['/quanly/nen-dat/index', 'NenDatSearch[da_tiepnhan]' => 0]) ?>" target="_blank" class="kpi-split-item">
                                <span class="kpi-split-label">Chưa nhận</span>
                                <span class="kpi-split-val text-warning"><?= number_format($nenDatChuaNhan) ?></span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <a href="<?= Url::to(['/quanly/nen-dat/index', 'NenDatSearch[tiendo_id]' => 2]) ?>" target="_blank" class="text-decoration-none d-block h-100">
                        <div class="kpi-card-amber">
                            <div class="kpi-title"><i class="fa fa-handshake text-warning"></i> Đã bàn giao cho người dân</div>
                            <div class="kpi-single-val text-primary"><?= number_format($countNenDatDaBanGiao) ?></div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Hàng 2 (Xanh dương): Quỹ nền đất trống (tính trên tập Tổng nền đất trống) -->
            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-3 mt-1 mb-4">
                <div class="col">
                    <div class="kpi-card-blue">
                        <div class="kpi-title"><i class="fa fa-tasks text-primary"></i> Lựa chọn vào Đợt (trống)</div>
                        <div class="kpi-split-grid">
                            <a href="<?= Url::to(['/quanly/nen-dat/index', 'NenDatSearch[trong_only]' => 1, 'NenDatSearch[da_chon]' => 1]) ?>" target="_blank" class="kpi-split-item">
                                <span class="kpi-split-label">UBND P-X đã chọn</span>
                                <span class="kpi-split-val text-primary"><?= number_format($nenDatTrongDaChon) ?></span>
                            </a>
                            <a href="<?= Url::to(['/quanly/nen-dat/index', 'NenDatSearch[trong_only]' => 1, 'NenDatSearch[da_chon]' => 0]) ?>" target="_blank" class="kpi-split-item">
                                <span class="kpi-split-label">Chưa chọn</span>
                                <span class="kpi-split-val text-secondary"><?= number_format($nenDatTrongChuaChon) ?></span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="kpi-card-blue">
                        <div class="kpi-title"><i class="fa fa-ticket-alt text-primary"></i> Kết quả bốc thăm (trống)</div>
                        <div class="kpi-split-grid">
                            <a href="<?= Url::to(['/quanly/nen-dat/index', 'NenDatSearch[trong_only]' => 1, 'NenDatSearch[trangthai_boctham]' => 1]) ?>" target="_blank" class="kpi-split-item">
                                <span class="kpi-split-label">Đã bốc thăm</span>
                                <span class="kpi-split-val text-success"><?= number_format($nenDatTrongDaBocTham) ?></span>
                            </a>
                            <a href="<?= Url::to(['/quanly/nen-dat/index', 'NenDatSearch[trong_only]' => 1, 'NenDatSearch[trangthai_boctham]' => 0]) ?>" target="_blank" class="kpi-split-item">
                                <span class="kpi-split-label">Chưa bốc thăm</span>
                                <span class="kpi-split-val text-danger"><?= number_format($nenDatTrongChuaBocTham) ?></span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="kpi-card-blue">
                        <div class="kpi-title"><i class="fa fa-file-signature text-primary"></i> Quyết định bố trí (trống)</div>
                        <div class="kpi-split-grid">
                            <a href="<?= Url::to(['/quanly/nen-dat/index', 'NenDatSearch[tiendo_id]' => 3]) ?>" target="_blank" class="kpi-split-item">
                                <span class="kpi-split-label">Đã ban hành QĐ</span>
                                <span class="kpi-split-val text-success"><?= number_format($nenDatTrongDaCoQd) ?></span>
                            </a>
                            <a href="<?= Url::to(['/quanly/nen-dat/index', 'NenDatSearch[tiendo_id]' => 1]) ?>" target="_blank" class="kpi-split-item">
                                <span class="kpi-split-label">Chưa ban hành QĐ</span>
                                <span class="kpi-split-val text-danger"><?= number_format($nenDatTrongChuaCoQd) ?></span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <a href="<?= Url::to(['/quanly/nen-dat/index', 'NenDatSearch[trong_only]' => 1]) ?>" target="_blank" class="text-decoration-none d-block h-100">
                        <div class="kpi-card-blue">
                            <div class="kpi-title"><i class="fa fa-square text-primary"></i> Tổng nền đất trống</div>
                            <div class="kpi-single-val text-primary"><?= number_format($nenDatTrong) ?></div>
                            <div class="small text-muted mt-2">Gồm Chưa bố trí &amp; Đã có QĐ bố trí</div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Tab 3: Quản lý nhu cầu tái định cư (đồng nhất phong cách KPI với 2 cụm trên) -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mt-3">
                <h4 class="section-title-modern m-0">Nhu cầu Tái định cư</h4>
            </div>
            <div class="row row-cols-1 row-cols-lg-3 g-3 mt-2 mb-4">

                <!-- Tổng số DA ĐTC có nhu cầu TĐC -->
                <div class="col">
                    <a href="<?= Url::to(['/quanly/duan-dtc/index']) ?>" target="_blank" class="text-decoration-none d-block h-100">
                        <div class="kpi-card-amber d-flex flex-column justify-content-between">
                            <div>
                                <div class="kpi-title"><i class="fa fa-building text-warning"></i> Tổng số DA ĐTC có nhu cầu TĐC</div>
                                <div class="kpi-single-val"><?= number_format($countDuanDtc) ?></div>
                            </div>
                            <div class="small text-muted mt-2">Dự án đầu tư công phát sinh nhu cầu tái định cư</div>
                        </div>
                    </a>
                </div>

                <!-- Nhu cầu TĐC dự kiến (Tổng + chi tiết Căn hộ / Nền đất) -->
                <div class="col">
                    <div class="kpi-card-amber d-flex flex-column justify-content-between" title="Tổng số căn hộ, nền đất phường/xã đã chọn">
                        <div class="d-flex justify-content-between align-items-baseline flex-wrap gap-2 mb-2">
                            <div class="kpi-title mb-0"><i class="fa fa-project-diagram text-warning"></i> Nhu cầu TĐC dự kiến</div>
                            <div class="kpi-single-val"><?= number_format($nhuCauCanHoDuKien + $nhuCauNenDatDuKien) ?></div>
                        </div>
                        <div class="kpi-split-grid">
                            <div class="kpi-split-item" title="Số căn hộ phường/xã đã chọn">
                                <span class="kpi-split-label"><i class="fa fa-home text-warning me-1"></i>Căn hộ dự kiến</span>
                                <span class="kpi-split-val text-warning"><?= number_format($nhuCauCanHoDuKien) ?></span>
                            </div>
                            <div class="kpi-split-item" title="Số nền đất phường/xã đã chọn">
                                <span class="kpi-split-label"><i class="fa fa-map-marked-alt text-success me-1"></i>Nền đất dự kiến</span>
                                <span class="kpi-split-val text-success"><?= number_format($nhuCauNenDatDuKien) ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Nhu cầu TĐC thực tế (Tổng + chi tiết Căn hộ / Nền đất) -->
                <div class="col">
                    <div class="kpi-card-blue d-flex flex-column justify-content-between" title="(Số căn hộ, nền đất P-X đã chọn) - (Số căn hộ, nền đất đã bốc thăm)">
                        <div class="d-flex justify-content-between align-items-baseline flex-wrap gap-2 mb-2">
                            <div class="kpi-title mb-0"><i class="fa fa-check-circle text-primary"></i> Nhu cầu TĐC thực tế</div>
                            <div class="kpi-single-val text-primary"><?= number_format($nhuCauCanHoThucTe + $nhuCauNenDatThucTe) ?></div>
                        </div>
                        <div class="kpi-split-grid">
                            <div class="kpi-split-item" title="Số căn hộ P-X đã chọn - Số căn hộ đã bốc thăm">
                                <span class="kpi-split-label"><i class="fa fa-home text-primary me-1"></i>Căn hộ thực tế</span>
                                <span class="kpi-split-val text-primary"><?= number_format($nhuCauCanHoThucTe) ?></span>
                            </div>
                            <div class="kpi-split-item" title="Số nền đất P-X đã chọn - Số nền đất đã bốc thăm">
                                <span class="kpi-split-label"><i class="fa fa-square text-info me-1"></i>Nền đất thực tế</span>
                                <span class="kpi-split-val text-info"><?= number_format($nhuCauNenDatThucTe) ?></span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Tab 4: Quản lý Đăng ký & Xử lý -->
            <!-- <h4 class="section-title-modern">Quản lý Đăng ký & Quy trình xử lý</h4>
            <div class="row g-3 mt-3">

                <div class="col-md-3">
                    <a href="#?" class="text-decoration-none h-100">
                        <div class="stat-card-modern stat-indigo">
                        <div class="stat-icon">
                            <i class="fa fa-folder-open"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-label">Tổng số Hồ sơ đăng ký</div>
                            <div class="stat-value"><?php number_format($countHoSoDangKy) ?></div>
                        </div>
                    </div>
                    </a>
                </div>

                <div class="col-md-3">
                    <a href="#?" class="text-decoration-none h-100">
                        <div class="stat-card-modern stat-green">
                        <div class="stat-icon">
                            <i class="fa fa-check-circle"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-label">Hồ sơ Đã phê duyệt</div>
                            <div class="stat-value"><?php number_format($countHoSoDaPheDuyet) ?></div>
                        </div>
                    </div>
                    </a>
                </div> 

                <div class="col-md-3">
                    <a href="#?" class="text-decoration-none h-100">
                        <div class="stat-card-modern stat-orange">
                        <div class="stat-icon">
                            <i class="fa fa-edit"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-label">Hồ sơ đang xử lý</div>
                            <div class="stat-value"><?php number_format($countHoSoDangXuLy) ?></div>
                        </div>
                    </div>
                    </a>
                </div>

                <div class="col-md-3">
                    <a href="#?" class="text-decoration-none h-100">
                        <div class="stat-card-modern stat-red">
                        <div class="stat-icon">
                            <i class="fa fa-exclamation-circle"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-label">Từ chối/ Thiếu giấy tờ</div>
                            <div class="stat-value"><?php number_format($countHoSoTuChoi) ?></div>
                        </div>
                    </div>
                    </a>
                </div>
            </div> -->

            <h4 class="section-title-modern mt-5">Bản đồ Tổng hợp Cung – Cầu Tái định cư &amp; NOXH TP.HCM</h4>
            <div id="map-container" class="mt-2">
                <?= $this->render('_native_dashboard_map', [
                    'mapId' => 'dashboard-main-map',
                    'height' => '680px',
                    'showRanking' => true,
                    'defaultMode' => 'combined',
                ]) ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tìm kiếm Toàn hệ thống -->
<div class="modal fade" id="globalSearchModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="globalSearchModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-primary-dark">
        <h5 class="modal-title text-white" id="globalSearchModalLabel"><i class="fa fa-search me-2"></i> Kết quả tìm kiếm tra cứu</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body bg-body-light" id="globalSearchModalBody">
      </div>
    </div>
  </div>
</div>
