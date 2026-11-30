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
        padding: 14px 16px;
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
        padding: 14px 16px;
        height: 100%;
        box-shadow: 0 3px 12px rgba(37, 99, 235, 0.08);
        transition: transform .2s ease, box-shadow .2s ease;
    }
    .kpi-card-blue:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.16);
    }
    .kpi-title {
        font-size: 0.9rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        color: #475569;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .kpi-single-val {
        font-size: 2rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.15;
    }
    .kpi-split-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }
    .kpi-split-item {
        display: block;
        text-decoration: none;
        background: rgba(255, 255, 255, 0.85);
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 8px 10px;
        transition: all .15s ease;
    }
    .kpi-split-item:hover {
        background: #ffffff;
        border-color: #94a3b8;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
    }
    .kpi-split-label {
        font-size: 0.78rem;
        font-weight: 600;
        color: #64748b;
        display: block;
        line-height: 1.25;
    }
    .kpi-split-val {
        font-size: 1.45rem;
        font-weight: 800;
        line-height: 1.2;
        margin-top: 2px;
        display: block;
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
        if (typeof loadHeatmapNhucau === 'function') {
            loadHeatmapNhucau('dot_dangky');
        }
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

// =========================================================================
// MUC 4: BIEU DO NHIET (HEATMAP) NHU CAU THEO 168 PHUONG/XA TP.HCM
// =========================================================================
var heatmapState = {
    chart: null,
    mapRegistered: false,
    metric: 'dot_dangky',
    tab: 'top',
    lastData: null
};

window.loadHeatmapNhucau = function(metric) {
    metric = metric || heatmapState.metric || 'dot_dangky';
    heatmapState.metric = metric;

    $('.hm-metric-btn').removeClass('btn-danger active').addClass('btn-outline-secondary');
    $('.hm-metric-btn[data-metric="' + metric + '"]').removeClass('btn-outline-secondary').addClass('btn-danger active');

    var dom = document.getElementById('chart-heatmap-nhucau');
    if (!dom) return;

    $('#hm-loading').removeClass('d-none');
    var includeGeo = heatmapState.mapRegistered ? '0' : '1';
    var apiUrl = window.HEATMAP_API_URL + (window.HEATMAP_API_URL.indexOf('?') !== -1 ? '&' : '?') + 'metric=' + encodeURIComponent(metric) + '&includeGeo=' + includeGeo;

    $.getJSON(apiUrl, function(res) {
        $('#hm-loading').addClass('d-none');
        if (!res) return;

        if (res.geojson && !heatmapState.mapRegistered) {
            echarts.registerMap('tphcm_phuongxa', res.geojson);
            heatmapState.mapRegistered = true;
        }
        heatmapState.lastData = res;

        $('#hm-total-val').text(Number(res.summary.total || 0).toLocaleString('vi-VN'));
        $('#hm-total-unit').text(res.unit || '');
        $('#hm-active-wards').text((res.summary.active_wards || 0) + ' / ' + (res.summary.total_wards || 168));
        $('#hm-zero-wards').text(res.summary.zero_wards || 0);

        if (!heatmapState.chart) {
            heatmapState.chart = echarts.init(dom);
            window.addEventListener('resize', function() {
                if (heatmapState.chart) heatmapState.chart.resize();
            });
        }

        heatmapState.chart.setOption({
            tooltip: {
                trigger: 'item',
                backgroundColor: 'rgba(15, 23, 42, 0.94)',
                borderColor: '#334155',
                textStyle: { color: '#f8fafc', fontSize: 13 },
                formatter: function(params) {
                    var d = params.data || {};
                    var val = Number(d.value || 0).toLocaleString('vi-VN');
                    var html = '<div style="font-weight:700;font-size:14px;margin-bottom:4px;">' + (params.name || '') + '</div>';
                    html += '<div>' + res.label + ': <strong style="color:#fde047;">' + val + ' ' + res.unit + '</strong></div>';
                    if (res.metric === 'dot_dangky' && d.value > 0) {
                        html += '<div class="small" style="color:#cbd5e1;margin-top:3px;">• Căn hộ: ' + Number(d.nhucau_canho || 0).toLocaleString('vi-VN') + ' | Nền đất: ' + Number(d.nhucau_nendat || 0).toLocaleString('vi-VN') + ' (' + (d.so_dot || 0) + ' đợt)</div>';
                    } else if (res.metric === 'soho_anhhuong' && d.so_duan) {
                        html += '<div class="small" style="color:#cbd5e1;margin-top:3px;">• Số dự án liên quan: ' + d.so_duan + '</div>';
                    } else if (res.metric === 'so_duan' && d.soho_anhhuong !== undefined) {
                        html += '<div class="small" style="color:#cbd5e1;margin-top:3px;">• Tổng hộ ảnh hưởng: ' + Number(d.soho_anhhuong || 0).toLocaleString('vi-VN') + '</div>';
                    }
                    return html;
                }
            },
            visualMap: {
                min: 0,
                max: Math.max(1, res.max || 1),
                left: 14,
                bottom: 14,
                text: ['Cao (' + Number(res.max || 0).toLocaleString('vi-VN') + ')', 'Thấp (0)'],
                calculable: true,
                inRange: {
                    color: ['#f1f5f9', '#fef08a', '#fb923c', '#ef4444', '#991b1b']
                },
                textStyle: { color: '#334155', fontSize: 12 }
            },
            series: [{
                name: res.label,
                type: 'map',
                map: 'tphcm_phuongxa',
                roam: true,
                center: [106.70, 10.80],
                zoom: 2.5,
                emphasis: {
                    label: { show: true, color: '#0f172a', fontWeight: 'bold', fontSize: 11 },
                    itemStyle: { areaColor: '#38bdf8', borderColor: '#0369a1', borderWidth: 1.5 }
                },
                itemStyle: {
                    borderColor: '#cbd5e1',
                    borderWidth: 0.7
                },
                data: res.data || []
            }]
        }, true);

        renderHeatmapRanking();
    }).fail(function() {
        $('#hm-loading').addClass('d-none');
    });
};

function renderHeatmapRanking() {
    var res = heatmapState.lastData;
    if (!res) return;
    var list = (heatmapState.tab === 'bottom') ? (res.bottom10 || []) : (res.top10 || []);
    var maxVal = Math.max(1, res.max || 1);
    var box = $('#hm-rank-list');
    if (!list.length) {
        box.html('<div class="text-center text-muted py-4 small">Chưa có dữ liệu phát sinh cho chỉ tiêu này.</div>');
        return;
    }
    var html = '<div class="list-group list-group-flush">';
    list.forEach(function(item, idx) {
        var pct = Math.min(100, Math.round((item.value / maxVal) * 100));
        var barColor = heatmapState.tab === 'bottom' ? 'bg-info' : (pct > 65 ? 'bg-danger' : 'bg-warning');
        html += '<div class="list-group-item px-2 py-2 hm-rank-row" data-ward="' + $('<div>').text(item.name).html() + '">' +
            '<div class="d-flex justify-content-between align-items-center mb-1">' +
            '<span class="small fw-semibold text-dark"><span class="badge bg-light text-dark border me-1">' + (idx + 1) + '</span>' + $('<div>').text(item.name).html() + '</span>' +
            '<span class="small fw-bold text-danger">' + Number(item.value || 0).toLocaleString('vi-VN') + ' ' + res.unit + '</span>' +
            '</div>' +
            '<div class="progress" style="height: 5px;"><div class="progress-bar ' + barColor + '" style="width: ' + pct + '%"></div></div>' +
            '</div>';
    });
    html += '</div>';
    box.html(html);
}

$(document).on('click', '.hm-metric-btn', function() {
    loadHeatmapNhucau($(this).data('metric'));
});

$(document).on('click', '.hm-rank-tab', function() {
    $('.hm-rank-tab').removeClass('active');
    $(this).addClass('active');
    heatmapState.tab = $(this).data('tab');
    renderHeatmapRanking();
});

$(document).on('click', '#hm-reset-zoom', function() {
    if (heatmapState.chart) {
        heatmapState.chart.setOption({ series: [{ zoom: 2.5, center: [106.70, 10.80] }] });
    }
});

$(document).on('click', '.hm-rank-row', function() {
    var wardName = $(this).data('ward');
    if (heatmapState.chart && wardName) {
        heatmapState.chart.dispatchAction({ type: 'downplay', seriesIndex: 0 });
        heatmapState.chart.dispatchAction({ type: 'highlight', seriesIndex: 0, name: wardName });
        heatmapState.chart.dispatchAction({ type: 'showTip', seriesIndex: 0, name: wardName });
    }
});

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

            <!-- MỤC 4: BẢN ĐỒ NHIỆT (HEATMAP) NHU CẦU TÁI ĐỊNH CƯ THEO 168 PHƯỜNG/XÃ -->
            <script>window.HEATMAP_API_URL = <?= \yii\helpers\Json::encode(Url::to(['/site/heatmap-nhucau'])) ?>;</script>
            <h4 class="section-title-modern mt-4">Bản đồ nhiệt (Heatmap) Nhu cầu Tái định cư theo Phường/Xã TP.HCM</h4>
            <div class="card shadow-sm border-0 rounded-4 mt-2 mb-4">
                <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div class="btn-group flex-wrap" role="group" aria-label="Bộ lọc chỉ tiêu Heatmap">
                        <button type="button" class="btn btn-sm btn-danger active hm-metric-btn" data-metric="dot_dangky">
                            <i class="fa fa-clipboard-list me-1"></i> Nhu cầu từ Đợt đăng ký
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary hm-metric-btn" data-metric="soho_anhhuong">
                            <i class="fa fa-users me-1"></i> Số hộ ảnh hưởng (Dự án ĐTC)
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary hm-metric-btn" data-metric="so_duan">
                            <i class="fa fa-building me-1"></i> Số dự án có nhu cầu TĐC
                        </button>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="hm-reset-zoom">
                        <i class="fa fa-compress-arrows-alt me-1"></i> Mặc định khung nhìn
                    </button>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-lg-8 position-relative">
                            <div id="hm-loading" class="text-center py-5 position-absolute top-50 start-50 translate-middle d-none" style="z-index: 10;">
                                <div class="spinner-border text-danger" role="status"></div>
                                <div class="small text-muted mt-1">Đang tải dữ liệu bản đồ nhiệt 168 Phường/Xã...</div>
                            </div>
                            <div id="chart-heatmap-nhucau" style="height: 520px; width: 100%; background: #f8fafc; border-radius: 12px; border: 1px solid #e2e8f0;"></div>
                        </div>
                        <div class="col-lg-4 d-flex flex-column">
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <div class="p-2 rounded bg-light border text-center">
                                        <div class="small text-muted fw-semibold">Tổng toàn TP</div>
                                        <div class="fs-5 fw-bold text-danger" id="hm-total-val">0</div>
                                        <div class="small text-muted" id="hm-total-unit">-</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-2 rounded bg-light border text-center">
                                        <div class="small text-muted fw-semibold">Phường/Xã có nhu cầu</div>
                                        <div class="fs-5 fw-bold text-primary" id="hm-active-wards">0 / 168</div>
                                        <div class="small text-muted">Chưa phát sinh: <span id="hm-zero-wards">0</span></div>
                                    </div>
                                </div>
                            </div>
                            <ul class="nav nav-pills nav-fill mb-2 small">
                                <li class="nav-item">
                                    <button type="button" class="nav-link active py-1 hm-rank-tab" data-tab="top">
                                        <i class="fa fa-arrow-up text-danger me-1"></i> Cao nhất (Top 10)
                                    </button>
                                </li>
                                <li class="nav-item">
                                    <button type="button" class="nav-link py-1 hm-rank-tab" data-tab="bottom">
                                        <i class="fa fa-arrow-down text-info me-1"></i> Thấp nhất (&gt;0)
                                    </button>
                                </li>
                            </ul>
                            <div id="hm-rank-list" class="border rounded flex-grow-1" style="max-height: 390px; overflow-y: auto; background: #fff;">
                                <div class="text-center text-muted py-4 small">Đang tổng hợp bảng xếp hạng...</div>
                            </div>
                            <div class="small text-muted mt-2 fst-italic">
                                <i class="fa fa-hand-pointer me-1"></i> Bấm vào tên Phường/Xã để định vị nhanh trên bản đồ.
                            </div>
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
                    <a href="<?= Url::to(['/quanly/can-ho/index', 'CanHoSearch[trong_only]' => 1]) ?>" target="_blank" class="text-decoration-none d-block h-100">
                        <div class="kpi-card-blue">
                            <div class="kpi-title"><i class="fa fa-door-open text-primary"></i> Tổng căn hộ trống</div>
                            <div class="kpi-single-val text-primary"><?= number_format($canHoTrong) ?></div>
                            <div class="small text-muted mt-2">Gồm Chưa bố trí &amp; Đã có QĐ bố trí</div>
                        </div>
                    </a>
                </div>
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
                    <a href="<?= Url::to(['/quanly/nen-dat/index', 'NenDatSearch[trong_only]' => 1]) ?>" target="_blank" class="text-decoration-none d-block h-100">
                        <div class="kpi-card-blue">
                            <div class="kpi-title"><i class="fa fa-square text-primary"></i> Tổng nền đất trống</div>
                            <div class="kpi-single-val text-primary"><?= number_format($nenDatTrong) ?></div>
                            <div class="small text-muted mt-2">Gồm Chưa bố trí &amp; Đã có QĐ bố trí</div>
                        </div>
                    </a>
                </div>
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
            </div>

            <!-- Tab 3: Quản lý nhu cầu tái định cư -->
            <h4 class="section-title-modern">Nhu cầu Tái định cư</h4>
            <div class="row row-cols-1 row-cols-md-3 row-cols-xl-5 g-3 mt-3">

                <!-- Tổng số DA ĐTC có nhu cầu TĐC -->
                <div class="col">
                    <a href="<?= Url::to(['/quanly/duan-dtc/index']) ?>" target="_blank" class="text-decoration-none h-100">
                        <div class="stat-card-modern stat-blue h-100">
                            <div class="stat-icon">
                                <i class="fa fa-building"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-label">Tổng số DA ĐTC có nhu cầu TĐC</div>
                                <div class="stat-value"><?= number_format($countDuanDtc) ?></div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Tổng nhu cầu TĐC dự kiến -->
                <div class="col">
                    <a href="#?" class="text-decoration-none h-100">
                        <div class="stat-card-modern stat-indigo h-100" title="Tổng số căn hộ, nền đất phường/xã đã chọn">
                            <div class="stat-icon">
                                <i class="fa fa-project-diagram"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-label">Tổng nhu cầu TĐC dự kiến</div>
                                <div class="stat-value"><?= number_format($nhuCauCanHoDuKien + $nhuCauNenDatDuKien) ?></div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Nhu cầu căn hộ / nền đất dự kiến -->
                <div class="col">
                    <div class="d-flex flex-column gap-3 h-100">
                        <a href="#?" class="text-decoration-none flex-fill">
                            <div class="stat-card-modern stat-orange flex-fill" title="Số căn hộ phường/xã đã chọn">
                                <div class="stat-icon" style="font-size: 1.2rem;">
                                    <i class="fa fa-home"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="stat-label" style="font-size: 0.85rem;">Nhu cầu căn hộ dự kiến</div>
                                    <div class="stat-value" style="font-size: 1.2rem;"><?= number_format($nhuCauCanHoDuKien) ?></div>
                                </div>
                            </div>
                        </a>
                        <a href="#?" class="text-decoration-none flex-fill">
                            <div class="stat-card-modern stat-green flex-fill" title="Số nền đất phường/xã đã chọn">
                                <div class="stat-icon" style="font-size: 1.2rem;">
                                    <i class="fa fa-map-marked-alt"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="stat-label" style="font-size: 0.85rem;">Nhu cầu nền đất dự kiến</div>
                                    <div class="stat-value" style="font-size: 1.2rem;"><?= number_format($nhuCauNenDatDuKien) ?></div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Tổng nhu cầu TĐC thực tế -->
                <div class="col">
                    <a href="#?" class="text-decoration-none h-100">
                        <div class="stat-card-modern stat-teal h-100" title="(Số căn hộ, nền đất P-X đã chọn) - (Số căn hộ, nền đất đã bốc thăm)">
                            <div class="stat-icon">
                                <i class="fa fa-check-circle"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-label">Tổng nhu cầu TĐC thực tế</div>
                                <div class="stat-value"><?= number_format($nhuCauCanHoThucTe + $nhuCauNenDatThucTe) ?></div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Nhu cầu căn hộ / nền đất thực tế -->
                <div class="col">
                    <div class="d-flex flex-column gap-3 h-100">
                        <a href="#?" class="text-decoration-none flex-fill">
                            <div class="stat-card-modern stat-yellow flex-fill" title="Số căn hộ P-X đã chọn - Số căn hộ đã bốc thăm">
                                <div class="stat-icon" style="font-size: 1.2rem;">
                                    <i class="fa fa-home"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="stat-label" style="font-size: 0.85rem;">Nhu cầu căn hộ thực tế</div>
                                    <div class="stat-value" style="font-size: 1.2rem;"><?= number_format($nhuCauCanHoThucTe) ?></div>
                                </div>
                            </div>
                        </a>
                        <a href="#?" class="text-decoration-none flex-fill">
                            <div class="stat-card-modern stat-pink flex-fill" title="Số nền đất P-X đã chọn - Số nền đất đã bốc thăm">
                                <div class="stat-icon" style="font-size: 1.2rem;">
                                    <i class="fa fa-square"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="stat-label" style="font-size: 0.85rem;">Nhu cầu nền đất thực tế</div>
                                    <div class="stat-value" style="font-size: 1.2rem;"><?= number_format($nhuCauNenDatThucTe) ?></div>
                                </div>
                            </div>
                        </a>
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

            <div id="map-container" class="mt-5" style="height: 700px; overflow: hidden;">
                <iframe src="https://taidinhcu.hcmgis.vn/bando/quanly?embed" style="width: 100%; height: calc(100% + 0px); border: none; margin-top: 0px;" allowfullscreen></iframe>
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
