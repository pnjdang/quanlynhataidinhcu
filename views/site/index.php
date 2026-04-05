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

EChartAsset::register($this);

$danhmuc = DanhmucServices::getDanhmuc();
$phuongXaList = ArrayHelper::map($danhmuc['phuongxa'], 'id', 'ten');

// Variables are passed from SiteController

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

<div  class=" block block-themed mt-3">
   <div class="block-header d-block">
      <h3 class="text-white m-0">Dashboard - Tổng quan</h3>
    </div>

    <div class="block-content tab-content pb-3 bg-light">

        <!-- Tab 1: Quản lý Chung cư / Căn hộ -->
        <div class="tab-pane fade show active" id="tab-apartments" role="tabpanel" aria-labelledby="tab-apartments-tab" tabindex="0">

        <h4 class="section-title-modern">Quản lý Chung cư / Căn hộ</h4>
<div class="row g-3 mt-3">

            <div class="col-md-12">
                <a href="<?= Url::to(['/quanly/chung-cu/index']) ?>" target="_blank" class="text-decoration-none h-100">
                    <div class="stat-card-modern stat-blue">
                        <div class="stat-icon">
                            <i class="fa fa-city"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-label">Tổng số chung cư</div>
                            <div class="stat-value"><?= number_format($countChungCu) ?></div>
                        </div>
                    </div>
                </a>
            </div>

                <div class="col-md-3">
                    <a href="<?= Url::to(['/quanly/can-ho/index']) ?>" target="_blank" class="text-decoration-none h-100">

                        <div class="stat-card-modern stat-blue h-100">
                        <div class="stat-icon">
                            <i class="fa fa-home"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-label">Tổng số căn hộ</div>
                            <div class="stat-value"><?= number_format($countCanHo) ?></div>
                        </div>
                    </div>
                    </a>
                </div>

                <div class="col-md-3">
                    <a href="<?= Url::to(['/quanly/can-ho/index', 'CanHoSearch[tiendo_id]' => 2]) ?>" target="_blank" class="text-decoration-none h-100">

                        <div class="stat-card-modern stat-blue h-100">
                        <div class="stat-icon">
                            <i class="fa fa-handshake"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-label">Đã bàn giao cho người dân</div>
                            <div class="stat-value"><?= number_format($countCanHoDaBanGiao) ?></div>
                        </div>
                    </div>
                    </a>
                </div>

                <div class="col-md-3">
                    <a href="<?= Url::to(['/quanly/can-ho/index', 'CanHoSearch[tiendo_id]' => 1]) ?>" target="_blank" class="text-decoration-none h-100">
                        <div class="stat-card-modern stat-orange h-100">
                        <div class="stat-icon">
                            <i class="fa fa-square"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-label">Tổng căn hộ trống</div>
                            <div class="stat-value"><?= number_format($countCanHoDaBoTri + $countCanHoChuaBoTri) ?></div>
                        </div>
                    </div>
                    </a>
                </div>

                <div class="col-md-3">
                    <div class="d-flex flex-column gap-3 h-100">
                        <a href="<?= Url::to(['/quanly/can-ho/index', 'CanHoSearch[tiendo_id]' => 3]) ?>" target="_blank" class="text-decoration-none flex-fill">
                            <div class="stat-card-modern stat-green flex-fill">
                            <div class="stat-icon" style="font-size: 1.2rem;">
                                <i class="fa fa-check-circle"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-label" style="font-size: 0.85rem;">Đã ban hành QĐ bố trí</div>
                                <div class="stat-value" style="font-size: 1.2rem;"><?= number_format($countCanHoDaBoTri) ?></div>
                            </div>
                        </div>
                        </a>
                        <a href="<?= Url::to(['/quanly/can-ho/index', 'CanHoSearch[tiendo_id]' => 1]) ?>" target="_blank" class="text-decoration-none flex-fill">
                            <div class="stat-card-modern stat-red flex-fill">
                            <div class="stat-icon" style="font-size: 1.2rem;">
                                <i class="fa fa-clock"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-label" style="font-size: 0.85rem;">Chưa ban hành QĐ bố trí</div>
                                <div class="stat-value" style="font-size: 1.2rem;"><?= number_format($countCanHoChuaBoTri) ?></div>
                            </div>
                        </div>
                        </a>
                    </div>
                </div>
            </div>


            <!-- Tab 2: Quản lý Nền đất -->
            <h4 class="section-title-modern">Quản lý Khu TĐC / Nền đất</h4>
            <div class="row g-3 mt-3">

                <div class="col-md-12">
                    <a href="<?= Url::to(['/quanly/khu-tdc/index']) ?>" target="_blank" class="text-decoration-none h-100">
                        <div class="stat-card-modern stat-blue">
                            <div class="stat-icon">
                                <i class="fa fa-map-marked-alt"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-label">Tổng số Khu TĐC</div>
                                <div class="stat-value"><?= number_format($countKhuTdc) ?></div>
                            </div>
                        </div>
                    </a>
                </div>


                <div class="col-md-3">
                    <a href="<?= Url::to(['/quanly/nen-dat/index']) ?>" target="_blank" class="text-decoration-none h-100">

                        <div class="stat-card-modern stat-indigo">
                        <div class="stat-icon">
                            <i class="fa fa-vector-square"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-label">Tổng nền đất</div>
                            <div class="stat-value"><?= number_format($countNenDat) ?></div>
                        </div>
                    </div>
                    </a>
                </div>

                <div class="col-md-3">
                    <a href="<?= Url::to(['/quanly/nen-dat/index', 'NenDatSearch[tiendo_id]' => 2]) ?>" target="_blank" class="text-decoration-none h-100">

                        <div class="stat-card-modern stat-indigo">
                        <div class="stat-icon">
                            <i class="fa fa fa-handshake"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-label">Đã bàn giao cho người dân</div>
                            <div class="stat-value"><?= number_format($countNenDatDaBanGiao) ?></div>
                        </div>
                    </div>
                    </a>
                </div>

                <div class="col-md-3">
                    <a href="<?= Url::to(['/quanly/nen-dat/index', 'NenDatSearch[tiendo_id]' => 1]) ?>" target="_blank" class="text-decoration-none h-100">

                        <div class="stat-card-modern stat-orange">
                        <div class="stat-icon">
                            <i class="fa fa-square"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-label">Tổng nền đất trống</div>
                            <div class="stat-value"><?= number_format($countNenDatDaBoTri + $countNenDatChuaBoTri) ?></div>
                        </div>
                    </div>
                    </a>
                </div>

                <div class="col-md-3">
                    <div class="d-flex flex-column gap-3 h-100">
                        <a href="<?= Url::to(['/quanly/nen-dat/index', 'NenDatSearch[tiendo_id]' => 3]) ?>" target="_blank" class="text-decoration-none flex-fill">
                            <div class="stat-card-modern stat-green flex-fill">
                                <div class="stat-icon" style="font-size: 1.2rem;">
                                    <i class="fa fa-file-signature"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="stat-label" style="font-size: 0.85rem;">Đã ban hành QĐ bố trí</div>
                                    <div class="stat-value" style="font-size: 1.2rem;"><?= number_format($countNenDatDaBoTri) ?></div>
                                </div>
                            </div>
                        </a>
                        <a href="<?= Url::to(['/quanly/nen-dat/index', 'NenDatSearch[tiendo_id]' => 1]) ?>" target="_blank" class="text-decoration-none flex-fill">
                            <div class="stat-card-modern stat-red flex-fill">
                                <div class="stat-icon" style="font-size: 1.2rem;">
                                    <i class="fa fa-exclamation-triangle"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="stat-label" style="font-size: 0.85rem;">Chưa ban hành QĐ bố trí</div>
                                    <div class="stat-value" style="font-size: 1.2rem;"><?= number_format($countNenDatChuaBoTri) ?></div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Tab 3: Quản lý Dự án Đầu tư công -->
            <h4 class="section-title-modern">Quản lý Dự án Đầu tư công</h4>
            <div class="row row-cols-1 row-cols-md-3 row-cols-xl-5 g-3 mt-3">

                <!-- General Info Row -->
                <div class="col">
                    <a href="<?= Url::to(['/quanly/duan-dtc/index']) ?>" target="_blank" class="text-decoration-none h-100">
                        <div class="stat-card-modern stat-blue">
                        <div class="stat-icon">
                            <i class="fa fa-building"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-label">Tổng số dự án đầu tư công</div>
                            <div class="stat-value"><?= number_format($countDuanDtc) ?></div>
                        </div>
                    </div>
                    </a>
                </div>

                <div class="col">
                    <a href="#?" class="text-decoration-none h-100">

                        <div class="stat-card-modern stat-purple">
                        <div class="stat-icon">
                            <i class="fa fa-users"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-label">Tổng số trường hợp bị ảnh hưởng</div>
                            <div class="stat-value"><?= number_format($sumSoHoAnhHuong) ?></div>
                        </div>
                    </div>
                    </a>
                </div>

                <!-- Needs Row -->
                <div class="col">
                    <a href="#?" class="text-decoration-none h-100">

                        <div class="stat-card-modern stat-indigo">
                        <div class="stat-icon">
                            <i class="fa fa-project-diagram"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-label">Tổng nhu cầu TĐC dự kiến</div>
                            <div class="stat-value"><?= number_format($sumNhuCauCanHo + $sumNhuCauNenDat) ?></div>
                        </div>
                    </div>
                    </a>
                </div>

                <div class="col">
                    <a href="#?" class="text-decoration-none h-100">

                        <div class="stat-card-modern stat-orange">
                        <div class="stat-icon">
                            <i class="fa fa-home"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-label">Nhu cầu căn hộ dự kiến</div>
                            <div class="stat-value"><?= number_format($sumNhuCauCanHo) ?></div>
                        </div>
                    </div>
                    </a>
                </div>

                <div class="col">
                    <a href="#?" class="text-decoration-none h-100">

                        <div class="stat-card-modern stat-green">
                        <div class="stat-icon">
                            <i class="fa fa-map-marked-alt"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-label">Nhu cầu nền đất dự kiến</div>
                            <div class="stat-value"><?= number_format($sumNhuCauNenDat) ?></div>
                        </div>
                    </div>
                    </a>
                </div>
            </div>

            <div class="row row-cols-1 row-cols-md-3 g-3 mt-3">
                <div class="col">
                    <a href="#?" class="text-decoration-none h-100">

                        <div class="stat-card-modern stat-yellow">
                        <div class="stat-icon">
                            <i class="fa fa-home"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-label">Nhu cầu căn hộ hiện hữu</div>
                            <div class="stat-value">0</div>
                        </div>
                    </div>
                    </a>
                </div>

                <div class="col">
                    <a href="#?" class="text-decoration-none h-100">

                        <div class="stat-card-modern stat-pink">
                        <div class="stat-icon">
                            <i class="fa fa-square"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-label">Nhu cầu nền đất hiện hữu</div>
                            <div class="stat-value">0</div>
                        </div>
                    </div>
                    </a>
                </div>

                <div class="col">
                    <a href="#?" class="text-decoration-none h-100">

                        <div class="stat-card-modern stat-teal" title="Số lượng dự án đầu tư công có ít nhất 1 phường xã đã chọn căn hộ hoặc nền đất cho đợt liên kết với dự án đầu tư công">
                        <div class="stat-icon">
                            <i class="fa fa-check-circle"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-label">Tổng dự án đầu tư công đã phân bổ</div>
                            <div class="stat-value"><?= number_format($countDuanDtcDaPhanBo) ?></div>
                        </div>
                    </div>
                    </a>
                </div>
            </div>

            <!-- Tab 4: Quản lý Đăng ký & Xử lý -->
            <h4 class="section-title-modern">Quản lý Đăng ký & Quy trình xử lý</h4>
            <div class="row g-3 mt-3">

                <div class="col-md-3">
                    <a href="#?" class="text-decoration-none h-100">
                        <div class="stat-card-modern stat-indigo">
                        <div class="stat-icon">
                            <i class="fa fa-folder-open"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-label">Tổng số Hồ sơ đăng ký</div>
                            <div class="stat-value"><?= number_format($countHoSoDangKy) ?></div>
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
                            <div class="stat-value"><?= number_format($countHoSoDaPheDuyet) ?></div>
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
                            <div class="stat-value"><?= number_format($countHoSoDangXuLy) ?></div>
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
                            <div class="stat-value"><?= number_format($countHoSoTuChoi) ?></div>
                        </div>
                    </div>
                    </a>
                </div>
            </div>

            <div id="map-container" class="mt-5" style="height: 700px; overflow: hidden;">
                <iframe src="https://tdc.hmcic.io.vn/" style="width: 100%; height: calc(100% + 52px); border: none; margin-top: -52px;" allowfullscreen></iframe>
            </div>
        </div>
    </div>
</div>