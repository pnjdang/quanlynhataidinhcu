<?php
use yii\helpers\Html;
use kartik\form\ActiveForm;

$canhoCount = isset($canhoCount) ? (int) $canhoCount : 0;
$nendatCount = isset($nendatCount) ? (int) $nendatCount : 0;
?>

<?php $form = ActiveForm::begin(); ?>
<h6>Bạn chắc chắn muốn xóa Đợt đăng ký "<?= Html::encode($model->ten) ?>"?</h6>
<?php if ($canhoCount > 0 || $nendatCount > 0): ?>
    <div class="alert alert-warning small mt-3 mb-0">
        <i class="fa fa-exclamation-triangle me-1"></i>
        Đợt đăng ký này đang gắn <strong><?= $canhoCount ?> căn hộ</strong> và <strong><?= $nendatCount ?> nền đất</strong>.
        Khi xác nhận xóa, hệ thống sẽ <strong>gỡ toàn bộ căn hộ/nền đất ra khỏi đợt trước</strong> rồi mới xóa đợt để tránh dữ liệu sai lệch.
    </div>
<?php endif; ?>
<?php ActiveForm::end(); ?>

