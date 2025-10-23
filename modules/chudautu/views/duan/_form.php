<?php

use yii\widgets\ActiveForm;
use app\widgets\maps\LeafletMapAsset;
use kartik\select2\Select2;
use yii\helpers\Html;

LeafletMapAsset::register($this);
/* @var $this yii\web\View */
/* @var $model app\modules\danhmuc\models\KieudulieuDanhsach */
/* @var $form yii\widgets\ActiveForm */

$requestedAction = Yii::$app->requestedAction;
$this->title = implode(' ', [$const['label'][$requestedAction->id], $const['title']]);
$this->params['breadcrumbs'][] = ['label' => implode(' ', [$const['label']['index'], $const['title']]), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="block block-themed">
    <div class="block-header">
        <h3 class="block-title"><?= $this->title ?></h3>
    </div>
    <div class="block-content">
        <?php $form = ActiveForm::begin(['id' => 'dynamic-form']); ?>
        <h4 class="content-heading">Thông tin kiểu dữ liệu danh sách</h4>
        <div class="row">
            <div class="col-lg-4">
                <?= $form->field($model, 'ten_kieu')->textInput(['maxlength' => 20]) ?>
            </div>
            <div class="col-lg-4">
                <?= $form->field($model, 'mo_ta')->textInput(['maxlength' => 250]) ?>
            </div>
            <div class="col-lg-4">
                <?= $form->field($model, 'loai_kieu')->widget(Select2::class, [
                    'data' => ['string' => 'Kiểu chuỗi', 'number' => 'Kiểu số'],
                    'options' => ['prompt' => 'Loại kiểu dữ liệu', 'id' => 'loaikieu'],
                    'pluginOptions' => [
                        'allowClear' => true
                    ],
                ]) ?>
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-lg-3">
                <?= $form->field($model, 'flg_public')->checkbox(); ?>
            </div>
            <div class="col-lg-3">
                <?= $form->field($model, 'flg_select_all')->checkbox(); ?>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card shadow-sm p-3 mb-3">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Thông tin giá trị</h5>
                    </div>
                    <div class="card-body">
                        <div id="giatriContainer">
                            <?php if (!empty($gia_tri)): ?>
                                <?php foreach ($gia_tri as $index => $item): ?>
                                    <div class="row align-items-end mb-2 field-row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Tên giá trị</label>
                                                <input type="text" name="ten_giatri[]" class="form-control" value="<?= htmlspecialchars($item['ten_giatri']) ?>" placeholder="Nhập tên giá trị" required>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <input type="checkbox" name="flg_default[<?= $index ?>]" class="flg-default-checkbox" <?= $item['flg_default'] ? 'checked' : '' ?>>
                                                <label>Chọn mặc định</label>
                                            </div>
                                        </div>
                                        <div class="col-md-2 text-center">
                                            <button type="button" class="btn btn-danger btn-sm remove-field">
                                                <i class="fas fa-trash-alt"></i> Xóa
                                            </button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <!-- Default empty field for new entries -->
                                <div class="row align-items-end mb-2 field-row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Tên giá trị</label>
                                            <input type="text" name="ten_giatri[]" class="form-control" placeholder="Nhập tên giá trị" required>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <input type="checkbox" name="flg_default[]" class="flg-default-checkbox">
                                            <label>Chọn mặc định</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2 text-center">
                                        <button type="button" class="btn btn-danger btn-sm remove-field">
                                            <i class="fas fa-trash-alt"></i> Xóa
                                        </button>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <button type="button" id="addFieldBtn" class="btn btn-success">
                            <i class="fas fa-plus"></i> Thêm Giá Trị
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="row form-group mb-3">
            <div class="col-lg-12">
                <?= Html::a(
                    "<i class='fa fa-angle-left'></i> Quay lại",
                    "javascript:window.history.back()",
                    ['class' => 'btn btn-outline-secondary float-right']
                ) ?>
                <?= Html::submitButton(
                    "<i class='fa fa-save'></i> Lưu",
                    ['class' => 'btn btn-primary float-left']
                ) ?>
            </div>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>
<script type="module">
    $(document).ready(function() {
        $("#addFieldBtn").click(function() {
            let newField = $(".field-row:first").clone();
            newField.find("input").val("");
            newField.find(".flg-default-checkbox").prop("checked", false);
            newField.find("input[name='ten_giatri[]']").attr("required", true);
            let currentIndex = $(".field-row").length;
            newField.find(".flg-default-checkbox").attr("name", "flg_default[" + currentIndex + "]");
            $("#giatriContainer").append(newField);
        });
        $(document).on("click", ".remove-field", function() {
            if ($(".field-row").length > 1) {
                $(this).closest(".field-row").remove();
            }
        });
        $(document).on('change', '.flg-default-checkbox', function() {
            if ($(this).prop('checked')) {
                $('.flg-default-checkbox').not(this).prop('checked', false);
            }
        });
    });
</script>