<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\modules\services\QuytrinhService;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\commons\models\ResettlementProcess */

$statusLabels = [
    'awaitingApproval' => 'Chờ phê duyệt',
    'contractSigning' => 'Ký hợp đồng',
    'rejected' => 'Từ chối',
    'cancelled' => 'Đã hủy',
    'completed' => 'Hoàn thành'
];

$isLocked = in_array($model->status, ['contractSigning', 'rejected', 'cancelled', 'completed']);
?>

<div class="approval-form">
    <?php $form = ActiveForm::begin(); ?>

    <div class="mb-3">
        <label class="form-label">Trạng thái hiện tại:</label>
        <div class="form-control-plaintext fw-bold text-primary">
            <?= isset($statusLabels[$model->status]) ? $statusLabels[$model->status] : $model->status ?>
        </div>
    </div>

    <div class="modal-footer" style="padding-right: 0; padding-bottom: 0;">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
        <?php if (!$isLocked): ?>
            <button type="submit" name="status" value="rejected" class="btn btn-danger" onclick="return confirm('Bạn có chắc chắn muốn từ chối? Hồ sơ sẽ bị khóa sau khi thực hiện.')">
                <i class="fa fa-times"></i> Từ chối
            </button>
            <button type="submit" name="status" value="contractSigning" class="btn btn-primary" onclick="return confirm('Bạn có chắc chắn muốn phê duyệt? Hồ sơ sẽ chuyển sang bước ký hợp đồng và bị khóa.')">
                <i class="fa fa-check"></i> Phê duyệt
            </button>
        <?php elseif ($model->status == 'contractSigning'): ?>
            <button type="button" class="btn btn-success" disabled>Đã phê duyệt và không thể cập nhật nữa</button>
        <?php else: ?>
            <button type="button" class="btn btn-secondary" disabled>Đã khóa (<?= isset($statusLabels[$model->status]) ? $statusLabels[$model->status] : $model->status ?>)</button>
        <?php endif; ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>