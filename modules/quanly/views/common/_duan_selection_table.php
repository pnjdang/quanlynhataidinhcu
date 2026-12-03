<?php

use yii\helpers\Html;
use yii\helpers\Url;
use app\modules\quanly\models\HoDan;

/**
 * Partial hiển thị thông tin dự án lựa chọn căn hộ / nền đất và tình trạng bốc thăm / bố trí.
 * 
 * @var \yii\web\View $this
 * @var \app\modules\quanly\models\CanHo|\app\modules\quanly\models\NenDat $model
 * @var string $type 'canho' hoặc 'nendat'
 * @var bool $isView true nếu hiển thị trong view.php, false nếu trong _form.php
 */

$type = isset($type) ? $type : 'canho';
$isView = isset($isView) ? (bool)$isView : false;
$unitLabel = ($type === 'nendat') ? 'nền đất' : 'căn hộ';

$isBocTham = ($model->trangthai_boctham === true || $model->trangthai_boctham === 't' || $model->trangthai_boctham == 1 || $model->trangthai_boctham === '1');
$isDacBiet = ($model->trangthai_dacbiet === true || $model->trangthai_dacbiet === 't' || $model->trangthai_dacbiet == 1 || $model->trangthai_dacbiet === '1');

$selections = [];
$rpRecords = [];

if (!$model->isNewRecord) {
    // 1. Lấy danh sách các đợt đăng ký / dự án đã chọn căn hộ/nền đất này
    if ($type === 'nendat') {
        $selections = (new \yii\db\Query())
            ->select([
                'dot_id' => 'd.id',
                'dot_ten' => 'd.ten',
                'dot_thoihan' => 'd.thoihan',
                'dot_status' => 'd.status',
                'duan_id' => 'da.id',
                'duan_ten' => 'da.ten',
                'duan_ma' => 'da.ma',
                'duan_dacbiet' => 'da.truonghop_dacbiet',
                'created_at' => 'dn.created_at',
            ])
            ->from('dot_nendat dn')
            ->innerJoin('dot_dangky d', 'd.id = dn.dot_id AND d.status = 1')
            ->innerJoin('duan_dtc da', 'da.id = d.duan_id AND da.status = 1')
            ->where(['dn.nendat_id' => $model->id])
            ->andWhere(['or', ['dn.status' => 1], ['dn.status' => null]])
            ->orderBy(['dn.id' => SORT_DESC])
            ->all();
    } else {
        $selections = (new \yii\db\Query())
            ->select([
                'dot_id' => 'd.id',
                'dot_ten' => 'd.ten',
                'dot_thoihan' => 'd.thoihan',
                'dot_status' => 'd.status',
                'duan_id' => 'da.id',
                'duan_ten' => 'da.ten',
                'duan_ma' => 'da.ma',
                'duan_dacbiet' => 'da.truonghop_dacbiet',
                'created_at' => 'dc.created_at',
            ])
            ->from('dot_canho dc')
            ->innerJoin('dot_dangky d', 'd.id = dc.dot_id AND d.status = 1')
            ->innerJoin('duan_dtc da', 'da.id = d.duan_id AND da.status = 1')
            ->where(['dc.canho_id' => $model->id])
            ->andWhere(['or', ['dc.status' => 1], ['dc.status' => null]])
            ->orderBy(['dc.id' => SORT_DESC])
            ->all();
    }

    // 2. Lấy thông tin từ bảng resettlement_process (nếu có)
    $rpRecords = (new \yii\db\Query())
        ->select([
            'rp_id' => 'rp.id',
            'dot_id' => 'rp.dot_id',
            'ho_dan_id' => 'rp.ho_dan_id',
            'rp_status' => 'rp.status',
            'duan_id' => 'da.id',
            'duan_ten' => 'da.ten',
            'duan_ma' => 'da.ma',
            'duan_dacbiet' => 'da.truonghop_dacbiet',
            'dot_ten' => 'd.ten',
            'ho_ten' => 'hd.ten',
            'ho_cccd' => 'hd.cccd',
            'ho_diachi_tt' => 'hd.diachi_thuongtru',
            'ho_diachi_gt' => 'hd.diachi_giaitoa',
            'ho_sdt' => 'hd.dienthoai',
        ])
        ->from('resettlement_process rp')
        ->innerJoin('dot_dangky d', 'd.id = rp.dot_id AND d.status = 1')
        ->innerJoin('duan_dtc da', 'da.id = d.duan_id AND da.status = 1')
        ->leftJoin('ho_dan hd', 'hd.id = rp.ho_dan_id')
        ->where(['rp.' . ($type === 'nendat' ? 'nendat_id' : 'canho_id') => $model->id])
        ->all();
}

// 3. Thông tin hộ dân được bố trí (nếu đã bốc thăm hoặc có dữ liệu trực tiếp)
$hoDan = null;
if (!empty($model->nguoidan_id)) {
    $hoDan = HoDan::findOne($model->nguoidan_id);
}

$firstRp = !empty($rpRecords) ? $rpRecords[0] : null;

$chuHoTen = !empty($model->chuho_1) ? $model->chuho_1 : ($hoDan ? $hoDan->ten : ($firstRp['ho_ten'] ?? null));
$chuHoCccd = !empty($model->cccd_ch1) ? $model->cccd_ch1 : ($hoDan ? $hoDan->cccd : ($firstRp['ho_cccd'] ?? null));
$chuHoSdt = !empty($model->sdt_ch1) ? $model->sdt_ch1 : ($hoDan ? $hoDan->dienthoai : ($firstRp['ho_sdt'] ?? null));
$chuHoDiachi = ($hoDan ? $hoDan->diachi_thuongtru : ($firstRp['ho_diachi_tt'] ?? null));
$chuHoGiaitoa = ($hoDan ? $hoDan->diachi_giaitoa : ($firstRp['ho_diachi_gt'] ?? null));

// Xác định các dự án chọn chưa bốc thăm và dự án đã bốc thăm
// Nếu $isBocTham == true, đợt/dự án được coi là đã bốc thăm
?>

<div class="card mb-4 border shadow-sm">
    <div class="card-header bg-light py-2 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold text-primary">
            <i class="fa fa-project-diagram me-1"></i> Thông tin dự án lựa chọn &amp; bố trí tái định cư
        </h6>
    </div>
    <div class="card-body">
        <?php if ($model->isNewRecord): ?>
            <div class="alert alert-secondary mb-0">
                <i class="fa fa-info-circle me-1"></i> Căn hộ / nền đất mới tạo chưa được chọn vào dự án nào.
            </div>
        <?php elseif (empty($selections) && empty($rpRecords)): ?>
            <div class="alert alert-secondary mb-0">
                <i class="fa fa-info-circle me-1"></i> Hiện tại chưa có dự án nào lựa chọn <?= $unitLabel ?> này.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-vcenter table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" style="width: 50px;">STT</th>
                            <th>Tên dự án</th>
                            <th>Mã dự án</th>
                            <th>Đợt đăng ký</th>
                            <th class="text-center" style="width: 160px;">Tình trạng bốc thăm</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $stt = 0;
                        foreach ($selections as $item): 
                            $stt++;
                            $daDacBiet = ($item['duan_dacbiet'] === true || $item['duan_dacbiet'] === 't' || $item['duan_dacbiet'] == 1 || $item['duan_dacbiet'] === '1');
                            $itemIsBocTham = $isBocTham; // Unit-level lottery flag
                        ?>
                            <tr class="<?= $itemIsBocTham ? 'table-success bg-opacity-25' : '' ?>">
                                <td class="text-center fw-semibold"><?= $stt ?></td>
                                <td>
                                    <?php if (!empty($item['duan_id'])): ?>
                                        <?= Html::a(
                                            '<strong class="text-primary">' . Html::encode($item['duan_ten']) . '</strong> <i class="fa fa-external-link-alt small text-muted ms-1"></i>',
                                            ['/quanly/duan-dtc/view', 'id' => $item['duan_id']],
                                            [
                                                'target' => '_blank',
                                                'data-pjax' => '0',
                                                'title' => 'Xem chi tiết dự án (mở cửa sổ mới)',
                                                'class' => 'text-decoration-none'
                                            ]
                                        ) ?>
                                    <?php else: ?>
                                        <strong class="text-primary"><?= Html::encode($item['duan_ten']) ?></strong>
                                    <?php endif; ?>
                                    <?php if ($daDacBiet): ?>
                                        <span class="badge bg-warning text-dark ms-1" title="Dự án đặc biệt">
                                            <i class="fa fa-star me-1"></i>Đặc biệt
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <code><?= Html::encode($item['duan_ma'] ?: '-') ?></code>
                                </td>
                                <td>
                                    <?php if (!empty($item['dot_id'])): ?>
                                        <?= Html::a(
                                            '<i class="fa fa-layer-group me-1"></i>' . Html::encode($item['dot_ten'] ?: ('Đợt #' . $item['dot_id'])) . ' <i class="fa fa-external-link-alt small text-muted ms-1"></i>',
                                            ['/quanly/dot-dangky/select-ccktdc', 'id' => $item['dot_id']],
                                            [
                                                'target' => '_blank',
                                                'data-pjax' => '0',
                                                'title' => 'Xem bước chọn căn hộ/nền đất của đợt này (mở cửa sổ mới)',
                                                'class' => 'text-primary fw-semibold text-decoration-none'
                                            ]
                                        ) ?>
                                    <?php else: ?>
                                        <i class="fa fa-layer-group text-muted me-1"></i>
                                        <?= Html::encode($item['dot_ten'] ?: ('Đợt #' . $item['dot_id'])) ?>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($itemIsBocTham): ?>
                                        <span class="badge bg-success px-2 py-1">
                                            <i class="fa fa-check-circle me-1"></i>Đã bốc thăm
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary px-2 py-1">
                                            <i class="fa fa-clock me-1"></i>Chưa bốc thăm
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                        <?php 
                        // Trường hợp có trong resettlement_process mà không có trong selections
                        foreach ($rpRecords as $rp):
                            $alreadyListed = false;
                            foreach ($selections as $sel) {
                                if ($sel['dot_id'] == $rp['dot_id']) {
                                    $alreadyListed = true;
                                    break;
                                }
                            }
                            if ($alreadyListed) continue;
                            $stt++;
                            $daDacBiet = ($rp['duan_dacbiet'] === true || $rp['duan_dacbiet'] === 't' || $rp['duan_dacbiet'] == 1 || $rp['duan_dacbiet'] === '1');
                        ?>
                            <tr class="table-success bg-opacity-25">
                                <td class="text-center fw-semibold"><?= $stt ?></td>
                                <td>
                                    <?php if (!empty($rp['duan_id'])): ?>
                                        <?= Html::a(
                                            '<strong class="text-primary">' . Html::encode($rp['duan_ten'] ?: ('Dự án #' . $rp['duan_id'])) . '</strong> <i class="fa fa-external-link-alt small text-muted ms-1"></i>',
                                            ['/quanly/duan-dtc/view', 'id' => $rp['duan_id']],
                                            [
                                                'target' => '_blank',
                                                'data-pjax' => '0',
                                                'title' => 'Xem chi tiết dự án (mở cửa sổ mới)',
                                                'class' => 'text-decoration-none'
                                            ]
                                        ) ?>
                                    <?php else: ?>
                                        <strong class="text-primary"><?= Html::encode($rp['duan_ten'] ?: 'Dự án #' . $rp['duan_id']) ?></strong>
                                    <?php endif; ?>
                                    <?php if ($daDacBiet): ?>
                                        <span class="badge bg-warning text-dark ms-1">
                                            <i class="fa fa-star me-1"></i>Đặc biệt
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <code><?= Html::encode($rp['duan_ma'] ?: '-') ?></code>
                                </td>
                                <td>
                                    <?php if (!empty($rp['dot_id'])): ?>
                                        <?= Html::a(
                                            '<i class="fa fa-layer-group me-1"></i>' . Html::encode($rp['dot_ten'] ?: ('Đợt #' . $rp['dot_id'])) . ' <i class="fa fa-external-link-alt small text-muted ms-1"></i>',
                                            ['/quanly/dot-dangky/select-ccktdc', 'id' => $rp['dot_id']],
                                            [
                                                'target' => '_blank',
                                                'data-pjax' => '0',
                                                'title' => 'Xem bước chọn căn hộ/nền đất của đợt này (mở cửa sổ mới)',
                                                'class' => 'text-primary fw-semibold text-decoration-none'
                                            ]
                                        ) ?>
                                    <?php else: ?>
                                        <i class="fa fa-layer-group text-muted me-1"></i>
                                        <?= Html::encode($rp['dot_ten'] ?: ('Đợt #' . $rp['dot_id'])) ?>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-success px-2 py-1">
                                        <i class="fa fa-check-circle me-1"></i>Đã bốc thăm
                                    </span>
                                </td>
                                <td>
                                    <?php if (!empty($rp['ho_ten'])): ?>
                                        <div class="fw-bold text-dark">
                                            <i class="fa fa-user text-success me-1"></i><?= Html::encode($rp['ho_ten']) ?>
                                        </div>
                                        <?php if (!empty($rp['ho_cccd'])): ?>
                                            <div class="small text-muted">CCCD: <?= Html::encode($rp['ho_cccd']) ?></div>
                                        <?php endif; ?>
                                        <?php if (!empty($rp['ho_sdt'])): ?>
                                            <div class="small text-muted">SĐT: <?= Html::encode($rp['ho_sdt']) ?></div>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-muted fst-italic">Chưa có thông tin</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($isBocTham && (!empty($chuHoTen) || !empty($chuHoCccd) || !empty($chuHoDiachi) || !empty($chuHoGiaitoa))): ?>
                <div class="mt-3 p-3 bg-light rounded border">
                    <h6 class="fw-bold text-success mb-2">
                        <i class="fa fa-house-user me-1"></i> Chi tiết hộ dân được bố trí (Đã bốc thăm):
                    </h6>
                    <div class="row g-2">
                        <div class="col-md-3">
                            <span class="text-muted small d-block">Họ và tên:</span>
                            <strong><?= Html::encode($chuHoTen ?: '-') ?></strong>
                        </div>
                        <div class="col-md-3">
                            <span class="text-muted small d-block">Số CCCD / CMND:</span>
                            <span><?= Html::encode($chuHoCccd ?: '-') ?></span>
                        </div>
                        <div class="col-md-3">
                            <span class="text-muted small d-block">Số điện thoại:</span>
                            <span><?= Html::encode($chuHoSdt ?: '-') ?></span>
                        </div>
                        <div class="col-md-3">
                            <span class="text-muted small d-block">Địa chỉ giải tỏa:</span>
                            <span><?= Html::encode($chuHoGiaitoa ?: '-') ?></span>
                        </div>
                        <?php if (!empty($chuHoDiachi)): ?>
                            <div class="col-md-12 mt-2">
                                <span class="text-muted small d-block">Địa chỉ thường trú:</span>
                                <span><?= Html::encode($chuHoDiachi) ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

        <?php endif; ?>
    </div>
</div>
