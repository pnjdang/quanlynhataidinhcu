<?php

/** @var yii\web\View $this */

use yii\helpers\Html;
use yii\db\Query;

$this->title = 'Báo cáo Tổng quan Dự án';

// 1. TRUY VẤN DỮ LIỆU THỐNG KÊ (Trong thực tế nên đưa vào Controller)
$idDuAn = 1; // ID dự án mặc định để demo

// Thống kê căn hộ
$tongCanho = (new Query())->from('dot_canho')->count();
$canhoDaPhanbo = (new Query())
    ->from('dot_canho dc')
    ->innerJoin('dot_dangky dd', 'dd.id = dc.dot_id')
    ->where(['dd.status' => 1])
    ->count();
$tyLeLapDay = $tongCanho > 0 ? round(($canhoDaPhanbo / $tongCanho) * 100, 1) : 0;

// Thống kê hồ sơ đăng ký
$tongHoSo = (new Query())->from('dot_dangky')->where(['duan_id' => $idDuAn])->count();
$hoSoChoDuyet = (new Query())->from('dot_dangky')->where(['duan_id' => $idDuAn, 'status' => 0])->count();
$hoSoDaDuyet = (new Query())->from('dot_dangky')->where(['duan_id' => $idDuAn, 'status' => 1])->count();
$hoSoTuChoi = (new Query())->from('dot_dangky')->where(['duan_id' => $idDuAn, 'status' => -1])->count();

?>

<!-- Tài nguyên bổ sung -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        --success-gradient: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
        --info-gradient: linear-gradient(135deg, #36b9cc 0%, #258391 100%);
        --warning-gradient: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%);
    }

    .stat-card {
        border: none;
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    .stat-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
    }

    .card-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 700;
        margin-bottom: 5px;
        opacity: 0.8;
    }

    .chart-container {
        position: relative;
        margin: auto;
        height: 300px;
    }

    .progress-custom {
        height: 8px;
        border-radius: 5px;
        background-color: #eaecf4;
    }

    .table-modern thead th {
        background-color: #f8f9fc;
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 0.5px;
        border: none;
    }

    .badge-soft-success { background: #e1f6ed; color: #1cc88a; }
    .badge-soft-warning { background: #fff4e1; color: #f6c23e; }
    .badge-soft-danger { background: #fee2e2; color: #ef4444; }
</style>

<div class="site-index container-fluid py-4 bg-light">

    <!-- Header Section -->
    <div class="d-flex align-items-center justify-content-between mb-5">
        <div>
            <h2 class="fw-bold text-dark mb-1">Báo cáo Điều hành Dự án</h2>
            <p class="text-muted small mb-0"><i class="far fa-calendar-alt me-1"></i> Dữ liệu cập nhật đến: <?= date('d/m/Y H:i') ?></p>
        </div>
        <div class="btn-group shadow-sm">
            <button class="btn btn-white border fw-bold text-muted btn-sm">Hàng tuần</button>
            <button class="btn btn-primary btn-sm fw-bold px-3">Hàng tháng</button>
        </div>
    </div>

    <!-- Row 1: Key Performance Indicators (KPIs) -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card shadow-sm h-100 bg-white border-start border-primary border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="card-label text-primary">Tổng căn hộ</div>
                            <div class="h3 mb-0 fw-bold text-dark"><?= number_format($tongCanho) ?></div>
                        </div>
                        <div class="text-primary opacity-25"><i class="fas fa-city fa-3x"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card stat-card shadow-sm h-100 bg-white border-start border-success border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="card-label text-success">Đã phân bổ</div>
                            <div class="h3 mb-0 fw-bold text-dark"><?= number_format($canhoDaPhanbo) ?></div>
                        </div>
                        <div class="text-success opacity-25"><i class="fas fa-key fa-3x"></i></div>
                    </div>
                    <div class="mt-3">
                        <div class="progress progress-custom">
                            <div class="progress-bar bg-success" role="progressbar" style="width: <?= $tyLeLapDay ?>%"></div>
                        </div>
                        <small class="text-muted mt-2 d-block">Đạt <?= $tyLeLapDay ?>% kế hoạch</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card stat-card shadow-sm h-100 bg-white border-start border-warning border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="card-label text-warning">Hồ sơ chờ duyệt</div>
                            <div class="h3 mb-0 fw-bold text-dark"><?= number_format($hoSoChoDuyet) ?></div>
                        </div>
                        <div class="text-warning opacity-25"><i class="fas fa-hourglass-half fa-3x"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card stat-card shadow-sm h-100 bg-white border-start border-info border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="card-label text-info">Hiệu quả phân bổ</div>
                            <div class="h3 mb-0 fw-bold text-dark">94.2%</div>
                        </div>
                        <div class="text-info opacity-25"><i class="fas fa-user-check fa-3x"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 2: Charts & Details -->
    <div class="row g-4">
        <!-- Biểu đồ phân bổ căn hộ -->
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 fw-bold text-primary">Xu hướng hồ sơ đăng ký (6 tháng)</h6>
                    <div class="dropdown no-arrow">
                        <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="mainDashboardChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Biểu đồ hình tròn: Trạng thái hồ sơ -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 fw-bold text-primary">Cơ cấu hồ sơ đăng ký</h6>
                </div>
                <div class="card-body">
                    <div class="chart-container" style="height: 250px;">
                        <canvas id="statusPieChart"></canvas>
                    </div>
                    <div class="mt-4 small">
                        <span class="me-2"><i class="fas fa-circle text-success"></i> Đã duyệt</span>
                        <span class="me-2"><i class="fas fa-circle text-warning"></i> Chờ duyệt</span>
                        <span class="me-2"><i class="fas fa-circle text-danger"></i> Từ chối</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 3: Chi tiết dự án -->
    <div class="row g-4 mt-2">
        <div class="col-12">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 fw-bold text-primary">Danh sách đợt đăng ký gần nhất</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-modern table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="px-4">Mã Đợt</th>
                                    <th>Tên Đợt Đăng Ký</th>
                                    <th>Số Lượng Căn</th>
                                    <th>Hồ Sơ Nhận</th>
                                    <th>Trạng Thái</th>
                                    <th class="text-center">Thao Tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $latestDots = (new Query())->from('dot_dangky')->orderBy(['id' => SORT_DESC])->limit(5)->all();
                                foreach ($latestDots as $dot):
                                    $statusClass = $dot['status'] == 1 ? 'badge-soft-success' : ($dot['status'] == 0 ? 'badge-soft-warning' : 'badge-soft-danger');
                                    $statusText = $dot['status'] == 1 ? 'Đã duyệt' : ($dot['status'] == 0 ? 'Chờ duyệt' : 'Đã khóa');
                                ?>
                                <tr>
                                    <td class="px-4 fw-bold">#<?= $dot['id'] ?></td>
                                    <td>
                                        <div class="fw-bold text-dark">Đợt <?= date('m/Y', strtotime($dot['created_at'] ?? 'now')) ?></div>
                                        <div class="text-muted smaller">ID Dự án: <?= $dot['duan_id'] ?></div>
                                    </td>
                                    <td><span class="badge bg-light text-dark fw-bold">45 căn</span></td>
                                    <td><span class="text-primary fw-bold">32 hồ sơ</span></td>
                                    <td><span class="badge rounded-pill <?= $statusClass ?>"><?= $statusText ?></span></td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-light border rounded-pill px-3">Chi tiết</button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// BIỂU ĐỒ CỘT VÀ ĐƯỜNG KẾT HỢP
const ctxMain = document.getElementById('mainDashboardChart').getContext('2d');
new Chart(ctxMain, {
    type: 'bar',
    data: {
        labels: ['T10', 'T11', 'T12', 'T1', 'T2', 'T3'],
        datasets: [{
            label: 'Hồ sơ mới',
            type: 'line',
            data: [45, 60, 85, 120, 95, 150],
            borderColor: '#4e73df',
            borderWidth: 3,
            fill: false,
            tension: 0.4
        }, {
            label: 'Căn hộ đã giao',
            data: [30, 45, 70, 100, 80, 130],
            backgroundColor: '#1cc88a',
            borderRadius: 5
        }]
    },
    options: {
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom' } },
        scales: {
            y: { beginAtZero: true, grid: { color: '#f2f2f2' } },
            x: { grid: { display: false } }
        }
    }
});

// BIỂU ĐỒ TRÒN TRẠNG THÁI
const ctxPie = document.getElementById('statusPieChart').getContext('2d');
new Chart(ctxPie, {
    type: 'doughnut',
    data: {
        labels: ['Đã duyệt', 'Chờ duyệt', 'Từ chối'],
        datasets: [{
            data: [<?= $hoSoDaDuyet ?>, <?= $hoSoChoDuyet ?>, <?= $hoSoTuChoi ?>],
            backgroundColor: ['#1cc88a', '#f6c23e', '#e74a3b'],
            hoverOffset: 4,
            borderWidth: 0
        }]
    },
    options: {
        maintainAspectRatio: false,
        cutout: '70%',
        plugins: { legend: { display: false } }
    }
});
</script>