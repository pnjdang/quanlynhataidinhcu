<?php

use app\widgets\echarts\EChartAsset;

EChartAsset::register($this);
$this->registerJs(
    <<<JS
  $(document).ready(function () {     
    var chartDom = document.getElementById('chart-container');
    var myChart = echarts.init(chartDom);
    var chartDom2 = document.getElementById('chart-container2');
    var myChart2 = echarts.init(chartDom2);
    var option2;
    var language =  {
        "sEmptyTable": "Không có dữ liệu trong bảng",
        "sInfo": "Hiển thị từ _START_ đến _END_ của _TOTAL_ kết quả",
        "sInfoEmpty": "Hiển thị 0 kết quả",
        "sInfoFiltered": "(được lọc từ _MAX_ kết quả)",
        "sInfoPostFix": "",
        "sInfoThousands": ",",
        "sLengthMenu": "Hiển thị _MENU_ kết quả",
        "sLoadingRecords": "Đang tải...",
        "sProcessing": "Đang xử lý...",
        "sSearch": "Tìm kiếm",
        "sZeroRecords": "Không tìm thấy kết quả nào",
        "oPaginate": {
            "sFirst": "Đầu",
            "sLast": "Cuối",
            "sNext": "Trang tiếp",
            "sPrevious": "Trang trước"
        },
        "oAria": {
            "sSortAscending": ": Sắp xếp tăng dần",
            "sSortDescending": ": Sắp xếp giảm dần"
        }
    }
   option = {
        tooltip: {
            trigger: 'axis',
            axisPointer: {
                type: 'shadow'
            }
        },
        grid: {
            left: '3%',
            right: '4%',
            bottom: '3%',
            containLabel: true
        },
        xAxis: [
            {
                type: 'category',
                data: ['T1', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'T8', 'T9', 'T10', 'T11', 'T12'],
                axisTick: {
                    alignWithLabel: true
                }
            }
        ],
        yAxis: [
            {
                type: 'value'
            }
        ],
        series: [
            {
                name: 'Direct',
                type: 'bar',
                barWidth: '80%',
                data: [280, 270, 260, 240, 220, 200, 180, 160, 140, 120, 100, 80],
                itemStyle: {
                    color: 'green'
                }
            }
        ]
    };
    option && myChart.setOption(option);
    option2 = {
        tooltip: {
            trigger: 'axis'
        },
        legend: {
            bottom: 0,
            data: ['Đã cấp', 'Còn trống']
        },
        grid: {
            left: '3%',
            right: '4%',
            bottom: '10%',
            containLabel: true
        },
        xAxis: {
            type: 'category',
            boundaryGap: false,
            data: ['2020', '2021', '2022', '2023', '2024']
        },
        yAxis: {
            type: 'value'
        },
        series: [
            {
                name: 'Đã cấp',
                type: 'line',
                symbol: 'circle',
                data: [400, 500, 600, 700, 800],
                itemStyle: {
                    color: 'blue'
                },
                lineStyle: {
                    color: 'blue'
                }
            },
            {
                name: 'Còn trống',
                type: 'line',
                symbol: 'circle',
                data: [3200, 2800, 2400, 2000, 1600],
                itemStyle: {
                    color: 'green'
                },
                lineStyle: {
                    color: 'green'
                }
            }
        ]
    };
    option2 && myChart2.setOption(option2);
  });
JS
);
?>
<div class="content">
    <div class="row g-3">
        <div class="col-12 col-md-6 col-xl-3">
            <div class="block block-rounded h-100">
                <div class="block-content d-flex justify-content-between align-items-start">
                    <div>
                        <span class="fs-sm fw-bold">Tổng số chung cư TĐC</span>
                        <div class="fs-2 fw-bold">215</div>
                    </div>
                    <div class="text-muted">
                        <i class="fa fa-building"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <div class="block block-rounded h-100">
                <div class="block-content d-flex justify-content-between align-items-start">
                    <div>
                        <span class="fs-sm fw-bold">Căn hộ còn trống/Tổng số căn hộ TĐC</span>
                        <div class="fs-2 fw-bold">1,276/10,571</div>
                    </div>
                    <div class="text-muted">
                        <i class="fa fa-house"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="block block-rounded-dost h-100 mb-0">
                <div class="block-header p-2 d-flex flex-column justify-content-center align-items-center">
                    <div class="fw-semibold text-hcmc">
                        Tổng số chung cư TĐC
                    </div>
                    <div class="display-6 fw-bold mb-2 text-hcmc">
                        215
                    </div>
                </div>
                <div class="block-content p-2">

                    <div class="row mt-2">
                        <div class="col-6 col-right-bordered">
                            <a class="block text-center m-0"
                               href="/dashboard/nhiem-vu/danh-sach?loaivanban=TW&amp;tinhtrang=5">
                                <div class="block-content p-2 d-flex flex-column justify-content-center align-items-center">
                                    <div class="display-6 fw-bold mb-2" style="color: #4CAF50;">
                                        109
                                    </div>
                                    <div class="fw-semibold fs-sm"> Căn hộ</div>
                                </div>
                            </a>
                        </div>
                        <div class="col-6 col-right-bordered">
                            <a class="block text-center m-0"
                               href="/dashboard/nhiem-vu/danh-sach?loaivanban=TW&amp;tinhtrang=6">
                                <div class="block-content p-2 d-flex flex-column justify-content-center align-items-center">
                                    <div class="display-6 fw-bold mb-2" style="color: #FFC107;">
                                        26
                                    </div>
                                    <div class="fw-semibold fs-sm"> Còn trống</div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <div class="block block-rounded h-100">
                <div class="block-content d-flex justify-content-between align-items-start">
                    <div>
                        <span class="fs-sm fw-bold">Nền đất TĐC</span>
                        <div class="fs-2 fw-bold">2,928</div>
                    </div>
                    <div class="text-muted">
                        <i class="fa fa-table-cells"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Map -->
    <div class="row mt-3">
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 rounded-3">
                <h5 class="card-header bg-white fw-semibold border-0">
                    Bản đồ chung cư tái định cư
                </h5>
                <div class="card-body text-center p-0">
                    <?= $this->render('map'); ?>
                </div>
            </div>
        </div>

        <!-- Table Card -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center px-4 pt-4 pb-2">
                    <h5 class="mb-0 fw-semibold text-dark">
                        Thống kê chung cư tái định cư
                    </h5>
                    <span class="fw-bold text-primary fs-3">10</span>
                </div>

                <div class="card-body px-4 pt-0 pb-0">
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <thead style="border-bottom: 1px solid #f0f0f0;">
                            <tr class="text-muted small">
                                <th class="fw-semibold py-3">Chung cư</th>
                                <th class="fw-semibold py-3">Tổng số căn hộ</th>
                                <th class="fw-semibold py-3">Số căn hộ còn trống</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td class="py-3 fw-semibold">Chung cư A</td>
                                <td>120</td>
                                <td>20</td>
                            </tr>
                            <tr>
                                <td class="py-3 fw-semibold">Chung cư B</td>
                                <td>80</td>
                                <td>5</td>
                            </tr>
                            <tr>
                                <td class="py-3 fw-semibold">Chung cư C</td>
                                <td>150</td>
                                <td>30</td>
                            </tr>
                            <tr>
                                <td class="py-3 fw-semibold">Chung cư D</td>
                                <td>90</td>
                                <td>15</td>
                            </tr>
                            <tr>
                                <td class="py-3 fw-semibold">Chung cư E</td>
                                <td>200</td>
                                <td>50</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center align-items-center mt-3 pb-2">
                        <nav aria-label="Pagination">
                            <ul class="pagination mb-0">
                                <li class="page-item disabled">
                                    <a class="page-link border-0 text-muted bg-transparent px-3" href="#" tabindex="-1">
                                        <i class="fa fa-angle-left me-1"></i> Previous
                                    </a>
                                </li>
                                <li class="page-item active mx-1">
                                    <a class="page-link border-0 bg-light text-primary fw-semibold rounded-2 shadow-sm px-3 py-1" href="#">
                                        1
                                    </a>
                                </li>
                                <li class="page-item mx-1">
                                    <a class="page-link border-0 text-primary bg-transparent px-3 py-1" href="#">
                                        2
                                    </a>
                                </li>
                                <li class="page-item">
                                    <a class="page-link border-0 text-primary bg-transparent px-3" href="#">
                                        Next <i class="fa fa-angle-right ms-1"></i>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="row mt-3">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white border-0 px-4 pt-4 pb-2">
                    <h5 class="mb-1 fw-semibold text-dark">
                        Thống kê số căn hộ TĐC còn trống (2025)
                    </h5>
                    <p class="mb-0 text-muted small">
                        Thống kê số lượng căn hộ còn trống theo tháng
                    </p>
                </div>
                <div class="card-body">
                    <div id="chart-container" style="height: 500px;"></div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white border-0 px-4 pt-4 pb-2">
                    <h5 class="mb-1 fw-semibold text-dark">
                        Thống kê căn hộ TĐC qua các năm
                    </h5>
                    <p class="mb-0 text-muted small">
                        Thống kê số lượng căn hộ đã đền và còn trống qua các năm
                    </p>
                </div>
                <div class="card-body">
                    <div id="chart-container2" style="height: 500px;"></div>
                </div>
            </div>
        </div>
    </div>
</div>