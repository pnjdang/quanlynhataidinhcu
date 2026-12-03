<?php

use yii\bootstrap5\LinkPager;
use yii\helpers\Html;
use yii\helpers\Url;
use kartik\select2\Select2;
use app\modules\services\AuthService;

/* @var $this yii\web\View */
/* @var $tab string */
/* @var $isAdminOrCity bool */
/* @var $selectedPxId int */
/* @var $currentWardName string */
/* @var $wardList array */
/* @var $chStats array */
/* @var $ndStats array */
/* @var $filters array */
/* @var $dotOptions array */
/* @var $tiendoOptions array */
/* @var $chungCuOptions array */
/* @var $khuTdcOptions array */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $dotMap array */
/* @var $canCreateNenDat bool */

$this->title = 'Căn hộ và nền đất liên quan' . ($currentWardName !== '' ? (' — ' . $currentWardName) : '');
$this->params['breadcrumbs'][] = ['label' => 'Phường xã', 'url' => ['/phuongxa/duan-dtc/index']];
$this->params['breadcrumbs'][] = 'Căn hộ và nền đất liên quan';

$stats = ($tab === 'nendat') ? $ndStats : $chStats;
$models = $dataProvider->getModels();
$pagination = $dataProvider->getPagination();
$offset = $pagination ? $pagination->getOffset() : 0;

$buildTabUrl = function ($targetTab, array $extra = []) use ($selectedPxId) {
    $params = ['index', 'tab' => $targetTab];
    if ($selectedPxId > 0) {
        $params['phuongxa_id'] = $selectedPxId;
    }
    return Url::to(array_merge($params, $extra));
};

$tiendoBadgeMap = [
    1 => 'bg-info text-white',
    2 => 'bg-success text-white',
    3 => 'bg-primary text-white',
    4 => 'bg-secondary text-white',
];
$totalCount = (int) $dataProvider->getTotalCount();
$pageModelsCount = count($models);
$rangeFrom = $totalCount > 0 ? ($offset + 1) : 0;
$rangeTo = $totalCount > 0 ? ($offset + $pageModelsCount) : 0;
?>

<div class="block block-rounded shadow-sm">
    <div class="block-header block-header-default d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h3 class="block-title fw-bold mb-0">
                <i class="fa fa-layer-group text-primary me-2"></i>Căn hộ và nền đất liên quan
                <?php if ($currentWardName !== ''): ?>
                    <span class="badge bg-primary text-white ms-2"><?= Html::encode($currentWardName) ?></span>
                <?php elseif ($isAdminOrCity): ?>
                    <span class="badge bg-secondary text-white ms-2">Toàn Thành phố</span>
                <?php endif; ?>
            </h3>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <?php if ($isAdminOrCity): ?>
                <?= Html::beginForm(['index'], 'get', ['class' => 'd-flex align-items-center gap-2 mb-0']) ?>
                <?= Html::hiddenInput('tab', $tab) ?>
                <label class="small fw-semibold text-muted text-nowrap mb-0">Xem theo P/X:</label>
                <div style="min-width: 240px;">
                    <?= Select2::widget([
                        'name' => 'phuongxa_id',
                        'value' => $selectedPxId ?: '',
                        'data' => $wardList,
                        'size' => Select2::SMALL,
                        'options' => [
                            'id' => 'quy-nha-dat-px-select',
                            'placeholder' => '-- Tất cả Phường/Xã --',
                        ],
                        'pluginOptions' => [
                            'allowClear' => true,
                            'minimumResultsForSearch' => 0,
                        ],
                        'pluginEvents' => [
                            'change' => 'function(){ this.form.submit(); }',
                        ],
                    ]) ?>
                </div>
                <?= Html::endForm() ?>
            <?php endif; ?>
            <?= Html::a('<i class="fa fa-project-diagram me-1"></i> Dự án &amp; Đợt ĐK TĐC', ['/phuongxa/duan-dtc/index'], ['class' => 'btn btn-sm btn-outline-primary']) ?>
        </div>
    </div>

    <div class="block-content">
        <div class="d-flex flex-wrap justify-content-between align-items-center border-bottom mb-3 pb-2 gap-2">
            <ul class="nav nav-pills gap-2">
                <li class="nav-item">
                    <a class="nav-link fw-semibold <?= $tab === 'canho' ? 'active' : 'bg-light text-dark' ?>" href="<?= $buildTabUrl('canho') ?>">
                        <i class="fa fa-building me-1"></i> Căn hộ
                        <span class="badge <?= $tab === 'canho' ? 'bg-white text-primary' : 'bg-primary text-white' ?> ms-1"><?= number_format($chStats['total']) ?></span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-semibold <?= $tab === 'nendat' ? 'active' : 'bg-light text-dark' ?>" href="<?= $buildTabUrl('nendat') ?>">
                        <i class="fa fa-map-marked-alt me-1"></i> Nền đất
                        <span class="badge <?= $tab === 'nendat' ? 'bg-white text-primary' : 'bg-primary text-white' ?> ms-1"><?= number_format($ndStats['total']) ?></span>
                    </a>
                </li>
            </ul>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <?php if ($tab === 'nendat' && $canCreateNenDat): ?>
                    <?= Html::a('<i class="fa fa-plus me-1"></i> Thêm mới Nền đất', ['/quanly/nen-dat/create'], ['class' => 'btn btn-success btn-sm fw-semibold shadow-sm']) ?>
                <?php endif; ?>
                <?php if ($tab === 'canho'): ?>
                    <?= Html::a('<i class="fa fa-globe me-1"></i> Tra cứu quỹ căn hộ toàn TP', ['/quanly/can-ho/index'], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
                <?php else: ?>
                    <?= Html::a('<i class="fa fa-globe me-1"></i> Tra cứu quỹ nền đất toàn TP', ['/quanly/nen-dat/index'], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
                <?php endif; ?>
            </div>
        </div>

        <div class="alert alert-light border border-start border-4 border-info py-2 px-3 small mb-3">
            <?php if ($tab === 'canho'): ?>
                <i class="fa fa-info-circle text-info me-1"></i>
                <strong>Phạm vi Căn hộ:</strong> Hiển thị toàn bộ căn hộ tọa lạc trên địa bàn và các căn hộ ngoài địa bàn được phân công trong các Đợt đăng ký của Phường/Xã.
                Tài khoản Phường/Xã được quyền cập nhật <strong>Mục 3 (Quyết định bố trí &amp; QĐ điều chỉnh)</strong> và đánh dấu <em>QĐ không sử dụng nữa</em>.
            <?php else: ?>
                <i class="fa fa-info-circle text-info me-1"></i>
                <strong>Phạm vi Nền đất:</strong> Nền đất trên địa bàn Phường/Xã được <strong>cập nhật đầy đủ</strong> (kể cả thêm mới &amp; xác nhận hoàn trả);
                nền đất ngoài địa bàn thuộc Đợt đăng ký được phép cập nhật <strong>Quyết định bố trí</strong> và đánh dấu <em>QĐ không sử dụng nữa</em>.
            <?php endif; ?>
        </div>

        <!-- 4 Thẻ thống kê KPI -->
        <div class="row g-3 mb-3">
            <div class="col-md-3 col-6">
                <a href="<?= $buildTabUrl($tab) ?>" class="text-decoration-none">
                    <div class="card border h-100 <?= $filters['nguon'] === '' && $filters['tiendo_id'] === 0 ? 'border-primary shadow-sm' : '' ?>">
                        <div class="card-body py-2 px-3">
                            <div class="small text-muted fw-semibold">Tổng trong phạm vi</div>
                            <div class="fs-3 fw-bold text-primary"><?= number_format($stats['total']) ?></div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-3 col-6">
                <a href="<?= $buildTabUrl($tab, ['nguon' => 'diaban']) ?>" class="text-decoration-none">
                    <div class="card border h-100 <?= $filters['nguon'] === 'diaban' ? 'border-info shadow-sm' : '' ?>">
                        <div class="card-body py-2 px-3">
                            <div class="small text-muted fw-semibold">Trên địa bàn Phường/Xã</div>
                            <div class="fs-3 fw-bold text-info"><?= number_format($stats['diaban']) ?></div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-3 col-6">
                <a href="<?= $buildTabUrl($tab, ['nguon' => 'ngoai_dot']) ?>" class="text-decoration-none">
                    <div class="card border h-100 <?= $filters['nguon'] === 'ngoai_dot' ? 'border-warning shadow-sm' : '' ?>">
                        <div class="card-body py-2 px-3">
                            <div class="small text-muted fw-semibold">Ngoài địa bàn (theo Đợt ĐK)</div>
                            <div class="fs-3 fw-bold text-warning"><?= number_format($stats['ngoai_dot']) ?></div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-3 col-6">
                <a href="<?= $buildTabUrl($tab, ['tiendo_id' => 3]) ?>" class="text-decoration-none">
                    <div class="card border h-100 <?= $filters['tiendo_id'] === 3 ? 'border-success shadow-sm' : '' ?>">
                        <div class="card-body py-2 px-3">
                            <div class="small text-muted fw-semibold">Đã có QĐ bố trí</div>
                            <div class="d-flex align-items-baseline justify-content-between">
                                <span class="fs-3 fw-bold text-success"><?= number_format($stats['da_qd']) ?></span>
                                <?php if ($stats['qd_huy'] > 0): ?>
                                    <span class="badge bg-danger">Hủy QĐ: <?= number_format($stats['qd_huy']) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <!-- Bộ lọc -->
        <div class="card border bg-light mb-3">
            <div class="card-body py-2 px-3">
                <?= Html::beginForm(['index'], 'get', ['class' => 'row g-2 align-items-end']) ?>
                <?= Html::hiddenInput('tab', $tab) ?>
                <?php if ($selectedPxId > 0): ?>
                    <?= Html::hiddenInput('phuongxa_id', $selectedPxId) ?>
                <?php endif; ?>

                <div class="col-md-2">
                    <label class="form-label small fw-bold mb-1">Nguồn quản lý</label>
                    <?= Select2::widget([
                        'name' => 'nguon',
                        'value' => $filters['nguon'],
                        'data' => [
                            'diaban' => 'Trên địa bàn P/X',
                            'ngoai_dot' => 'Ngoài địa bàn (theo Đợt)',
                            'trong_dot' => 'Thuộc Đợt đăng ký',
                        ],
                        'size' => Select2::SMALL,
                        'options' => ['id' => 'filter-nguon', 'placeholder' => '-- Tất cả nguồn --'],
                        'pluginOptions' => ['allowClear' => true, 'minimumResultsForSearch' => 0],
                    ]) ?>
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-bold mb-1">Đợt đăng ký / Dự án</label>
                    <?= Select2::widget([
                        'name' => 'dot_id',
                        'value' => $filters['dot_id'] ?: '',
                        'data' => $dotOptions,
                        'size' => Select2::SMALL,
                        'options' => ['id' => 'filter-dot_id', 'placeholder' => '-- Tất cả đợt đăng ký --'],
                        'pluginOptions' => ['allowClear' => true, 'minimumResultsForSearch' => 0],
                    ]) ?>
                </div>

                <div class="col-md-2">
                    <?php if ($tab === 'canho'): ?>
                        <label class="form-label small fw-bold mb-1">Chung cư</label>
                        <?= Select2::widget([
                            'name' => 'chungcu_id',
                            'value' => $filters['chungcu_id'] ?: '',
                            'data' => $chungCuOptions,
                            'size' => Select2::SMALL,
                            'options' => ['id' => 'filter-chungcu_id', 'placeholder' => '-- Tất cả chung cư --'],
                            'pluginOptions' => ['allowClear' => true, 'minimumResultsForSearch' => 0],
                        ]) ?>
                    <?php else: ?>
                        <label class="form-label small fw-bold mb-1">Khu hạ tầng kỹ thuật</label>
                        <?= Select2::widget([
                            'name' => 'khu_tdc_id',
                            'value' => $filters['khu_tdc_id'] ?: '',
                            'data' => $khuTdcOptions,
                            'size' => Select2::SMALL,
                            'options' => ['id' => 'filter-khu_tdc_id', 'placeholder' => '-- Tất cả khu HTKT --'],
                            'pluginOptions' => ['allowClear' => true, 'minimumResultsForSearch' => 0],
                        ]) ?>
                    <?php endif; ?>
                </div>

                <div class="col-md-2">
                    <label class="form-label small fw-bold mb-1">Tiến độ bố trí</label>
                    <?= Select2::widget([
                        'name' => 'tiendo_id',
                        'value' => $filters['tiendo_id'] ?: '',
                        'data' => $tiendoOptions,
                        'size' => Select2::SMALL,
                        'options' => ['id' => 'filter-tiendo_id', 'placeholder' => '-- Tất cả tiến độ --'],
                        'pluginOptions' => ['allowClear' => true, 'minimumResultsForSearch' => 0],
                    ]) ?>
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-bold mb-1">Tìm nhanh (Mã, Số căn/nền, QĐ, Chủ hộ)</label>
                    <div class="input-group input-group-sm">
                        <?= Html::textInput('keyword', $filters['keyword'], [
                            'class' => 'form-control',
                            'placeholder' => 'Nhập từ khóa...',
                        ]) ?>
                        <button type="submit" class="btn btn-primary"><i class="fa fa-search me-1"></i>Lọc</button>
                        <a href="<?= $buildTabUrl($tab) ?>" class="btn btn-outline-secondary" title="Đặt lại bộ lọc"><i class="fa fa-sync-alt"></i></a>
                    </div>
                </div>
                <?= Html::endForm() ?>
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 small text-muted">
            <div>
                Tổng cộng: <strong class="text-dark"><?= number_format($totalCount) ?></strong> <?= $tab === 'canho' ? 'căn hộ' : 'nền đất' ?>
                <?php if ($totalCount > 0): ?>
                    <span class="ms-1">(hiển thị <?= number_format($rangeFrom) ?> – <?= number_format($rangeTo) ?>)</span>
                <?php endif; ?>
            </div>
        </div>

        <!-- Bảng dữ liệu -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-sm align-middle mb-2">
                <thead class="table-light text-center">
                    <tr>
                        <th style="width: 50px;">STT</th>
                        <th style="width: 170px;"><?= $tab === 'canho' ? 'Mã ĐD &amp; Số căn' : 'Mã ĐD &amp; Số hiệu' ?></th>
                        <th style="width: 220px;"><?= $tab === 'canho' ? 'Chung cư &amp; Địa bàn' : 'Khu HTKT &amp; Địa bàn' ?></th>
                        <th>Nguồn quản lý &amp; Đợt đăng ký liên quan</th>
                        <th style="width: 200px;">Tiến độ &amp; QĐ bố trí</th>
                        <th style="width: 170px;">Chủ hộ</th>
                        <th style="width: 120px;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($models)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4 fst-italic">
                                Không có dữ liệu <?= $tab === 'canho' ? 'căn hộ' : 'nền đất' ?> phù hợp trong phạm vi quản lý.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($models as $idx => $m): ?>
                            <?php
                                $assignedDots = $dotMap[(int) $m->id] ?? [];
                                $isQdHuy = ($m->qd_khong_sudung === true || $m->qd_khong_sudung === 't' || $m->qd_khong_sudung == 1 || $m->qd_khong_sudung === '1');
                                $isBocTham = ($m->trangthai_boctham === true || $m->trangthai_boctham === 't' || $m->trangthai_boctham == 1 || $m->trangthai_boctham === '1');
                                $chuHoNames = [];
                                foreach ($m->chuHos as $ch) {
                                    if (!empty($ch->hoten)) {
                                        $chuHoNames[] = $ch->hoten;
                                    }
                                }
                                $tiendoCls = $tiendoBadgeMap[(int) $m->tiendo_id] ?? 'bg-secondary text-white';

                                if ($tab === 'canho') {
                                    $unitWardId = (int) ($m->chungcu ? $m->chungcu->phuongxa_id : 0);
                                    $unitWardTen = ($m->chungcu && $m->chungcu->phuongxa) ? $m->chungcu->phuongxa->ten : '';
                                    $isOnWard = $selectedPxId > 0 ? ($unitWardId === $selectedPxId) : ($unitWardId > 0);
                                    $codeMain = $m->ch_madinhdanh ?: ('#' . $m->id);
                                    $subPos = trim(implode(' · ', array_filter([
                                        $m->khoi ? ('Khối ' . $m->khoi) : '',
                                        $m->tang ? ('Tầng ' . $m->tang) : '',
                                        $m->sohieu_can ? ('Căn ' . $m->sohieu_can) : '',
                                    ])));
                                    $placeName = $m->chungcu ? $m->chungcu->ten_chungcu : '';
                                    $qdText = trim($m->quyetdinh ?: ($m->soqd_botri_bandau ?: ''));
                                    $viewUrl = ['/quanly/can-ho/view', 'id' => $m->id];
                                    $updateUrl = ['/quanly/can-ho/update', 'id' => $m->id];
                                    $canUpdate = AuthService::canEditCanHoCore($m) || AuthService::canEditCanHoQdBotri($m);
                                    $editTitle = AuthService::canEditCanHoCore($m) ? 'Cập nhật căn hộ' : 'Cập nhật QĐ bố trí';
                                } else {
                                    $unitWardId = (int) ($m->phuongxa_id ?: ($m->khuTdc ? $m->khuTdc->phuongxa_id : 0));
                                    $unitWardTen = $m->phuongxa ? $m->phuongxa->ten : (($m->khuTdc && $m->khuTdc->phuongxa) ? $m->khuTdc->phuongxa->ten : '');
                                    $isOnWard = $selectedPxId > 0 ? ($unitWardId === $selectedPxId) : ($unitWardId > 0);
                                    $codeMain = $m->nd_madinhdanh ?: ('#' . $m->id);
                                    $subPos = trim(implode(' · ', array_filter([
                                        $m->sohieu_can ? ('Lô/Số ' . $m->sohieu_can) : '',
                                        $m->soto_bando ? ('Tờ ' . $m->soto_bando) : '',
                                        $m->sothua ? ('Thửa ' . $m->sothua) : '',
                                    ])));
                                    $placeName = $m->khuTdc ? $m->khuTdc->ten_khu : '';
                                    $qdText = trim($m->soqd_botri_bandau ?: ($m->quyetdinh ?: ''));
                                    $viewUrl = ['/quanly/nen-dat/view', 'id' => $m->id];
                                    $updateUrl = ['/quanly/nen-dat/update', 'id' => $m->id];
                                    $canUpdate = AuthService::canEditNenDatCore($m) || AuthService::canEditNenDatQdBotri($m);
                                    $editTitle = AuthService::canEditNenDatCore($m) ? 'Cập nhật toàn bộ' : 'Cập nhật QĐ bố trí';
                                }
                            ?>
                            <tr>
                                <td class="text-center text-muted fw-semibold"><?= $offset + $idx + 1 ?></td>
                                <td>
                                    <div class="fw-bold text-primary"><?= Html::encode($codeMain) ?></div>
                                    <?php if ($subPos !== ''): ?>
                                        <div class="small text-muted"><?= Html::encode($subPos) ?></div>
                                    <?php endif; ?>
                                    <?php if ($m->dientich): ?>
                                        <div class="small text-dark"><?= Html::encode($m->dientich) ?> m²</div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-semibold"><?= Html::encode($placeName) ?></div>
                                    <?php if ($unitWardTen !== ''): ?>
                                        <div class="small text-muted"><i class="fa fa-map-marker-alt me-1"></i><?= Html::encode($unitWardTen) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1 mb-1">
                                        <?php if ($isOnWard): ?>
                                            <span class="badge bg-info text-white">Trên địa bàn</span>
                                        <?php endif; ?>
                                        <?php if (!empty($assignedDots)): ?>
                                            <span class="badge <?= $isOnWard ? 'bg-primary text-white' : 'bg-warning text-white' ?>">
                                                <?= $isOnWard ? 'Trong Đợt ĐK' : 'Đợt ĐK ngoài địa bàn' ?> (<?= count($assignedDots) ?>)
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <?php if (!empty($assignedDots)): ?>
                                        <div class="small text-muted">
                                            <?php foreach (array_slice($assignedDots, 0, 2) as $dInfo): ?>
                                                <div class="text-truncate" style="max-width: 340px;" title="<?= Html::encode(($dInfo['duan_ten'] ?? '') . ' — ' . ($dInfo['dot_ten'] ?? '')) ?>">
                                                    <i class="fa fa-angle-right me-1"></i>
                                                    <span class="fw-semibold text-dark"><?= Html::encode($dInfo['duan_ten'] ?: 'Dự án') ?></span>
                                                    <?php if (!empty($dInfo['dot_ten'])): ?>
                                                        — <?= Html::encode($dInfo['dot_ten']) ?>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endforeach; ?>
                                            <?php if (count($assignedDots) > 2): ?>
                                                <div class="fst-italic text-primary">+ <?= count($assignedDots) - 2 ?> đợt khác...</div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge <?= $tiendoCls ?> mb-1"><?= Html::encode($m->tiendo ? $m->tiendo->ten : 'Chưa xác định') ?></span>
                                    <?php if ($isBocTham): ?>
                                        <span class="badge bg-success text-white mb-1">Đã bốc thăm</span>
                                    <?php endif; ?>
                                    <?php if ($isQdHuy): ?>
                                        <div><span class="badge bg-danger text-white"><i class="fa fa-ban me-1"></i>QĐ không sử dụng nữa</span></div>
                                    <?php endif; ?>
                                    <?php if ($qdText !== ''): ?>
                                        <div class="small text-muted mt-1">QĐ: <strong class="text-dark"><?= Html::encode($qdText) ?></strong></div>
                                    <?php endif; ?>
                                </td>
                                <td class="small">
                                    <?= Html::encode(implode(', ', $chuHoNames)) ?>
                                </td>
                                <td class="text-center text-nowrap">
                                    <?= Html::a('<i class="fa fa-eye"></i>', $viewUrl, [
                                        'class' => 'btn btn-sm btn-outline-info me-1',
                                        'title' => 'Xem chi tiết',
                                    ]) ?>
                                    <?= Html::button('<i class="fa fa-route"></i>', [
                                        'class' => 'btn btn-sm btn-outline-secondary me-1 btn-qnd-timeline',
                                        'title' => 'Xem lộ trình hồ sơ',
                                        'data-url' => Url::to([$tab === 'canho' ? '/quanly/can-ho/timeline' : '/quanly/nen-dat/timeline', 'id' => $m->id]),
                                        'data-label' => $codeMain,
                                    ]) ?>
                                    <?php if ($canUpdate): ?>
                                        <?= Html::a('<i class="fa fa-pen"></i>', $updateUrl, [
                                            'class' => 'btn btn-sm btn-outline-primary',
                                            'title' => $editTitle,
                                        ]) ?>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center mt-2">
            <div class="small text-muted">
                Tổng cộng: <strong><?= number_format($dataProvider->getTotalCount()) ?></strong> <?= $tab === 'canho' ? 'căn hộ' : 'nền đất' ?>
            </div>
            <div>
                <?= LinkPager::widget([
                    'pagination' => $dataProvider->getPagination(),
                    'options' => ['class' => 'pagination pagination-sm mb-0'],
                ]) ?>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalQndTimeline" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold">
                    <i class="fa fa-route text-primary me-2"></i>Lộ trình xử lý hồ sơ <span id="qndTimelineTitleCode" class="text-primary"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>
            <div class="modal-body" id="modalQndTimelineBody"></div>
        </div>
    </div>
</div>

<?php
$this->registerJs(<<<'JS'
$(document).on('click', '.btn-qnd-timeline', function() {
    var url = $(this).data('url');
    var label = $(this).data('label') || '';
    $('#qndTimelineTitleCode').text(label ? ('- ' + label) : '');
    $('#modalQndTimelineBody').html('<div class="text-center py-4 text-muted"><i class="fa fa-spinner fa-spin fa-2x"></i><div class="mt-2">Đang tải lộ trình...</div></div>');
    var modalEl = document.getElementById('modalQndTimeline');
    var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    modal.show();
    $.get(url).done(function(html) {
        $('#modalQndTimelineBody').html(html);
    }).fail(function() {
        $('#modalQndTimelineBody').html('<div class="alert alert-danger mb-0">Không thể tải lộ trình hồ sơ.</div>');
    });
});
JS
);
?>
