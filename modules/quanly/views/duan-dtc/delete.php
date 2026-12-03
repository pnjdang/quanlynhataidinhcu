<?php
use yii\helpers\Html;
use kartik\form\ActiveForm;

$dotCount = isset($dotCount) ? (int) $dotCount : 0;
$canhoCount = isset($canhoCount) ? (int) $canhoCount : 0;
$nendatCount = isset($nendatCount) ? (int) $nendatCount : 0;
?>

<?php $form = ActiveForm::begin(); ?>
<h6>Bạn chắc chắn muốn xóa Dự án đầu tư công "<?= Html::encode($model->ten) ?>"?</h6>
<?php if ($dotCount > 0 || $canhoCount > 0 || $nendatCount > 0): ?>
    <div class="alert alert-warning small mt-3 mb-0">
        <i class="fa fa-exclamation-triangle me-1"></i>
        Dự án này hiện có <strong><?= $dotCount ?> đợt đăng ký</strong> đang gắn <strong><?= $canhoCount ?> căn hộ</strong> và <strong><?= $nendatCount ?> nền đất</strong>.
        Khi xác nhận xóa, hệ thống sẽ tự động <strong>gỡ căn hộ/nền đất ra khỏi từng đợt → xóa các đợt liên quan → xóa dự án</strong> để tránh dữ liệu sai lệch còn tồn tại.
    </div>
<?php endif; ?>
<?php ActiveForm::end(); ?>

