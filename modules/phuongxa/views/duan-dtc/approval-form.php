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
$hasFiles = !empty($existingFiles);
?>

<div class="approval-form">
    <?php $form = ActiveForm::begin([
        'options' => ['enctype' => 'multipart/form-data', 'id' => 'approval-form-submit']
    ]); ?>

    <div class="mb-3">
        <label class="form-label">Trạng thái hiện tại:</label>
        <div class="form-control-plaintext fw-bold text-primary">
            <?= isset($statusLabels[$model->status]) ? $statusLabels[$model->status] : $model->status ?>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Tài liệu đính kèm (Quyết định, Biên bản...)</label>
        <?= Html::fileInput('file_attach[]', null, ['class' => 'form-control', 'multiple' => true, 'id' => 'file-input']) ?>
        
        <?php if (!empty($existingFiles)): ?>
            <div class="mt-2">
                <label class="form-label small text-muted">File đã tải lên:</label>
                <ul class="list-group list-group-flush">
                    <?php foreach ($existingFiles as $file): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-1" id="file-item-<?= $file->id ?>">
                            <a href="<?= Url::to(['download-file', 'id' => $file->id]) ?>" target="_blank" class="text-decoration-none">
                                <i class="fa fa-paperclip me-1"></i> <?= Html::encode($file->file_name) ?>
                            </a>
                            <?php if (!$isLocked): ?>
                            <button type="button" class="btn btn-sm btn-outline-danger border-0 btn-delete-file" data-id="<?= $file->id ?>" title="Xóa file">
                                <i class="fa fa-times"></i>
                            </button>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>

    <div class="modal-footer" style="padding-right: 0; padding-bottom: 0;">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
        <?php if (!$isLocked): ?>
            <button type="button" id="btn-reject" class="btn btn-danger">
                <i class="fa fa-times"></i> Từ chối
            </button>
            <button type="button" id="btn-approve" class="btn btn-primary">
                <i class="fa fa-check"></i> Phê duyệt
            </button>
        <?php elseif ($model->status == 'contractSigning'): ?>
            <button type="button" class="btn btn-success" disabled>Đã phê duyệt và không thể cập nhật nữa</button>
        <?php else: ?>
            <button type="button" class="btn btn-secondary" disabled>Đã khóa (<?= isset($statusLabels[$model->status]) ? $statusLabels[$model->status] : $model->status ?>)</button>
        <?php endif; ?>
    </div>

    <?php ActiveForm::end(); ?>

    <script>
        // Xử lý xóa file
        $('.btn-delete-file').on('click', function() {
            var fileId = $(this).data('id');
            if(confirm('Bạn có chắc chắn muốn xóa file này?')) {
                $.post('<?= Url::to(['delete-file']) ?>?id=' + fileId, function(data) {
                    if(data.success) {
                        $('#file-item-' + fileId).remove();
                    } else {
                        alert('Xóa thất bại: ' + (data.message || 'Lỗi không xác định'));
                    }
                });
            }
        });

        // Xử lý nút Từ chối
        $('#btn-reject').on('click', function() {
            if (confirm('Bạn có chắc chắn muốn từ chối? Hồ sơ sẽ bị khóa sau khi thực hiện.')) {
                var form = $('#approval-form-submit');
                $('<input>').attr({
                    type: 'hidden',
                    name: 'status',
                    value: 'rejected'
                }).appendTo(form);
                form.submit();
            }
        });

        // Xử lý nút Phê duyệt
        $('#btn-approve').on('click', function() {
            var hasNewFiles = $('#file-input').get(0).files.length > 0;
            var hasExistingFiles = $('.list-group-item').length > 0;

            if (!hasNewFiles && !hasExistingFiles) {
                alert('Vui lòng đính kèm tài liệu trước khi phê duyệt!');
                return false;
            }

            if (confirm('Bạn có chắc chắn muốn phê duyệt? Hồ sơ sẽ chuyển sang bước ký hợp đồng và bị khóa. Không thể cập nhật lại tài liệu sau bước này.')) {
                // Tạo hidden input để gửi status=contractSigning
                var form = $('#approval-form-submit');
                $('<input>').attr({
                    type: 'hidden',
                    name: 'status',
                    value: 'contractSigning'
                }).appendTo(form);
                
                form.submit();
            }
        });
    </script>
</div>