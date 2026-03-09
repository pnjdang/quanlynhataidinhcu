<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use app\modules\services\QuytrinhService;
use app\modules\commons\models\ResettlementProcess;
use app\modules\commons\models\SysFiles;

/* @var $this yii\web\View */
/* @var $model app\modules\commons\models\ResettlementProcess */

// Lấy danh sách trạng thái bước 5
$statuses = QuytrinhService::getStatusStep5();
$allLabels = [
    'contractSigning' => 'Chờ ký hợp đồng',
    'contractSigned' => 'Đã ký hợp đồng',
    'cancelled' => 'Hủy hồ sơ',
    'allocated' => 'Đã phân bổ / Bàn giao'
];

$statusOptions = [];
foreach ($statuses as $status) {
    $statusOptions[$status] = $allLabels[$status] ?? $status;
}

// Fallback lấy file nếu controller chưa truyền xuống
if (!isset($existingFiles)) {
    $existingFiles = SysFiles::find()->where([
        'object_id' => $model->id,
        'object_type' => ResettlementProcess::class,
        'group_code' => 'KY_HOP_DONG'
    ])->all();
}

// Lấy thông tin tài sản (Căn hộ hoặc Nền đất) để hiển thị dữ liệu cũ
$asset = $model->canho ?? $model->nendat;
?>

<div class="hop-dong-form">
    <?php $form = ActiveForm::begin([
        'options' => ['enctype' => 'multipart/form-data']
    ]); ?>

    <div class="row">
        <div class="col-md-12 mb-3">
            <?= $form->field($model, 'status')->dropDownList($statusOptions, ['class' => 'form-select'])->label('Trạng thái hồ sơ') ?>
        </div>

        <?php if ($asset): ?>
        <div class="col-md-12 mb-3">
            <h6 class="border-bottom pb-2 text-uppercase text-primary mt-2"><i class="fa fa-file-contract"></i> Thông tin hợp đồng & Bàn giao</h6>
        </div>
        
        <div class="col-md-6 mb-3">
            <label class="form-label">Hình thức hợp đồng</label>
            <?= Html::textInput('Asset[d_hinhthuc_hd]', $asset->d_hinhthuc_hd ?? '', ['class' => 'form-control', 'placeholder' => 'Nhập hình thức...']) ?>
        </div>
        
        <div class="col-md-6 mb-3">
            <label class="form-label">Giá trị hợp đồng</label>
            <?= Html::textInput('Asset[d_giatri_hd]', $asset->d_giatri_hd ?? '', ['class' => 'form-control', 'type' => 'number', 'placeholder' => '0']) ?>
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">Số tiền đã thu</label>
            <?= Html::textInput('Asset[d_sotien_thu]', $asset->d_sotien_thu ?? '', ['class' => 'form-control', 'type' => 'number', 'placeholder' => '0']) ?>
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">Số tiền còn lại</label>
            <?= Html::textInput('Asset[d_sotien_conlai]', $asset->d_sotien_conlai ?? '', ['class' => 'form-control', 'type' => 'number', 'placeholder' => '0']) ?>
        </div>

        <div class="col-md-12 mb-3">
            <label class="form-label d-block">Trạng thái bàn giao</label>
            <?= Html::radioList('Asset[d_bangiao]', $asset->d_bangiao ?? 0, [
                0 => 'Chưa cấp / Chưa bàn giao',
                1 => 'Đã cấp / Đã bàn giao'
            ], [
                'item' => function($index, $label, $name, $checked, $value) {
                    $check = $checked ? 'checked' : '';
                    return "<div class='form-check form-check-inline'>
                                <input class='form-check-input' type='radio' name='$name' value='$value' id='opt-$name-$value' $check>
                                <label class='form-check-label' for='opt-$name-$value'>$label</label>
                            </div>";
                }
            ]) ?>
        </div>
        <?php endif; ?>

        <div class="col-md-12 mb-3">
            <label class="form-label">Tài liệu đính kèm (Hợp đồng, Biên bản bàn giao...)</label>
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
    </div>

    <div class="modal-footer" style="padding-right: 0; padding-bottom: 0;">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
        <button type="submit" class="btn btn-primary">Lưu lại</button>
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
