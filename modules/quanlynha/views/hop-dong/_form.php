<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\commons\models\ResettlementProcess */

$statusLabels = [
    'contractSigning' => 'Ký hợp đồng',
    'handover' => 'Bàn giao',
    'completed' => 'Hoàn thành'
];
?>

<div class="hop-dong-form">
    <?php $form = ActiveForm::begin([
        'options' => ['enctype' => 'multipart/form-data']
    ]); ?>

    <div class="row">
        <div class="col-md-12 mb-3">
            <?= $form->field($model, 'status')->dropDownList($statusLabels, ['class' => 'form-select']) ?>
        </div>
    </div>

    <div class="modal-footer" style="padding-right: 0; padding-bottom: 0;">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
        <button type="submit" class="btn btn-primary">Lưu lại</button>
    </div>

    <?php ActiveForm::end(); ?>
</div>
