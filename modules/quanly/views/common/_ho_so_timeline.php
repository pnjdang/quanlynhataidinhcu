<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use yii\db\Query;
use app\modules\commons\models\SysFiles;
use app\modules\quanly\models\CanHo;
use app\modules\quanly\models\NenDat;
use app\modules\quanly\models\DotDangky;

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\CanHo|app\modules\quanly\models\NenDat */
/* @var $type string */
/* @var $isModal bool */

$isNenDat = ($type === 'nendat' || $model instanceof NenDat);
$isModal = !empty($isModal);
$ctrlPrefix = $isNenDat ? '/quanly/nen-dat' : '/quanly/can-ho';
$unitCode = !empty($model->sohieu_can) ? $model->sohieu_can : ('#' . $model->id);
$madinhdanh = $isNenDat ? $model->nd_madinhdanh : $model->ch_madinhdanh;

// Chặng 1 files (Tài liệu chung của căn/nền)
$stage1Files = SysFiles::find()
    ->where(['object_id' => $model->id])
    ->andWhere(['object_type' => $isNenDat ? [NenDat::class, 'app\modules\quanly\models\NenDat', 'NenDat'] : [CanHo::class, 'app\modules\quanly\models\CanHo', 'CanHo']])
    ->andWhere(['group_code' => $isNenDat ? 'NEN_DAT_TAILIEU' : 'CAN_HO_TAILIEU'])
    ->orderBy(['id' => SORT_ASC])
    ->all();

// Chặng 2: Đợt đăng ký & Dự án ĐTC liên quan + files Đợt ĐK
$dotTable = $isNenDat ? 'dot_nendat' : 'dot_canho';
$fkCol = $isNenDat ? 'nendat_id' : 'canho_id';
$linkedDots = (new Query())
    ->select(['d.id', 'd.ten', 'd.thoihan', 'da.ten AS ten_duan', 'da.chudautu'])
    ->from([$dotTable . ' j'])
    ->innerJoin('dot_dangky d', 'd.id = j.dot_id AND d.status = 1')
    ->innerJoin('duan_dtc da', 'da.id = d.duan_id AND da.status = 1')
    ->where(['j.' . $fkCol => $model->id, 'j.status' => 1])
    ->orderBy(['d.id' => SORT_DESC])
    ->all();
$dotIds = ArrayHelper::getColumn($linkedDots, 'id');
$stage2Files = empty($dotIds) ? [] : SysFiles::find()
    ->where(['object_id' => $dotIds, 'object_type' => [DotDangky::class, 'DotDangky']])
    ->orderBy(['id' => SORT_ASC])
    ->all();

// Chặng 3: Bốc thăm & Chủ hộ + files minh chứng bốc thăm
$isBoctham = in_array($model->trangthai_boctham, [true, 1, '1', 't', 'true'], true);
$chuhoNames = !empty($model->chuHos)
    ? array_values(array_filter(ArrayHelper::getColumn($model->chuHos, 'hoten')))
    : (!empty($model->chuho_1) ? [$model->chuho_1] : []);
$stage3Files = $model->getBocThamFiles();

// Chặng 4: Quyết định bố trí + files từng QĐ + QĐ hủy (nếu có)
$qds = $model->qdDieuChinhs ?? [];
$hasQd = !empty($qds) || in_array((int) $model->tiendo_id, [2, 3], true);
$isQdHuy = in_array($model->qd_khong_sudung, [true, 1, '1', 't', 'true'], true);
$qdHuyFiles = $model->getQdHuyFiles();

// Chặng 5: Hợp đồng & Bàn giao + files hợp đồng
$tdId = (int) ($model->tiendo_id ?: 1);
$isDaBanGiao = ($tdId === 2);
$isDaChuyenHd = in_array($model->da_chuyen_hd, [true, 1, '1', 't', 'true'], true) || in_array($tdId, [2, 3], true);
$stage5Files = $model->getHopDongFiles();

// Xác định trạng thái 5 chặng: 'done' | 'active' | 'warning' | 'pending'
$stages = [
    1 => [
        'num' => 1,
        'title' => 'Khởi tạo quỹ',
        'sub' => $isNenDat ? 'Khu HTKT / Nền đất' : 'Chung cư / Căn hộ',
        'status' => 'done',
    ],
    2 => [
        'num' => 2,
        'title' => 'Phân bổ Đợt ĐK',
        'sub' => !empty($linkedDots) ? count($linkedDots) . ' đợt đăng ký' : 'Chưa gắn đợt',
        'status' => !empty($linkedDots) ? 'done' : ($isBoctham || $hasQd ? 'done' : 'active'),
    ],
    3 => [
        'num' => 3,
        'title' => 'Bốc thăm & Chủ hộ',
        'sub' => $isBoctham ? 'Đã bốc thăm' : 'Chưa bốc thăm',
        'status' => $isBoctham ? 'done' : (!empty($linkedDots) ? 'active' : 'pending'),
    ],
    4 => [
        'num' => 4,
        'title' => 'Ban hành QĐ bố trí',
        'sub' => $isQdHuy ? 'Đang chờ hoàn trả' : ($hasQd ? (count($qds) . ' Quyết định') : 'Chưa ban hành'),
        'status' => $isQdHuy ? 'warning' : ($isDaChuyenHd ? 'done' : ($isBoctham ? 'active' : 'pending')),
    ],
    5 => [
        'num' => 5,
        'title' => 'Hợp đồng & Bàn giao',
        'sub' => $isDaBanGiao ? 'Đã bàn giao' : ($isDaChuyenHd ? 'Đang làm HĐ' : 'Chờ chuyển HS'),
        'status' => $isDaBanGiao ? 'done' : ($isDaChuyenHd ? 'active' : 'pending'),
    ],
];

$renderFileList = function ($files, $downloadRoute) {
    if (empty($files)) {
        return '<div class="small text-muted fst-italic">Chưa có tệp đính kèm</div>';
    }
    $html = '<div class="d-flex flex-wrap gap-1 mt-1">';
    foreach ($files as $f) {
        $html .= Html::a(
            '<i class="fa fa-paperclip me-1"></i>' . Html::encode($f->file_name),
            Url::to([$downloadRoute, 'id' => $f->id]),
            [
                'target' => '_blank',
                'data-pjax' => 0,
                'class' => 'badge bg-light text-primary border border-primary-subtle text-decoration-none fw-normal px-2 py-1 text-truncate',
                'style' => 'max-width: 240px;',
                'title' => $f->file_name,
            ]
        );
    }
    $html .= '</div>';
    return $html;
};
?>

<div class="card border shadow-sm mb-4 ho-so-timeline-card">
    <div class="card-header bg-white border-bottom py-2 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h6 class="mb-0 fw-bold text-primary">
            <i class="fa fa-route me-2"></i>Lộ trình xử lý hồ sơ &amp; Tài liệu từng chặng
            <span class="text-muted fw-normal small ms-1">(<?= Html::encode(($isNenDat ? 'Nền đất ' : 'Căn hộ ') . $unitCode . ($madinhdanh ? " — #$madinhdanh" : '')) ?>)</span>
        </h6>
        <div class="d-flex align-items-center gap-2">
            <span class="badge <?= $isDaBanGiao ? 'bg-success' : ($isDaChuyenHd ? 'bg-primary' : 'bg-secondary') ?> text-white px-2 py-1">
                Hiện tại: <?= Html::encode($model->tiendo ? $model->tiendo->ten : 'Chưa bố trí') ?>
            </span>
            <?php if ($isQdHuy): ?>
                <span class="badge bg-danger text-white px-2 py-1"><i class="fa fa-undo me-1"></i>Chờ xác nhận hoàn trả QĐ</span>
            <?php endif; ?>
        </div>
    </div>

    <div class="card-body">
        <!-- Thanh tiến trình 5 chặng ngang -->
        <div class="timeline-stepper mb-4">
            <?php foreach ($stages as $st):
                $cls = 'step-' . $st['status'];
                $icon = $st['status'] === 'done' ? 'fa-check' : ($st['status'] === 'warning' ? 'fa-exclamation' : ($st['status'] === 'active' ? 'fa-spinner' : 'fa-circle'));
            ?>
                <div class="timeline-step <?= $cls ?>">
                    <div class="step-circle">
                        <?php if ($st['status'] === 'done'): ?>
                            <i class="fa fa-check"></i>
                        <?php elseif ($st['status'] === 'warning'): ?>
                            <i class="fa fa-exclamation"></i>
                        <?php else: ?>
                            <?= $st['num'] ?>
                        <?php endif; ?>
                    </div>
                    <div class="step-title"><?= Html::encode($st['title']) ?></div>
                    <div class="step-sub"><?= Html::encode($st['sub']) ?></div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Chi tiết 5 chặng kèm tệp đính kèm -->
        <div class="row g-3">
            <!-- Chặng 1 -->
            <div class="col-md-6 col-xl-4">
                <div class="p-3 rounded border h-100 bg-light-subtle stage-box stage-<?= $stages[1]['status'] ?>">
                    <div class="fw-bold text-dark mb-1"><span class="badge bg-primary me-1">1</span> Khởi tạo &amp; Quản lý quỹ</div>
                    <div class="small text-muted mb-2">
                        <?php if ($isNenDat): ?>
                            Khu HTKT: <strong><?= Html::encode($model->khuTdc->ten_khu ?? '-') ?></strong><br>
                            Địa bàn: <strong><?= Html::encode($model->phuongxa->ten ?? ($model->khuTdc->phuongxa->ten ?? '-')) ?></strong>
                        <?php else: ?>
                            Chung cư: <strong><?= Html::encode($model->chungcu->ten_chungcu ?? '-') ?></strong><br>
                            Địa bàn: <strong><?= Html::encode($model->chungcu->phuongxa->ten ?? '-') ?></strong>
                        <?php endif; ?>
                    </div>
                    <div class="small fw-semibold text-secondary">Tài liệu quỹ gốc:</div>
                    <?= $renderFileList($stage1Files, $ctrlPrefix . '/download-file') ?>
                </div>
            </div>

            <!-- Chặng 2 -->
            <div class="col-md-6 col-xl-4">
                <div class="p-3 rounded border h-100 bg-light-subtle stage-box stage-<?= $stages[2]['status'] ?>">
                    <div class="fw-bold text-dark mb-1"><span class="badge bg-primary me-1">2</span> Phân bổ vào Đợt đăng ký TĐC</div>
                    <div class="small text-muted mb-2">
                        <?php if (!empty($linkedDots)): ?>
                            <?php foreach ($linkedDots as $d): ?>
                                <div class="mb-1">
                                    • <a href="<?= Url::to(['/quanly/dot-dangky/view', 'id' => $d['id']]) ?>" target="_blank" class="fw-semibold text-decoration-none"><?= Html::encode($d['ten']) ?></a>
                                    <?= !empty($d['ten_duan']) ? '<div class="ps-2 text-muted">DA: ' . Html::encode($d['ten_duan']) . '</div>' : '' ?>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <span class="fst-italic">Chưa phân bổ vào Đợt đăng ký nào</span>
                        <?php endif; ?>
                    </div>
                    <div class="small fw-semibold text-secondary">Văn bản Đợt đăng ký:</div>
                    <?= $renderFileList($stage2Files, '/quanly/dot-dangky/download-file') ?>
                </div>
            </div>

            <!-- Chặng 3 -->
            <div class="col-md-6 col-xl-4">
                <div class="p-3 rounded border h-100 bg-light-subtle stage-box stage-<?= $stages[3]['status'] ?>">
                    <div class="fw-bold text-dark mb-1"><span class="badge bg-primary me-1">3</span> Bốc thăm &amp; Chủ hộ</div>
                    <div class="small text-muted mb-2">
                        Trạng thái: <strong class="<?= $isBoctham ? 'text-success' : '' ?>"><?= $isBoctham ? 'Đã bốc thăm' : 'Chưa bốc thăm' ?></strong>
                        <?= !empty($model->ngay_boctham) ? ' (' . Yii::$app->formatter->asDatetime($model->ngay_boctham, 'php:d/m/Y H:i') . ')' : '' ?><br>
                        Chủ hộ: <strong><?= !empty($chuhoNames) ? Html::encode(implode(', ', $chuhoNames)) : 'Chưa cập nhật' ?></strong>
                    </div>
                    <div class="small fw-semibold text-secondary">Minh chứng bốc thăm:</div>
                    <?= $renderFileList($stage3Files, $ctrlPrefix . '/download-file') ?>
                </div>
            </div>

            <!-- Chặng 4 -->
            <div class="col-md-6">
                <div class="p-3 rounded border h-100 bg-light-subtle stage-box stage-<?= $stages[4]['status'] ?>">
                    <div class="fw-bold text-dark mb-1">
                        <span class="badge bg-primary me-1">4</span> Ban hành Quyết định bố trí
                        <?php if ($model->qdBanHanhPhuongXa): ?>
                            <span class="badge bg-light text-dark border ms-1 fw-normal">Bởi: <?= Html::encode($model->qdBanHanhPhuongXa->ten) ?></span>
                        <?php endif; ?>
                    </div>
                    <?php if (!empty($qds)): ?>
                        <ul class="list-unstyled small mb-2">
                            <?php foreach ($qds as $idx => $qd): ?>
                                <li class="mb-2 pb-1 border-bottom border-light-subtle">
                                    <div>
                                        <span class="badge <?= $idx === 0 ? 'bg-primary' : 'bg-info' ?> text-white"><?= $idx === 0 ? 'Ban đầu' : 'ĐC/BS' ?></span>
                                        <strong><?= Html::encode($qd->so_qd) ?></strong>
                                        <?= $qd->ngay_qd ? ' — ' . Html::encode($qd->formatDisplayDate()) : '' ?>
                                        <?= $qd->noi_ban_hanh ? ' (' . Html::encode($qd->noi_ban_hanh) . ')' : '' ?>
                                    </div>
                                    <?= $renderFileList($qd->files ?? [], $ctrlPrefix . '/download-file') ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <div class="small text-muted fst-italic mb-2">Chưa có Quyết định bố trí được lưu.</div>
                    <?php endif; ?>

                    <?php if ($isQdHuy): ?>
                        <div class="alert alert-danger py-2 px-2 mb-0 small">
                            <strong><i class="fa fa-ban me-1"></i>Đang đánh dấu QĐ không sử dụng nữa:</strong>
                            VB <?= Html::encode($model->so_qd_huy_botri) ?>
                            <?= $renderFileList($qdHuyFiles, $ctrlPrefix . '/download-file') ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Chặng 5 -->
            <div class="col-md-6">
                <div class="p-3 rounded border h-100 bg-light-subtle stage-box stage-<?= $stages[5]['status'] ?>">
                    <div class="fw-bold text-dark mb-1">
                        <span class="badge bg-primary me-1">5</span> Hợp đồng &amp; Bàn giao cho người dân
                        <span class="badge bg-light text-dark border ms-1 fw-normal"><?= $isNenDat ? 'UBND Phường/Xã QL nền đất' : 'TT QLN&GĐXD' ?></span>
                    </div>
                    <div class="small text-muted mb-2">
                        Số HĐ: <strong><?= Html::encode($model->so_hd ?: 'Chưa nhập') ?></strong>
                        <?= $model->ngay_hd ? ' (Ngày: ' . Html::encode($model::formatDateDisplay($model->ngay_hd)) . ')' : '' ?><br>
                        Giá trị HĐ: <strong><?= is_numeric($model->giatri_hd) ? number_format($model->giatri_hd, 0, ',', '.') . ' đ' : '-' ?></strong>
                        — Đã thu: <strong><?= is_numeric($model->d_sotien_thu) ? number_format($model->d_sotien_thu, 0, ',', '.') . ' đ' : '-' ?></strong><br>
                        Ngày bàn giao: <strong><?= $model->ngay_bangiao ? Html::encode($model::formatDateDisplay($model->ngay_bangiao)) : ($isDaBanGiao ? 'Đã bàn giao' : 'Chưa bàn giao') ?></strong>
                    </div>
                    <div class="small fw-semibold text-secondary">Hợp đồng &amp; Biên bản bàn giao:</div>
                    <?= $renderFileList($stage5Files, $ctrlPrefix . '/download-file') ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$this->registerCss(<<<CSS
.timeline-stepper {
    display: flex;
    justify-content: space-between;
    position: relative;
    padding: 0 10px;
}
.timeline-stepper::before {
    content: "";
    position: absolute;
    top: 18px;
    left: 48px;
    right: 48px;
    height: 3px;
    background: #e2e8f0;
    z-index: 1;
}
.timeline-step {
    position: relative;
    z-index: 2;
    text-align: center;
    flex: 1;
    padding: 0 4px;
}
.timeline-step .step-circle {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    margin: 0 auto 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 13px;
    background: #f1f5f9;
    color: #64748b;
    border: 2px solid #cbd5e1;
}
.timeline-step.step-done .step-circle {
    background: #10b981;
    border-color: #059669;
    color: #fff;
}
.timeline-step.step-active .step-circle {
    background: #2563eb;
    border-color: #1d4ed8;
    color: #fff;
    box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.2);
}
.timeline-step.step-warning .step-circle {
    background: #ef4444;
    border-color: #dc2626;
    color: #fff;
}
.timeline-step .step-title { font-size: 12.5px; font-weight: 700; color: #1e293b; }
.timeline-step .step-sub { font-size: 11px; color: #64748b; margin-top: 2px; }
.stage-box.stage-done { border-left: 4px solid #10b981 !important; }
.stage-box.stage-active { border-left: 4px solid #2563eb !important; background: #eff6ff !important; }
.stage-box.stage-warning { border-left: 4px solid #ef4444 !important; background: #fef2f2 !important; }
.stage-box.stage-pending { border-left: 4px solid #cbd5e1 !important; }
@media (max-width: 767.98px) {
    .timeline-stepper { flex-direction: column; gap: 10px; }
    .timeline-stepper::before { display: none; }
    .timeline-step { display: flex; align-items: center; text-align: left; gap: 10px; }
    .timeline-step .step-circle { margin: 0; flex-shrink: 0; }
}
CSS);
?>
