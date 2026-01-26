<?php

use app\widgets\echarts\EChartAsset;

EChartAsset::register($this);
$this->registerCss(<<<CSS
.dashboard-header {
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    color: white;
    padding: 20px 30px;
    margin-bottom: 30px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.dashboard-header .header-left {
    display: flex;
    align-items: center;
    gap: 15px;
}

.dashboard-header .logo {
    width: 50px;
    height: 50px;
    background: rgba(255,255,255,0.2);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
}

.dashboard-header .header-title h1 {
    margin: 0;
    font-size: 22px;
    font-weight: 600;
}

.dashboard-header .header-title p {
    margin: 5px 0 0 0;
    font-size: 13px;
    opacity: 0.9;
}

.dashboard-header .header-actions {
    display: flex;
    gap: 15px;
    align-items: center;
    margin-left: auto;
}

.dashboard-header .header-actions .search-box {
    position: relative;
}

.dashboard-header .header-actions .search-box input {
    padding: 8px 15px 8px 35px;
    border: none;
    border-radius: 20px;
    width: 250px;
    font-size: 13px;
}

.dashboard-header .header-actions .search-box i {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #666;
}

.dashboard-header .header-actions .action-btn {
    background: rgba(255,255,255,0.2);
    border: none;
    color: white;
    padding: 8px 15px;
    border-radius: 20px;
    cursor: pointer;
    font-size: 13px;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    gap: 5px;
}

.dashboard-header .header-actions .action-btn:hover {
    background: rgba(255,255,255,0.3);
}

.metrics-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.metric-card {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    border-left: 4px solid #2a5298;
    transition: all 0.3s;
}

.metric-card:hover {
    box-shadow: 0 4px 16px rgba(0,0,0,0.12);
    transform: translateY(-2px);
}

.metric-card.green {
    border-left-color: #4CAF50;
}

.metric-card.orange {
    border-left-color: #FFC107;
}

.metric-card.red {
    border-left-color: #f44336;
}

.metric-card .metric-label {
    font-size: 13px;
    color: #666;
    margin-bottom: 8px;
    font-weight: 500;
}

.metric-card .metric-value {
    font-size: 32px;
    font-weight: 700;
    color: #1a1a1a;
    margin-bottom: 8px;
}

.metric-card .metric-unit {
    font-size: 12px;
    color: #999;
}

.metric-card .metric-icon {
    font-size: 24px;
    opacity: 0.15;
    float: right;
}

.gis-section {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    margin-bottom: 30px;
}

.gis-section h3 {
    margin-top: 0;
    margin-bottom: 15px;
    color: #1a1a1a;
    font-weight: 600;
}

#map-container {
    width: 100%;
    /*height: 500px;*/
    border-radius: 8px;
    background: #f5f5f5;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
}

.data-table th {
    background: #f8f9fa;
    padding: 12px;
    text-align: left;
    font-weight: 600;
    font-size: 13px;
    color: #666;
    border-bottom: 2px solid #eee;
}

.data-table td {
    padding: 12px;
    border-bottom: 1px solid #eee;
    font-size: 13px;
}

.data-table tr:hover {
    background: #f8f9fa;
}

.status-badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
}

.status-badge.empty {
    background: #e8f5e9;
    color: #2e7d32;
}

.status-badge.occupied {
    background: #e3f2fd;
    color: #1565c0;
}

.status-badge.pending {
    background: #fff3e0;
    color: #e65100;
}

.status-badge.approved {
    background: #f3e5f5;
    color: #6a1b9a;
}

.chart-container {
    position: relative;
    height: 400px;
    margin-bottom: 20px;
}

.process-steps {
    display: flex;
    gap: 20px;
    margin: 20px 0;
    flex-wrap: wrap;
}

.process-step {
    flex: 1;
    min-width: 150px;
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    text-align: center;
    position: relative;
}

.process-step .step-number {
    background: #2a5298;
    color: white;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 10px;
    font-weight: 600;
}

.process-step .step-title {
    font-weight: 600;
    color: #1a1a1a;
    margin-bottom: 5px;
}

.process-step .step-desc {
    font-size: 12px;
    color: #666;
}

.btn-action {
    padding: 8px 16px;
    background: #2a5298;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 13px;
    font-weight: 500;
    transition: all 0.3s;
    margin: 5px;
}

.btn-action:hover {
    background: #1e3c72;
    transform: translateY(-2px);
}

.btn-action.secondary {
    background: #f0f0f0;
    color: #333;
}

.btn-action.secondary:hover {
    background: #e0e0e0;
}

.search-filters {
    display: flex;
    gap: 10px;
    margin-bottom: 15px;
    flex-wrap: wrap;
}

.search-filters input,
.search-filters select {
    padding: 8px 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 13px;
}

.search-filters input:focus,
.search-filters select:focus {
    outline: none;
    border-color: #2a5298;
    box-shadow: 0 0 0 3px rgba(42, 82, 152, 0.1);
}

@media (max-width: 768px) {
    .dashboard-header {
        flex-direction: column;
        gap: 15px;
    }

    .dashboard-header .header-actions {
        width: 100%;
        margin-left: 0;
        flex-wrap: wrap;
    }

    .dashboard-header .header-actions .search-box input {
        width: 100%;
    }

    .metrics-grid {
        grid-template-columns: 1fr;
    }

    .tabs-nav {
        flex-wrap: wrap;
    }

    #map-container {
        height: 300px;
    }
}

.sub-tab-content {
    display: none;
}

.sub-tab-content.active-tab {
    display: block;
}

.report-card {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    gap: 15px;
    transition: all 0.3s;
    cursor: pointer;
    border: 1px solid #eee;
}
.report-card:hover {
    background: #e9ecef;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.05);
}
.report-card .report-icon {
    font-size: 22px;
    color: #2a5298;
    width: 40px;
    text-align: center;
}
.report-card .report-title {
    font-weight: 500;
    font-size: 14px;
    color: #333;
    line-height: 1.4;
}
CSS
);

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
            // A small delay might be needed for the container to be visible before initializing/resizing
            setTimeout(function() {
                initializeAllCharts();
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

    // Initialize map
    initializeGISMap();

    // Initialize charts when tab is shown
    $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
        if ($(e.target).attr('data-bs-target') === '#tab-reports') {
            initializeAllCharts();
        }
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

function initializeAllCharts() {
    const option1 = {
        tooltip: {
            trigger: 'axis',
            axisPointer: { type: 'shadow' }
        },
        grid: {
            left: '3%',
            right: '4%',
            bottom: '3%',
            containLabel: true
        },
        xAxis: {
            type: 'category',
            data: ['T1', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'T8', 'T9', 'T10', 'T11', 'T12']
        },
        yAxis: { type: 'value' },
        series: [{
            name: 'Căn hộ còn trống',
            type: 'bar',
            data: [280, 270, 260, 240, 220, 200, 180, 160, 140, 120, 100, 80],
            itemStyle: { color: '#4CAF50' }
        }]
    };

    const option2 = {
        tooltip: { trigger: 'axis' },
        legend: { bottom: 0, data: ['Đã cấp', 'Còn trống'] },
        grid: {
            left: '3%',
            right: '4%',
            bottom: '10%',
            containLabel: true
        },
        xAxis: {
            type: 'category',
            boundaryGap: false,
            data: ['2020', '2021', '2022', '2023', '2024', '2025']
        },
        yAxis: { type: 'value' },
        series: [
            {
                name: 'Đã cấp',
                type: 'line',
                symbol: 'circle',
                data: [400, 500, 600, 700, 800, 900],
                itemStyle: { color: '#2a5298' },
                lineStyle: { color: '#2a5298' }
            },
            {
                name: 'Còn trống',
                type: 'line',
                symbol: 'circle',
                data: [3200, 2800, 2400, 2000, 1600, 1276],
                itemStyle: { color: '#4CAF50' },
                lineStyle: { color: '#4CAF50' }
            }
        ]
    };

    const option3 = {
        tooltip: { trigger: 'axis', axisPointer: { type: 'shadow' } },
        grid: {
            left: '3%',
            right: '4%',
            bottom: '3%',
            containLabel: true
        },
        xAxis: {
            type: 'category',
            data: ['P. Gò Vấp', 'P. Tam Thắng', 'P. Tân Khánh', 'X. Dầu Tiếng', 'X. Long Hải', 'P. Phú An', 'X. Long Hòa', 'X. Vĩnh Lộc']
        },
        yAxis: { type: 'value' },
        series: [{
            name: 'Số căn hộ',
            type: 'bar',
            data: [1500, 1200, 950, 800, 700, 1100, 1050, 900],
            itemStyle: { color: '#2a5298' }
        }]
    };

    const option4 = {
        tooltip: { trigger: 'item' },
        legend: { bottom: 0 },
        series: [{
            name: 'Hồ sơ',
            type: 'pie',
            radius: '50%',
            data: [
                { value: 1200, name: 'Đã phê duyệt', itemStyle: { color: '#4CAF50' } },
                { value: 182, name: 'Đang xử lý', itemStyle: { color: '#FFC107' } },
                { value: 85, name: 'Thiếu giấy tờ', itemStyle: { color: '#f44336' } },
                { value: 45, name: 'Từ chối', itemStyle: { color: '#9c27b0' } }
            ],
            emphasis: {
                itemStyle: {
                    shadowBlur: 10,
                    shadowOffsetX: 0,
                    shadowColor: 'rgba(0, 0, 0, 0.5)'
                }
            }
        }]
    };

    // Initialize/resize charts in the dashboard tab
    initOrResizeChart('chart-container-1', option1);
    initOrResizeChart('chart-container-2', option2);
    initOrResizeChart('chart-container-3', option3);
    initOrResizeChart('chart-container-4', option4);

    // Initialize/resize charts in the statistics tab
    initOrResizeChart('thongke-chart-1', option1);
    initOrResizeChart('thongke-chart-2', option2);
    initOrResizeChart('thongke-chart-3', option3);
    initOrResizeChart('thongke-chart-4', option4);
}

function initializeCharts_legacy() {
    // Chart 1: Căn hộ còn trống theo tháng
    const chartDom1 = document.getElementById('chart-container-1');
    if (chartDom1) {
        let myChart1 = echarts.getInstanceByDom(chartDom1);
        if (!myChart1) {
            myChart1 = echarts.init(chartDom1);
            const option1 = {
                tooltip: {
                    trigger: 'axis',
                    axisPointer: { type: 'shadow' }
                },
                grid: {
                    left: '3%',
                    right: '4%',
                    bottom: '3%',
                    containLabel: true
                },
                xAxis: {
                    type: 'category',
                    data: ['T1', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'T8', 'T9', 'T10', 'T11', 'T12']
                },
                yAxis: { type: 'value' },
                series: [{
                    name: 'Căn hộ còn trống',
                    type: 'bar',
                    data: [280, 270, 260, 240, 220, 200, 180, 160, 140, 120, 100, 80],
                    itemStyle: { color: '#4CAF50' }
                }]
            };
            myChart1.setOption(option1);
        } else {
            myChart1.resize();
        }
    }

    // Chart 2: Tỷ lệ bố trí qua các năm
    const chartDom2 = document.getElementById('chart-container-2');
    if (chartDom2) {
        let myChart2 = echarts.getInstanceByDom(chartDom2);
        if (!myChart2) {
            myChart2 = echarts.init(chartDom2);
            const option2 = {
                tooltip: { trigger: 'axis' },
                legend: { bottom: 0, data: ['Đã cấp', 'Còn trống'] },
                grid: {
                    left: '3%',
                    right: '4%',
                    bottom: '10%',
                    containLabel: true
                },
                xAxis: {
                    type: 'category',
                    boundaryGap: false,
                    data: ['2020', '2021', '2022', '2023', '2024', '2025']
                },
                yAxis: { type: 'value' },
                series: [
                    {
                        name: 'Đã cấp',
                        type: 'line',
                        symbol: 'circle',
                        data: [400, 500, 600, 700, 800, 900],
                        itemStyle: { color: '#2a5298' },
                        lineStyle: { color: '#2a5298' }
                    },
                    {
                        name: 'Còn trống',
                        type: 'line',
                        symbol: 'circle',
                        data: [3200, 2800, 2400, 2000, 1600, 1276],
                        itemStyle: { color: '#4CAF50' },
                        lineStyle: { color: '#4CAF50' }
                    }
                ]
            };
            myChart2.setOption(option2);
        } else {
            myChart2.resize();
        }
    }

    // Chart 3: Căn hộ theo phường
    const chartDom3 = document.getElementById('chart-container-3');
    if (chartDom3) {
        let myChart3 = echarts.getInstanceByDom(chartDom3);
        if (!myChart3) {
            myChart3 = echarts.init(chartDom3);
            const option3 = {
                tooltip: { trigger: 'axis', axisPointer: { type: 'shadow' } },
                grid: {
                    left: '3%',
                    right: '4%',
                    bottom: '3%',
                    containLabel: true
                },
                xAxis: {
                    type: 'category',
                    data: ['P. Gò Vấp', 'P. Tam Thắng', 'P. Tân Khánh', 'X. Dầu Tiếng', 'X. Long Hải', 'P. Phú An', 'X. Long Hòa', 'X. Vĩnh Lộc']
                },
                yAxis: { type: 'value' },
                series: [{
                    name: 'Số căn hộ',
                    type: 'bar',
                    data: [1500, 1200, 950, 800, 700, 1100, 1050, 900],
                    itemStyle: { color: '#2a5298' }
                }]
            };
            myChart3.setOption(option3);
        } else {
            myChart3.resize();
        }
    }

    // Chart 4: Tiến độ xử lý hồ sơ
    const chartDom4 = document.getElementById('chart-container-4');
    if (chartDom4) {
        let myChart4 = echarts.getInstanceByDom(chartDom4);
        if (!myChart4) {
            myChart4 = echarts.init(chartDom4);
            const option4 = {
                tooltip: { trigger: 'item' },
                legend: { bottom: 0 },
                series: [{
                    name: 'Hồ sơ',
                    type: 'pie',
                    radius: '50%',
                    data: [
                        { value: 1200, name: 'Đã phê duyệt', itemStyle: { color: '#4CAF50' } },
                        { value: 182, name: 'Đang xử lý', itemStyle: { color: '#FFC107' } },
                        { value: 85, name: 'Thiếu giấy tờ', itemStyle: { color: '#f44336' } },
                        { value: 45, name: 'Từ chối', itemStyle: { color: '#9c27b0' } }
                    ],
                    emphasis: {
                        itemStyle: {
                            shadowBlur: 10,
                            shadowOffsetX: 0,
                            shadowColor: 'rgba(0, 0, 0, 0.5)'
                        }
                    }
                }]
            };
            myChart4.setOption(option4);
        } else {
            myChart4.resize();
        }
    }
}


function initializeGISMap() {
    // Placeholder for GIS map initialization
    // In production, integrate with Leaflet or similar library
    const mapContainer = document.getElementById('map-container');
    if (mapContainer) {
        // This is a placeholder - implement actual GIS map here
        console.log('GIS Map initialized');
    }
}

// Dynamic metrics update
function updateMetrics() {
    // Simulate real-time data updates
    console.log('Metrics updated');
}

// Periodic update every 5 minutes
setInterval(updateMetrics, 300000);
JS
);
?>
<!-- Dashboard Header -->
<!--<div class="dashboard-header mt-3">-->
<!--    <div class="text-center w-100 py-3">-->
<!--        <div class="d-flex justify-content-center">-->
<!--            <div class="input-group input-group-lg" style="max-width: 800px;">-->
<!--                <input type="text" class="form-control border-0" placeholder="Nhập từ khóa tìm kiếm dự án, chung cư, nền đất..." style="border-radius: 30px 0 0 30px; padding-left: 25px;">-->
<!--                <button class="btn btn-light px-4" type="button" style="border-radius: 0 30px 30px 0; color: #2a5298; font-weight: 600;">-->
<!--                    <i class="fa fa-search me-2"></i> Tìm kiếm-->
<!--                </button>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->


<div class="row mb-3 item-push mt-3">
    <div class="col-4">
        <button type="button" class="btn w-100 h-100 tab-toggle btn-primary" data-target="dashboard-data">
            DASHBOARD
        </button>
    </div>
    <div class="col-4">
        <button type="button" class="btn w-100 h-100 tab-toggle btn-alt-secondary" data-target="thongke-data">
            THỐNG KÊ
        </button>
    </div>
    <div class="col-4">
        <button type="button" class="btn w-100 h-100 tab-toggle btn-alt-secondary" data-target="bando-data">
            BẢN ĐỒ
        </button>
    </div>
</div>


<!-- Top Metrics -->
<!--<div class="metrics-grid mt-3">-->
<!--    <div class="metric-card">-->
<!--        <div class="metric-icon">-->
<!--            <i class="fa fa-city"></i>-->
<!--        </div>-->
<!--        <div class="metric-label">🏙️ Tổng số chung cư TĐC</div>-->
<!--        <div class="metric-value">215</div>-->
<!--    </div>-->
<!---->
<!--    <div class="metric-card orange">-->
<!--        <div class="h-100 mb-0">-->
<!--            <div class="block-header p-2 d-flex flex-column justify-content-center align-items-center">-->
<!--                <div class="fw-semibold text-hcmc">🏘️ Tổng số căn hộ TĐC</div>-->
<!--                <div class="metric-value">10,571</div>-->
<!--            </div>-->
<!--            <div class="block-content p-2">-->
<!---->
<!--                <div class="row mt-2">-->
<!--                    <div class="col-6 col-right-bordered">-->
<!--                        <a class=" text-center m-0" href="#?">-->
<!--                            <div class="block-content p-2 d-flex flex-column justify-content-center align-items-center">-->
<!--                                <div class="fw-semibold fs-sm"> căn hộ đã ban hành QĐ bố trí TĐC</div>-->
<!--                                <div class="display-6 fw-bold mb-2" style="color: #4CAF50;">109</div>-->
<!--                            </div>-->
<!--                        </a>-->
<!--                    </div>-->
<!--                    <div class="col-6 col-right-bordered">-->
<!--                        <a class=" text-center m-0" href="#?">-->
<!--                            <div class="block-content p-2 d-flex flex-column justify-content-center align-items-center">-->
<!--                                <div class="fw-semibold fs-sm"> Tổng nhu cầu TĐC dự kiến</div>-->
<!--                                <div class="display-6 fw-bold mb-2" style="color: #FFC107;">26</div>-->
<!--                            </div>-->
<!--                        </a>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!---->
<!--    <div class="metric-card green">-->
<!--        <div class="metric-icon">-->
<!--            <i class="fa fa-home"></i>-->
<!--        </div>-->
<!--        <div class="metric-label">🏘️ Tổng số căn hộ TĐC</div>-->
<!--        <div class="metric-value">10,571</div>-->
<!--    </div>-->
<!---->
<!--    <div class="metric-card orange">-->
<!--        <div class="metric-icon">-->
<!--            <i class="fa fa-key"></i>-->
<!--        </div>-->
<!--        <div class="metric-label">🧩 Căn hộ còn trống</div>-->
<!--        <div class="metric-value">1,276</div>-->
<!--    </div>-->
<!---->
<!--    <div class="metric-card red">-->
<!--        <div class="metric-icon">-->
<!--            <i class="fa fa-square"></i>-->
<!--        </div>-->
<!--        <div class="metric-label">🏗️ Nền đất TĐC</div>-->
<!--        <div class="metric-value">2,928</div>-->
<!--    </div>-->
<!---->
<!--    <div class="metric-card">-->
<!--        <div class="metric-icon">-->
<!--            <i class="fa fa-chart-line"></i>-->
<!--        </div>-->
<!--        <div class="metric-label">📈 Tiến độ giải ngân năm 2025</div>-->
<!--        <div class="metric-value">87%</div>-->
<!--    </div>-->
<!---->
<!--    <div class="metric-card green">-->
<!--        <div class="metric-icon">-->
<!--            <i class="fa fa-file"></i>-->
<!--        </div>-->
<!--        <div class="metric-label">🧾 Hồ sơ đăng ký mới</div>-->
<!--        <div class="metric-value">182</div>-->
<!--    </div>-->
<!--</div>-->

<!-- Tabs Navigation -->
<div  id="dashboard-data" class="sub-tab-content active-tab block block-rounded">
    <ul class="nav nav-tabs nav-tabs-block" role="tablist">
        <li class="nav-item">
            <button class="nav-link active" id="tab-apartments-tab" data-bs-toggle="tab" data-bs-target="#tab-apartments" type="button" role="tab" aria-controls="tab-apartments" aria-selected="true">
                <i class="fa fa-building me-1"></i> Quản lý Chung cư / Căn hộ
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" id="tab-land-tab" data-bs-toggle="tab" data-bs-target="#tab-land" type="button" role="tab" aria-controls="tab-land" aria-selected="false">
                <i class="fa fa-square me-1"></i> Quản lý Nền đất
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" id="tab-projects-tab" data-bs-toggle="tab" data-bs-target="#tab-projects" type="button" role="tab" aria-controls="tab-projects" aria-selected="false">
                <i class="fa fa-cube me-1"></i> Quản lý Dự án Đầu tư
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" id="tab-registration-tab" data-bs-toggle="tab" data-bs-target="#tab-registration" type="button" role="tab" aria-controls="tab-registration" aria-selected="false">
                <i class="fa fa-edit me-1"></i> Quản lý Đăng ký & Xử lý
            </button>
        </li>
<!--        <li class="nav-item">-->
<!--            <button class="nav-link" id="tab-reports-tab" data-bs-toggle="tab" data-bs-target="#tab-reports" type="button" role="tab" aria-controls="tab-reports" aria-selected="false">-->
<!--                <i class="fa fa-chart-bar me-1"></i> Báo cáo & Thống kê-->
<!--            </button>-->
<!--        </li>-->
        <li class="nav-item">
            <button class="nav-link" id="tab-process-tab" data-bs-toggle="tab" data-bs-target="#tab-process" type="button" role="tab" aria-controls="tab-process" aria-selected="false">
                <i class="fa fa-tasks me-1"></i> Quy trình Đăng ký (Công dân)
            </button>
        </li>
        <li class="nav-item ms-auto">
            <div class="block-options ps-3 pe-2">
                <button type="button" class="btn-block-option" data-toggle="block-option" data-action="fullscreen_toggle">
                    <i class="fa fa-expand"></i>
                </button>
            </div>
        </li>
    </ul>

    <div class="block-content tab-content pb-3">
        <!-- Tab 1: Quản lý Chung cư / Căn hộ -->
        <div class="tab-pane fade show active" id="tab-apartments" role="tabpanel" aria-labelledby="tab-apartments-tab" tabindex="0">
            <h4>🏢 Quản lý Chung cư / Căn hộ</h4>
            <div class="metrics-grid mt-3">
                <div class="metric-card">
                    <div class="metric-icon">
                        <i class="fa fa-city"></i>
                    </div>
                    <div class="metric-label">🏙️ Tổng số chung cư TĐC</div>
                    <div class="metric-value">215</div>
                </div>

                <div class="metric-card green">
                    <div class="metric-icon">
                        <i class="fa fa-home"></i>
                    </div>
                    <div class="metric-label">🏘️ Tổng số căn hộ TĐC còn trống</div>
                    <div class="metric-value">10,571</div>
                </div>

                <div class="metric-card orange">
                    <div class="metric-icon">
                        <i class="fa fa-key"></i>
                    </div>
                    <div class="metric-label">🧩 Số căn hộ đã ban hành QĐ bố trí TĐC</div>
                    <div class="metric-value">1,276</div>
                </div>

                <div class="metric-card red">
                    <div class="metric-icon">
                        <i class="fa fa-key"></i>
                    </div>
                    <div class="metric-label">🧩 Tổng nhu cầu TĐC dự kiến</div>
                    <div class="metric-value">4,678</div>
                </div>
            </div>
            <div class="search-filters">
                <input type="text" placeholder="Tìm kiếm chung cư...">
                <select>
                    <option>Tất cả phường</option>
                    <option>Phường Tân Sơn Hòa</option>
                    <option>Phường Bình Trưng</option>
                    <option>Xã Hưng Long</option>
                    <option>Xã Tân Nhựt</option>
                    <option>Phường Gò Vấp</option>
                    <option>Phường Hạnh Thông</option>
                    <option>Xã Vĩnh Lộc</option>
                </select>
                <select>
                    <option>Tất cả tình trạng</option>
                    <option>Còn trống</option>
                    <option>Đã bố trí</option>
                    <option>Đang chờ xác nhận</option>
                </select>
                <button class="btn-action"><i class="fa fa-search"></i> Lọc</button>
            </div>

            <div class="table-responsive" style="margin-top: 20px;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Tên chung cư</th>
                            <th>Địa chỉ</th>
                            <th>Tổng số căn</th>
                            <th>Còn trống</th>
                            <th>Tình trạng</th>
                            <th>Năm bàn giao</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Chung cư A</strong></td>
                            <td>Phường Thới Hòa, Quận Tân Phú</td>
                            <td>120</td>
                            <td>8</td>
                            <td><span class="status-badge occupied">Đã bố trí</span></td>
                            <td>2022</td>
                        </tr>
                        <tr>
                            <td><strong>Chung cư B</strong></td>
                            <td>Phường An Phú, TP. Thủ Đức</td>
                            <td>150</td>
                            <td>42</td>
                            <td><span class="status-badge empty">Còn trống</span></td>
                            <td>2023</td>
                        </tr>
                        <tr>
                            <td><strong>Chung cư C</strong></td>
                            <td>Phường Vĩnh Tân, Quận Tân Bình</td>
                            <td>200</td>
                            <td>15</td>
                            <td><span class="status-badge occupied">Đã bố trí</span></td>
                            <td>2023</td>
                        </tr>
                        <tr>
                            <td><strong>Chung cư D</strong></td>
                            <td>Xã Phước Hòa, Huyện Củ Chi</td>
                            <td>180</td>
                            <td>35</td>
                            <td><span class="status-badge pending">Đang chờ xác nhận</span></td>
                            <td>2024</td>
                        </tr>
                        <tr>
                            <td><strong>Chung cư E</strong></td>
                            <td>Phường 12, Quận Gò Vấp</td>
                            <td>90</td>
                            <td>0</td>
                            <td><span class="status-badge occupied">Đã bố trí</span></td>
                            <td>2021</td>
                        </tr>
                        <tr>
                            <td><strong>Chung cư F</strong></td>
                            <td>Phường Tân Tạo, Quận Bình Tân</td>
                            <td>300</td>
                            <td>120</td>
                            <td><span class="status-badge empty">Còn trống</span></td>
                            <td>2025</td>
                        </tr>
                        <tr>
                            <td><strong>Chung cư G</strong></td>
                            <td>Xã Bình Hưng, Huyện Bình Chánh</td>
                            <td>160</td>
                            <td>10</td>
                            <td><span class="status-badge pending">Đang chờ xác nhận</span></td>
                            <td>2024</td>
                        </tr>
                        <tr>
                            <td><strong>Chung cư H</strong></td>
                            <td>Phường Linh Trung, TP. Thủ Đức</td>
                            <td>220</td>
                            <td>55</td>
                            <td><span class="status-badge empty">Còn trống</span></td>
                            <td>2023</td>
                        </tr>
                        <tr>
                            <td><strong>Chung cư I</strong></td>
                            <td>Phường 5, Quận 8</td>
                            <td>110</td>
                            <td>2</td>
                            <td><span class="status-badge occupied">Đã bố trí</span></td>
                            <td>2020</td>
                        </tr>
                        <tr>
                            <td><strong>Chung cư J</strong></td>
                            <td>Phường Tân Phong, Quận 7</td>
                            <td>250</td>
                            <td>80</td>
                            <td><span class="status-badge empty">Còn trống</span></td>
                            <td>2024</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-3">
                <nav aria-label="Page navigation">
                    <ul class="pagination">
                        <li class="page-item disabled"><a class="page-link" href="#"><i class="fa fa-angle-left"></i></a></li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item"><a class="page-link" href="#"><i class="fa fa-angle-right"></i></a></li>
                    </ul>
                </nav>
            </div>
        </div>

    <!-- Tab 2: Quản lý Nền đất -->
        <div class="tab-pane fade" id="tab-land" role="tabpanel" aria-labelledby="tab-land-tab" tabindex="0">
            <h4>🧱 Quản lý Nền đất</h4>

            <div class="metrics-grid mt-3">

                <div class="metric-card">
                    <div class="metric-icon">
                        <i class="fa fa-square"></i>
                    </div>
                    <div class="metric-label">🏗️ Nền đất TĐC</div>
                    <div class="metric-value">2,928</div>
                </div>

                <div class="metric-card green">
                    <div class="metric-icon">
                        <i class="fa fa-square"></i>
                    </div>
                    <div class="metric-label">🧾 Tổng số nền đất TĐC còn trống</div>
                    <div class="metric-value">1,120</div>
                </div>

                <div class="metric-card orange">
                    <div class="metric-icon">
                        <i class="fa fa-square"></i>
                    </div>
                    <div class="metric-label">🧾 Số nền đất đã ban hành QĐ bố trí TĐC</div>
                    <div class="metric-value">598</div>
                </div>

                <div class="metric-card red">
                    <div class="metric-icon">
                        <i class="fa fa-square"></i>
                    </div>
                    <div class="metric-label">🧩 Tổng nhu cầu TĐC dự kiến</div>
                    <div class="metric-value">1,652</div>
                </div>
            </div>

            <div class="search-filters">
                <input type="text" placeholder="Tìm kiếm nền đất...">
                <select>
                    <option>Tất cả dự án</option>
                    <option>Dự án A</option>
                    <option>Dự án B</option>
                </select>
                <select>
                    <option>Tất cả phường</option>
                    <option>Phường Tân Sơn Hòa</option>
                    <option>Phường Bình Trưng</option>
                    <option>Xã Hưng Long</option>
                    <option>Xã Tân Nhựt</option>
                    <option>Phường Gò Vấp</option>
                    <option>Phường Hạnh Thông</option>
                    <option>Xã Vĩnh Lộc</option>
                </select>
                <button class="btn-action"><i class="fa fa-download"></i> Xuất báo cáo</button>
            </div>

            <div class="table-responsive" style="margin-top: 20px;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Mã nền</th>
                            <th>Dự án</th>
                            <th>Phường / Xã</th>
                            <th>Diện tích (m²)</th>
                            <th>Tọa độ GPS</th>
                            <th>Tình trạng pháp lý</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>NĐ-001</strong></td>
                            <td>Khu TĐC Vĩnh Lộc B</td>
                            <td>Phường Sài Gòn</td>
                            <td>54.5</td>
                            <td>10.7769, 106.7009</td>
                            <td><span class="status-badge approved">Hợp lệ</span></td>
                            <td>
                                <button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>NĐ-002</strong></td>
                            <td>Khu TĐC Nam Rạch Chiếc</td>
                            <td>Phường Bình Thới</td>
                            <td>60.0</td>
                            <td>10.8035, 106.7789</td>
                            <td><span class="status-badge approved">Hợp lệ</span></td>
                            <td>
                                <button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>NĐ-003</strong></td>
                            <td>Khu TĐC Vĩnh Lộc B</td>
                            <td>Phường Tân Phú</td>
                            <td>48.0</td>
                            <td>10.7834, 106.6544</td>
                            <td><span class="status-badge empty">Chờ thẩm định</span></td>
                            <td>
                                <button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>NĐ-004</strong></td>
                            <td>Khu TĐC Long Bửu</td>
                            <td>Phường Long Bình</td>
                            <td>80.0</td>
                            <td>10.8534, 106.8144</td>
                            <td><span class="status-badge approved">Hợp lệ</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button></td>
                        </tr>
                        <tr>
                            <td><strong>NĐ-005</strong></td>
                            <td>Khu TĐC Tân Tạo</td>
                            <td>Phường Tân Tạo</td>
                            <td>55.0</td>
                            <td>10.7634, 106.5844</td>
                            <td><span class="status-badge pending">Đang xử lý</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button></td>
                        </tr>
                        <tr>
                            <td><strong>NĐ-006</strong></td>
                            <td>Khu TĐC Hiệp Phước</td>
                            <td>Xã Hiệp Phước</td>
                            <td>100.0</td>
                            <td>10.6534, 106.7244</td>
                            <td><span class="status-badge approved">Hợp lệ</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button></td>
                        </tr>
                        <tr>
                            <td><strong>NĐ-007</strong></td>
                            <td>Khu TĐC Vĩnh Lộc B</td>
                            <td>Xã Vĩnh Lộc B</td>
                            <td>62.5</td>
                            <td>10.7934, 106.5944</td>
                            <td><span class="status-badge empty">Chờ thẩm định</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button></td>
                        </tr>
                        <tr>
                            <td><strong>NĐ-008</strong></td>
                            <td>Khu TĐC An Phú</td>
                            <td>Phường An Phú</td>
                            <td>75.0</td>
                            <td>10.8034, 106.7444</td>
                            <td><span class="status-badge approved">Hợp lệ</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button></td>
                        </tr>
                        <tr>
                            <td><strong>NĐ-009</strong></td>
                            <td>Khu TĐC Bình Khánh</td>
                            <td>Phường Bình Khánh</td>
                            <td>90.0</td>
                            <td>10.7834, 106.7144</td>
                            <td><span class="status-badge approved">Hợp lệ</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button></td>
                        </tr>
                        <tr>
                            <td><strong>NĐ-010</strong></td>
                            <td>Khu TĐC Cát Lái</td>
                            <td>Phường Cát Lái</td>
                            <td>120.0</td>
                            <td>10.7734, 106.7844</td>
                            <td><span class="status-badge pending">Đang xử lý</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-3">
                <nav aria-label="Page navigation">
                    <ul class="pagination">
                        <li class="page-item disabled"><a class="page-link" href="#"><i class="fa fa-angle-left"></i></a></li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item"><a class="page-link" href="#"><i class="fa fa-angle-right"></i></a></li>
                    </ul>
                </nav>
            </div>

            <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 8px;">
                <strong>Quỹ nền đất còn trống toàn thành phố:</strong>
                <ul style="margin: 10px 0 0 20px; color: #666; font-size: 13px;">
                    <li>Phường Bình Thới: 125 nền | Phường Tân Phú: 187 nền | Xã Long Hải: 98 nền</li>
                    <li>Phường Tân Bình: 256 nền | Phường Tân Phú: 189 nền | Phường Gò Vấp: 167 nền</li>
                    <li><strong>Tổng cộng: 1,022 nền đất còn trống</strong></li>
                </ul>
            </div>
        </div>

    <!-- Tab 3: Quản lý Dự án Đầu tư công -->
        <div class="tab-pane fade" id="tab-projects" role="tabpanel" aria-labelledby="tab-projects-tab" tabindex="0">
            <h4>🏗️ Quản lý Dự án Đầu tư công</h4>

            <div class="metrics-grid mt-3">
                <div class="metric-card ">
                    <div class="metric-icon">
                        <i class="fa fa-square"></i>
                    </div>
                    <div class="metric-label">🧩 Tổng số các dự án</div>
                    <div class="metric-value">1,652</div>
                </div>

                <div class="metric-card green">
                    <div class="metric-icon">
                        <i class="fa fa-chart-line"></i>
                    </div>
                    <div class="metric-label">📈 Tiến độ giải ngân năm 2025</div>
                    <div class="metric-value">1,245 (87%)</div>
                </div>

                <div class="metric-card orange">
                    <div class="metric-icon">
                        <i class="fa fa-star"></i>
                    </div>
                    <div class="metric-label">🧾 Số dự án Trọng điểm</div>
                    <div class="metric-value">182 (9%)</div>
                </div>

                <div class="metric-card red">
                    <div class="metric-icon">
                        <i class="fa fa-exclamation"></i>
                    </div>
                    <div class="metric-label">🧾 Số dự án Cấp bách</div>
                    <div class="metric-value">48 (4%)</div>
                </div>
            </div>

            <div class="search-filters">
                <input type="text" placeholder="Tìm kiếm dự án..." style="min-width: 250px;">
                <button class="btn-action">
                    <i class="fa fa-star"></i> Dự án Trọng điểm
                </button>
                <button class="btn-action secondary">
                    <i class="fa fa-exclamation"></i> Dự án Cấp bách
                </button>
                <button class="btn-action secondary">
                    <i class="fa fa-list"></i> Tất cả dự án
                </button>
            </div>

            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Tên dự án</th>
                            <th>Chủ đầu tư</th>
                            <th>Phường / Xã</th>
                            <th>Số hộ ảnh hưởng</th>
                            <th>Tiến độ</th>
                            <th>Trạng thái</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Dự án Metro Tuyến 1</strong></td>
                            <td>UBND TP.HCM</td>
                            <td>P. An Phú, P. Chợ Lớn, P. Bình Thới</td>
                            <td>2,450</td>
                            <td>
                                <div style="width: 100px; background: #eee; border-radius: 4px; overflow: hidden; height: 6px;">
                                    <div style="width: 78%; background: #4CAF50; height: 100%;"></div>
                                </div>
                                <small>78%</small>
                            </td>
                            <td><span class="status-badge occupied">Đang thực hiện</span></td>
                            <td>
                                <button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Chi tiết</button>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Dự án cầu Ba Son</strong></td>
                            <td>Sở Giao thông - Vận tải</td>
                            <td>P. An Khánh</td>
                            <td>1,850</td>
                            <td>
                                <div style="width: 100px; background: #eee; border-radius: 4px; overflow: hidden; height: 6px;">
                                    <div style="width: 45%; background: #FFC107; height: 100%;"></div>
                                </div>
                                <small>45%</small>
                            </td>
                            <td><span class="status-badge pending">Bồi thường TĐC</span></td>
                            <td>
                                <button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Chi tiết</button>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Dự án Khai Hoàn Hạng Giai</strong></td>
                            <td>Sở Xây dựng</td>
                            <td>P.Tân Bình</td>
                            <td>920</td>
                            <td>
                                <div style="width: 100px; background: #eee; border-radius: 4px; overflow: hidden; height: 6px;">
                                    <div style="width: 92%; background: #4CAF50; height: 100%;"></div>
                                </div>
                                <small>92%</small>
                            </td>
                            <td><span class="status-badge approved">Hoàn tất</span></td>
                            <td>
                                <button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Chi tiết</button>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Mở rộng Quốc lộ 50</strong></td>
                            <td>Ban QLDA ĐTXD CTGT</td>
                            <td>H. Bình Chánh</td>
                            <td>750</td>
                            <td>
                                <div style="width: 100px; background: #eee; border-radius: 4px; overflow: hidden; height: 6px;">
                                    <div style="width: 60%; background: #FFC107; height: 100%;"></div>
                                </div>
                                <small>60%</small>
                            </td>
                            <td><span class="status-badge pending">Đang thi công</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Chi tiết</button></td>
                        </tr>
                        <tr>
                            <td><strong>Nút giao An Phú</strong></td>
                            <td>Sở Giao thông - Vận tải</td>
                            <td>TP. Thủ Đức</td>
                            <td>1,200</td>
                            <td>
                                <div style="width: 100px; background: #eee; border-radius: 4px; overflow: hidden; height: 6px;">
                                    <div style="width: 30%; background: #f44336; height: 100%;"></div>
                                </div>
                                <small>30%</small>
                            </td>
                            <td><span class="status-badge occupied">GPMB</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Chi tiết</button></td>
                        </tr>
                        <tr>
                            <td><strong>Vành đai 3 TP.HCM</strong></td>
                            <td>UBND TP.HCM</td>
                            <td>TP. Thủ Đức, Củ Chi, Hóc Môn, Bình Chánh</td>
                            <td>3,500</td>
                            <td>
                                <div style="width: 100px; background: #eee; border-radius: 4px; overflow: hidden; height: 6px;">
                                    <div style="width: 25%; background: #f44336; height: 100%;"></div>
                                </div>
                                <small>25%</small>
                            </td>
                            <td><span class="status-badge occupied">Khởi công</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Chi tiết</button></td>
                        </tr>
                        <tr>
                            <td><strong>Cải tạo rạch Xuyên Tâm</strong></td>
                            <td>Ban QLDA ĐTXD Hạ tầng đô thị</td>
                            <td>Q. Bình Thạnh, Q. Gò Vấp</td>
                            <td>2,100</td>
                            <td>
                                <div style="width: 100px; background: #eee; border-radius: 4px; overflow: hidden; height: 6px;">
                                    <div style="width: 15%; background: #f44336; height: 100%;"></div>
                                </div>
                                <small>15%</small>
                            </td>
                            <td><span class="status-badge pending">Chuẩn bị đầu tư</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Chi tiết</button></td>
                        </tr>
                        <tr>
                            <td><strong>Cầu Thủ Thiêm 4</strong></td>
                            <td>Sở Giao thông - Vận tải</td>
                            <td>Q.7, TP. Thủ Đức</td>
                            <td>300</td>
                            <td>
                                <div style="width: 100px; background: #eee; border-radius: 4px; overflow: hidden; height: 6px;">
                                    <div style="width: 10%; background: #f44336; height: 100%;"></div>
                                </div>
                                <small>10%</small>
                            </td>
                            <td><span class="status-badge pending">Lập dự án</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Chi tiết</button></td>
                        </tr>
                        <tr>
                            <td><strong>Mở rộng đường Tân Kỳ Tân Quý</strong></td>
                            <td>Ban QLDA ĐTXD CTGT</td>
                            <td>Q. Bình Tân</td>
                            <td>450</td>
                            <td>
                                <div style="width: 100px; background: #eee; border-radius: 4px; overflow: hidden; height: 6px;">
                                    <div style="width: 85%; background: #4CAF50; height: 100%;"></div>
                                </div>
                                <small>85%</small>
                            </td>
                            <td><span class="status-badge occupied">Sắp hoàn thành</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Chi tiết</button></td>
                        </tr>
                        <tr>
                            <td><strong>Khu công nghệ cao giai đoạn 2</strong></td>
                            <td>Ban Quản lý KCNC</td>
                            <td>TP. Thủ Đức</td>
                            <td>600</td>
                            <td>
                                <div style="width: 100px; background: #eee; border-radius: 4px; overflow: hidden; height: 6px;">
                                    <div style="width: 50%; background: #FFC107; height: 100%;"></div>
                                </div>
                                <small>50%</small>
                            </td>
                            <td><span class="status-badge pending">GPMB</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Chi tiết</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-3">
                <nav aria-label="Page navigation">
                    <ul class="pagination">
                        <li class="page-item disabled"><a class="page-link" href="#"><i class="fa fa-angle-left"></i></a></li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item"><a class="page-link" href="#"><i class="fa fa-angle-right"></i></a></li>
                    </ul>
                </nav>
            </div>
        </div>

    <!-- Tab 4: Quản lý Đăng ký & Xử lý -->
        <div class="tab-pane fade" id="tab-registration" role="tabpanel" aria-labelledby="tab-registration-tab" tabindex="0">
            <h4>🧾 Quản lý Đăng ký & Quy trình xử lý</h4>

            <div class="metrics-grid mt-3">

                <div class="metric-card">
                    <div class="metric-icon">
                        <i class="fa fa-square"></i>
                    </div>
                    <div class="metric-label">🧩 Tổng số Hồ sơ đăng ký</div>
                    <div class="metric-value">1,652</div>
                </div>

                <div class="metric-card green">
                    <div class="metric-icon">
                        <i class="fa fa-chart-line"></i>
                    </div>
                    <div class="metric-label">🧾 Số Hồ sơ Đã phê duyệt</div>
                    <div class="metric-value">1,234 (77%)</div>
                </div>

                <div class="metric-card orange">
                    <div class="metric-icon">
                        <i class="fa fa-exclamation"></i>
                    </div>
                    <div class="metric-label">🧾 Số Hồ sơ đang xử lý</div>
                    <div class="metric-value">248 (18%)</div>
                </div>

                <div class="metric-card red">
                    <div class="metric-icon">
                        <i class="fa fa-file"></i>
                    </div>
                    <div class="metric-label">🧾 Số Hồ sơ từ chối/ thiếu giấy tờ</div>
                    <div class="metric-value">34 (5%)</div>
                </div>
            </div>

            <div class="search-filters">
                <input type="text" placeholder="Tìm kiếm hồ sơ (Tên, CCCD)...">
                <select>
                    <option>Đã phê duyệt</option>
                    <option>Đang xử lý</option>
                    <option>Thiếu giấy tờ</option>
                    <option>Từ chối</option>
                </select>
                <button class="btn-action"><i class="fa fa-filter"></i> Lọc</button>
            </div>

            <div class="table-responsive" style="margin-top: 20px;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Họ tên</th>
                            <th>CCCD</th>
                            <th>Địa chỉ cũ</th>
                            <th>Diện tích (m²)</th>
                            <th>Dự án</th>
                            <th>Trạng thái xử lý</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Nguyễn Văn A</strong></td>
                            <td>123456789</td>
                            <td>Q.1, TP.HCM</td>
                            <td>45</td>
                            <td>Dự án Metro</td>
                            <td><span class="status-badge approved">Đã phê duyệt</span></td>
                            <td>
                                <button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Trần Thị B</strong></td>
                            <td>987654321</td>
                            <td>Q.2, TP.HCM</td>
                            <td>52</td>
                            <td>Dự án Cầu 2</td>
                            <td><span class="status-badge pending">Đang xử lý</span></td>
                            <td>
                                <button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Lê Văn C</strong></td>
                            <td>456789123</td>
                            <td>Q.3, TP.HCM</td>
                            <td>38</td>
                            <td>Dự án Metro</td>
                            <td><span class="status-badge empty">Thiếu giấy tờ</span></td>
                            <td>
                                <button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Phạm Thị D</strong></td>
                            <td>079123456789</td>
                            <td>Q.4, TP.HCM</td>
                            <td>60</td>
                            <td>Cầu Thủ Thiêm 4</td>
                            <td><span class="status-badge approved">Đã phê duyệt</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button></td>
                        </tr>
                        <tr>
                            <td><strong>Hoàng Văn E</strong></td>
                            <td>079987654321</td>
                            <td>Q. Bình Thạnh</td>
                            <td>42</td>
                            <td>Rạch Xuyên Tâm</td>
                            <td><span class="status-badge pending">Đang xử lý</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button></td>
                        </tr>
                        <tr>
                            <td><strong>Vũ Thị F</strong></td>
                            <td>079456123789</td>
                            <td>TP. Thủ Đức</td>
                            <td>100</td>
                            <td>Vành đai 3</td>
                            <td><span class="status-badge approved">Đã phê duyệt</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button></td>
                        </tr>
                        <tr>
                            <td><strong>Đặng Văn G</strong></td>
                            <td>079321654987</td>
                            <td>H. Bình Chánh</td>
                            <td>85</td>
                            <td>QL 50</td>
                            <td><span class="status-badge empty">Từ chối</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button></td>
                        </tr>
                        <tr>
                            <td><strong>Bùi Thị H</strong></td>
                            <td>079159753456</td>
                            <td>Q. Gò Vấp</td>
                            <td>55</td>
                            <td>Rạch Xuyên Tâm</td>
                            <td><span class="status-badge pending">Đang xử lý</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button></td>
                        </tr>
                        <tr>
                            <td><strong>Ngô Văn I</strong></td>
                            <td>079357159258</td>
                            <td>Q.12</td>
                            <td>70</td>
                            <td>Metro Tuyến 2</td>
                            <td><span class="status-badge approved">Đã phê duyệt</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button></td>
                        </tr>
                        <tr>
                            <td><strong>Lý Thị K</strong></td>
                            <td>079258369147</td>
                            <td>Q. Tân Bình</td>
                            <td>48</td>
                            <td>Mở rộng sân bay</td>
                            <td><span class="status-badge empty">Thiếu giấy tờ</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-3">
                <nav aria-label="Page navigation">
                    <ul class="pagination">
                        <li class="page-item disabled"><a class="page-link" href="#"><i class="fa fa-angle-left"></i></a></li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item"><a class="page-link" href="#"><i class="fa fa-angle-right"></i></a></li>
                    </ul>
                </nav>
            </div>

            <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 8px;">
                <strong>Tóm tắt trạng thái xử lý hồ sơ:</strong>
                <div style="margin: 10px 0; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 10px;">
                    <div style="padding: 10px; background: white; border-radius: 6px; border-left: 4px solid #4CAF50;">
                        <div style="font-size: 13px; color: #666;">Đã phê duyệt</div>
                        <div style="font-size: 20px; font-weight: 600; color: #4CAF50;">1,200</div>
                    </div>
                    <div style="padding: 10px; background: white; border-radius: 6px; border-left: 4px solid #FFC107;">
                        <div style="font-size: 13px; color: #666;">Đang xử lý</div>
                        <div style="font-size: 20px; font-weight: 600; color: #FFC107;">182</div>
                    </div>
                    <div style="padding: 10px; background: white; border-radius: 6px; border-left: 4px solid #f44336;">
                        <div style="font-size: 13px; color: #666;">Thiếu giấy tờ</div>
                        <div style="font-size: 20px; font-weight: 600; color: #f44336;">85</div>
                    </div>
                    <div style="padding: 10px; background: white; border-radius: 6px; border-left: 4px solid #9c27b0;">
                        <div style="font-size: 13px; color: #666;">Từ chối</div>
                        <div style="font-size: 20px; font-weight: 600; color: #9c27b0;">45</div>
                    </div>
                </div>
            </div>
        </div>

    <!-- Tab 5: Quy trình đăng ký cho công dân -->
        <div class="tab-pane fade" id="tab-process" role="tabpanel" aria-labelledby="tab-process-tab" tabindex="0">
            <h4>🧭 Quy trình Đăng ký Nhà Tái Định Cư (Cho Công dân)</h4>
            
            <div class="process-steps">
                <div class="process-step">
                    <div class="step-number">1</div>
                    <div class="step-title">Kiểm tra Điều kiện</div>
                    <div class="step-desc">Xác minh điều kiện tham gia TĐC</div>
                </div>
                <div class="process-step">
                    <div class="step-number">2</div>
                    <div class="step-title">Nhập Thông tin</div>
                    <div class="step-desc">Cập nhật hồ sơ và tài liệu</div>
                </div>
                <div class="process-step">
                    <div class="step-number">3</div>
                    <div class="step-title">Chọn Khu vực</div>
                    <div class="step-desc">Lựa chọn khu vực mong muốn</div>
                </div>
                <div class="process-step">
                    <div class="step-number">4</div>
                    <div class="step-title">Gợi ý Căn hộ</div>
                    <div class="step-desc">Hệ thống đề xuất căn hộ phù hợp</div>
                </div>
                <div class="process-step">
                    <div class="step-number">5</div>
                    <div class="step-title">Nộp Phiếu</div>
                    <div class="step-desc">Đăng ký chính thức hồ sơ</div>
                </div>
                <div class="process-step">
                    <div class="step-number">6</div>
                    <div class="step-title">Nhận Kết quả</div>
                    <div class="step-desc">Theo dõi và nhận thông báo</div>
                </div>
            </div>

            <div style="margin: 30px 0; padding: 20px; background: #e3f2fd; border-radius: 8px; border-left: 4px solid #2a5298;">
                <h5 style="margin-top: 0;">Hướng dẫn Chi tiết</h5>
                <ol style="margin: 0; padding-left: 20px; color: #333; font-size: 13px;">
                    <li><strong>Bước 1:</strong> Kiểm tra xem bạn có đủ điều kiện để đăng ký nhà TĐC không (là cư dân bị ảnh hưởng bởi dự án đầu tư công)</li>
                    <li><strong>Bước 2:</strong> Nhập thông tin cá nhân, thông tin căn hộ cũ (diện tích, địa chỉ, pháp lý)</li>
                    <li><strong>Bước 3:</strong> Chọn khu vực mong muốn bố trí căn hộ tái định cư</li>
                    <li><strong>Bước 4:</strong> Hệ thống sẽ gợi ý các căn hộ phù hợp dựa trên diện tích và khu vực</li>
                    <li><strong>Bước 5:</strong> Kiểm tra và nộp phiếu đăng ký chính thức</li>
                    <li><strong>Bước 6:</strong> Nhận phản hồi tự động qua email/SMS và theo dõi tiến độ xử lý</li>
                </ol>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px;">
                <div style="padding: 15px; background: #f8f9fa; border-radius: 8px;">
                    <h6 style="margin-top: 0; color: #2a5298;">📋 Các Giấy tờ Cần Thiết</h6>
                    <ul style="margin: 10px 0 0 0; padding-left: 20px; font-size: 13px;">
                        <li>Chứng minh nhân dân / Căn cước công dân</li>
                        <li>Hợp đồng căn hộ cũ hoặc Giấy chứng nhận quyền sử dụng đất</li>
                        <li>Sổ hộ khẩu hoặc Giấy xác nhận thường trú</li>
                        <li>Biên bản quy hoạch, bản vẽ thiết kế</li>
                    </ul>
                </div>
                <div style="padding: 15px; background: #f8f9fa; border-radius: 8px;">
                    <h6 style="margin-top: 0; color: #2a5298;">⏱️ Thời Gian Xử Lý</h6>
                    <ul style="margin: 10px 0 0 0; padding-left: 20px; font-size: 13px;">
                        <li>Kiểm tra hồ sơ: 5-7 ngày</li>
                        <li>Phê duyệt: 10-15 ngày</li>
                        <li>Cấp ID nhận căn hộ: 3-5 ngày</li>
                        <li>Bàn giao căn hộ: Thực hiện theo lịch trình dự án</li>
                    </ul>
                </div>
                <div style="padding: 15px; background: #f8f9fa; border-radius: 8px;">
                    <h6 style="margin-top: 0; color: #2a5298;">❓ Hỗ Trợ Liên Hệ</h6>
                    <ul style="margin: 10px 0 0 0; padding-left: 20px; font-size: 13px;">
                        <li>📞 Hotline: 1900.xxxx</li>
                        <li>📧 Email: support@quanlytdc.hcm.gov.vn</li>
                        <li>🏢 Trụ sở: UBND TP.HCM</li>
                        <li>⏰ Giờ làm việc: 8:00 - 17:00 (Thứ 2 - 6)</li>
                    </ul>
                </div>
            </div>

            <div style="margin-top: 20px; text-align: center;">
                <button class="btn-action" style="padding: 12px 30px; font-size: 14px;">
                    <i class="fa fa-plus"></i> Bắt đầu Đăng ký
                </button>
            </div>
        </div>
    </div>
</div>

<div  id="thongke-data" class="sub-tab-content block block-rounded">
    <div class="block-content tab-content pb-3">
        <h4>📊 Báo cáo & Thống kê</h4>

        <div class="row py-3">
            <div class="col-xl-9 col-md-9 col-sm-12 d-flex align-items-center">
                <select class="form-select me-2" style="width: auto;">
                    <option value="2025">Năm 2025</option>
                    <option value="2024">Năm 2024</option>
                    <option value="2023">Năm 2023</option>
                </select>
                <button class="btn-action m-0"><i class="fa fa-search"></i> Tìm</button>
            </div>

            <div class="col-xl-3 col-md-3 col-sm-12 text-right">
                <button class="btn-action"><i class="fa fa-download"></i> Export Excel</button>
                <button class="btn-action"><i class="fa fa-envelope"></i> Gửi Email</button>
            </div>
        </div>
        <div class="mb-4">
            <h5 class="mb-3">📑 Các báo cáo bắt buộc</h5>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 15px;">
                <!-- Report 1 -->
                <a href="#" class="report-card text-decoration-none">
                    <div class="report-icon"><i class="fa fa-tasks"></i></div>
                    <div class="report-title">Báo cáo tiến độ TĐC theo dự án / phường</div>
                </a>
                <!-- Report 2 -->
                <a href="#" class="report-card text-decoration-none">
                    <div class="report-icon"><i class="fa fa-home"></i></div>
                    <div class="report-title">Báo cáo tình hình sử dụng quỹ nhà đất công</div>
                </a>
                <!-- Report 3 -->
                <a href="#" class="report-card text-decoration-none">
                    <div class="report-icon"><i class="fa fa-comments"></i></div>
                    <div class="report-title">Báo cáo tình hình khiếu nại, kiến nghị của dân</div>
                </a>
                <!-- Report 4 -->
                <a href="#" class="report-card text-decoration-none">
                    <div class="report-icon"><i class="fa fa-check-circle"></i></div>
                    <div class="report-title">Báo cáo tỷ lệ hoàn thành bồi thường – TĐC – bàn giao đất</div>
                </a>
                <!-- Report 5 -->
                <a href="#" class="report-card text-decoration-none">
                    <div class="report-icon"><i class="fa fa-dollar-sign"></i></div>
                    <div class="report-title">Báo cáo thống kê tài chính (bồi thường – thu chi – giá trị tài sản)</div>
                </a>
            </div>
        </div>

        <hr>

        <h5 class="mb-3 mt-4">Biểu đồ trực quan</h5>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 20px;">
            <!-- Chart 1 -->
            <div style="background: white; padding: 15px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                <h5 style="margin: 0 0 15px 0;">Căn hộ còn trống theo tháng (2025)</h5>
                <div id="thongke-chart-1" class="chart-container"></div>
            </div>

            <!-- Chart 2 -->
            <div style="background: white; padding: 15px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                <h5 style="margin: 0 0 15px 0;">Tỷ lệ bố trí qua các năm</h5>
                <div id="thongke-chart-2" class="chart-container"></div>
            </div>

            <!-- Chart 3 -->
            <div style="background: white; padding: 15px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                <h5 style="margin: 0 0 15px 0;">Căn hộ TĐC theo địa bàn</h5>
                <div id="thongke-chart-3" class="chart-container"></div>
            </div>

            <!-- Chart 4 -->
            <div style="background: white; padding: 15px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                <h5 style="margin: 0 0 15px 0;">Tiến độ xử lý hồ sơ</h5>
                <div id="thongke-chart-4" class="chart-container"></div>
            </div>
        </div>
    </div>
</div>

<!-- GIS Map Section -->
 <div  id="bando-data" class="gis-section sub-tab-content block block-rounded">
    <h3><i class="fa fa-map"></i> Bản đồ GIS Tương Tác</h3>
    <p style="margin: 0 0 15px 0; color: #666; font-size: 13px;">
        Hiển thị vị trí các chung cư (🟢), nền đất (🟡), và dự án đầu tư công (🔴) trên toàn TP.HCM. Click vào từng điểm để xem chi tiết.
    </p>
    <div id="map-container">
        <?= $this->render('map'); ?>
    </div>
</div>