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

            <!-- Tab 1: Quản lý Chung cư / Căn hộ -->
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
            </div>

            <div class="row row-cols-1 row-cols-md-3 row-cols-xl-5 g-3 mt-1">
                <div class="col">
                    <a href="<?= Url::to(['/quanly/can-ho/index']) ?>" target="_blank" class="text-decoration-none h-100">
                        <div class="stat-card-modern stat-blue h-100">
                            <div class="stat-icon">
                                <i class="fa fa-home"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-label">Tổng số căn hộ</div>
                                <div class="stat-value"><?= number_format($countCanHo) ?></div>
                                <div class="stat-subtext mt-1 text-muted" style="font-size: 0.85rem; text-transform: none; font-weight: normal;">
                                    Đã đưa vào PA bồi thường: <span class="fw-bold text-dark"><?= number_format($countCanHoDaDuaVaoPaBt ?? 0) ?></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col">
                    <a href="#?" class="text-decoration-none h-100">
                        <div class="stat-card-modern stat-teal h-100" title="Đang tiếp nhận">
                            <div class="stat-icon">
                                <i class="fa fa-inbox"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-label">Đang tiếp nhận</div>
                                <div class="stat-value"><?= number_format($countCanHoDangTiepNhan ?? 0) ?></div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col">
                    <a href="<?= Url::to(['/quanly/can-ho/index', 'CanHoSearch[tiendo_id]' => 2]) ?>" target="_blank" class="text-decoration-none h-100">
                        <div class="stat-card-modern stat-blue h-100">
                            <div class="stat-icon">
                                <i class="fa fa-handshake"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-label">Đã bàn giao cho người dân</div>
                                <div class="stat-value"><?= number_format($countCanHoDaBanGiao) ?></div>
                                <div class="stat-subtext mt-1 text-muted" style="font-size: 0.85rem; text-transform: none; font-weight: normal;">
                                    Tạm cư: <span class="fw-bold text-primary"><?= number_format($countCanHoTamCu ?? 0) ?></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col">
                    <a href="<?= Url::to(['/quanly/can-ho/index', 'CanHoSearch[tiendo_id]' => [1,3,4]]) ?>" target="_blank" class="text-decoration-none h-100">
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

                <div class="col">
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
                        <a href="<?= Url::to(['/quanly/can-ho/index', 'CanHoSearch[tiendo_id]' => [1,4]]) ?>" target="_blank" class="text-decoration-none flex-fill">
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
            </div>

            <div class="row row-cols-1 row-cols-md-3 row-cols-xl-5 g-3 mt-1">
                <div class="col">
                    <a href="<?= Url::to(['/quanly/nen-dat/index']) ?>" target="_blank" class="text-decoration-none h-100">
                        <div class="stat-card-modern stat-indigo h-100">
                            <div class="stat-icon">
                                <i class="fa fa-vector-square"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-label">Tổng nền đất</div>
                                <div class="stat-value"><?= number_format($countNenDat) ?></div>
                                <div class="stat-subtext mt-1 text-muted" style="font-size: 0.85rem; text-transform: none; font-weight: normal;">
                                    Đã đưa vào PA bồi thường: <span class="fw-bold text-dark"><?= number_format($countNenDatDaDuaVaoPaBt ?? 0) ?></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col">
                    <a href="#?" class="text-decoration-none h-100">
                        <div class="stat-card-modern stat-teal h-100" title="Đang tiếp nhận">
                            <div class="stat-icon">
                                <i class="fa fa-inbox"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-label">Đang tiếp nhận</div>
                                <div class="stat-value"><?= number_format($countNenDatDangTiepNhan ?? 0) ?></div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col">
                    <a href="<?= Url::to(['/quanly/nen-dat/index', 'NenDatSearch[tiendo_id]' => 2]) ?>" target="_blank" class="text-decoration-none h-100">
                        <div class="stat-card-modern stat-indigo h-100">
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

                <div class="col">
                    <a href="<?= Url::to(['/quanly/nen-dat/index', 'NenDatSearch[tiendo_id]' => [1,3,4]]) ?>" target="_blank" class="text-decoration-none h-100">
                        <div class="stat-card-modern stat-orange h-100">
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

                <div class="col">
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
                        <a href="<?= Url::to(['/quanly/nen-dat/index', 'NenDatSearch[tiendo_id]' => [1,4]]) ?>" target="_blank" class="text-decoration-none flex-fill">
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
