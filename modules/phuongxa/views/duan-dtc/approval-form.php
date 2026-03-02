<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\modules\services\QuytrinhService;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\commons\models\ResettlementProcess */

// Lấy danh sách trạng thái từ Service
$statuses = QuytrinhService::getStatusStep4();

// Map trạng thái sang tiếng Việt để hiển thị đẹp hơn
$statusLabels = [
    'awaitingApproval' => 'Chờ phê duyệt',
    'contractSigning' => 'Ký hợp đồng',
    'rejected' => 'Từ chối',
    'cancelled' => 'Đã hủy',
    'completed' => 'Hoàn thành',
    'approved' => 'Đã phê duyệt'
];

$options = [];
foreach ($statuses as $status) {
    $options[$status] = isset($statusLabels[$status]) ? $statusLabels[$status] : $status;
}
?>

<div class="approval-form">
    <?php $form = ActiveForm::begin([
        'options' => ['enctype' => 'multipart/form-data']
    ]); ?>

    <div class="mb-3">
        <label class="form-label">Trạng thái xử lý</label>
        <?= Html::dropDownList('status', $model->status, $options, ['class' => 'form-select']) ?>
    </div>

    <div class="mb-3">
        <label class="form-label">Tài liệu đính kèm (nếu có)</label>
        <?= Html::fileInput('file_attach[]', null, ['class' => 'form-control', 'multiple' => true]) ?>
        
        <?php if (!empty($existingFiles)): ?>
            <div class="mt-2">
                <label class="form-label small text-muted">File đã tải lên:</label>
                <ul class="list-group list-group-flush">
                    <?php foreach ($existingFiles as $file): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-1" id="file-item-<?= $file->id ?>">
                            <a href="<?= Url::to(['download-file', 'id' => $file->id]) ?>" target="_blank" class="text-decoration-none">
                                <i class="fa fa-paperclip me-1"></i> <?= Html::encode($file->file_name) ?>
                            </a>
                            <button type="button" class="btn btn-sm btn-outline-danger border-0 btn-delete-file" data-id="<?= $file->id ?>" title="Xóa file">
                                <i class="fa fa-times"></i>
                            </button>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>

    <div class="modal-footer" style="padding-right: 0; padding-bottom: 0;">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
        <?= Html::submitButton('Lưu lại', ['class' => 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

    <script>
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
    </script>
</div>