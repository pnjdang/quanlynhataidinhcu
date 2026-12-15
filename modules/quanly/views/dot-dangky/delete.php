<?php
use yii\helpers\Html;
use kartik\form\ActiveForm;

$blocked = !empty($blocked);
$bocthamSummary = isset($bocthamSummary) && is_array($bocthamSummary) ? $bocthamSummary : [];
$canhoCount = isset($canhoCount) ? (int) $canhoCount : 0;
$nendatCount = isset($nendatCount) ? (int) $nendatCount : 0;
$fileCount = isset($fileCount) ? (int) $fileCount : 0;
?>

<?php if ($blocked): ?>
    <?php
    $btChCount = (int) ($bocthamSummary['canho_count'] ?? 0);
    $btNdCount = (int) ($bocthamSummary['nendat_count'] ?? 0);
    $sampleCodes = [];
    foreach (($bocthamSummary['canho_items'] ?? []) as $it) {
        $sampleCodes[] = 'Căn hộ ' . ($it['sohieu_can'] ?: ('#' . $it['id']));
    }
    foreach (($bocthamSummary['nendat_items'] ?? []) as $it) {
        $sampleCodes[] = 'Nền đất ' . ($it['sohieu_can'] ?: ('#' . $it['id']));
    }
    $totalSample = count($sampleCodes);
    $displayCodes = array_slice($sampleCodes, 0, 10);
    ?>
    <div class="alert alert-danger mb-3">
        <div class="fw-bold mb-1">
            <i class="fa fa-exclamation-circle me-1"></i>
            Chưa thể xóa Đợt đăng ký "<?= Html::encode($model->ten) ?>"!
        </div>
        <p class="mb-2">
            Đợt đăng ký này hiện đã có
            <?php if ($btChCount > 0): ?><strong><?= $btChCount ?> căn hộ</strong><?php endif; ?>
            <?php if ($btChCount > 0 && $btNdCount > 0): ?> và <?php endif; ?>
            <?php if ($btNdCount > 0): ?><strong><?= $btNdCount ?> nền đất</strong><?php endif; ?>
            thực hiện <strong>bốc thăm</strong> (hoặc đã ban hành QĐ bố trí) trong đợt.
        </p>
        <p class="mb-0">
            <strong>Hướng dẫn:</strong> Nếu muốn xóa đợt đăng ký này, vui lòng vào <strong>Bước 3 (Bốc thăm &amp; Ban hành QĐ)</strong> để bỏ hết trạng thái bốc thăm của toàn bộ căn hộ/nền đất trong đợt trước khi thực hiện xóa.
        </p>
    </div>

    <?php if (!empty($displayCodes)): ?>
        <div class="small text-muted">
            <div class="fw-semibold mb-1">Các căn hộ/nền đất đang ghi nhận bốc thăm trong đợt:</div>
            <div class="d-flex flex-wrap gap-1">
                <?php foreach ($displayCodes as $code): ?>
                    <span class="badge bg-warning text-dark"><?= Html::encode($code) ?></span>
                <?php endforeach; ?>
                <?php if ($totalSample > 10): ?>
                    <span class="badge bg-secondary">+<?= $totalSample - 10 ?> mục khác</span>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
<?php else: ?>
    <?php $form = ActiveForm::begin(); ?>
    <h6 class="mb-2">Bạn chắc chắn muốn xóa Đợt đăng ký "<strong><?= Html::encode($model->ten) ?></strong>"?</h6>
    <div class="alert alert-warning small mt-3 mb-0">
        <i class="fa fa-exclamation-triangle me-1"></i>
        Đợt đăng ký này chưa có căn hộ/nền đất nào bốc thăm nên có thể xóa an toàn. Khi xác nhận xóa, hệ thống sẽ tự động làm sạch toàn bộ dữ liệu Bước 1 &amp; Bước 2 của đợt:
        <ul class="mb-0 mt-1 ps-3">
            <li>Gỡ <strong><?= $canhoCount ?> căn hộ</strong> và <strong><?= $nendatCount ?> nền đất</strong> đã chọn ra khỏi đợt (không ảnh hưởng dữ liệu hoặc lưu vết của các dự án/đợt khác).</li>
            <?php if ($fileCount > 0): ?>
                <li>Xóa <strong><?= $fileCount ?> tài liệu đính kèm</strong> và thông báo phát sinh của đợt này.</li>
            <?php endif; ?>
            <li>Cập nhật lại số liệu thống kê, tránh tồn đọng dữ liệu sai lệch.</li>
        </ul>
    </div>
    <?php ActiveForm::end(); ?>
<?php endif; ?>

