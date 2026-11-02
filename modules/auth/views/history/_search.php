<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use gitc\version\models\Version;

/* @var $this yii\web\View */
/* @var $model app\modules\auth\models\VersionSearch */
/* @var $form yii\widgets\ActiveForm */
/* @var $activeType string */
?>

<div class="block block-rounded block-bordered bg-body-light mb-4">
    <div class="block-content block-content-full">
        <?php $form = ActiveForm::begin([
            'action' => ['index'],
            'method' => 'get',
            'options' => ['data-pjax' => 1, 'class' => 'row g-3 align-items-end'],
        ]); ?>

        <?= Html::hiddenInput('VersionSearch[object_type]', $activeType) ?>

        <div class="col-md-3">
            <label class="form-label fw-semibold">Từ khóa / ID đối tượng</label>
            <?= $form->field($model, 'keyword', ['template' => '{input}'])->textInput([
                'placeholder' => 'Nhập ID, tên người dùng...',
                'class' => 'form-control',
            ]) ?>
        </div>

        <div class="col-md-2">
            <label class="form-label fw-semibold">Loại thao tác</label>
            <?= $form->field($model, 'action', ['template' => '{input}'])->dropDownList([
                '' => '-- Tất cả thao tác --',
                Version::ACTION_CREATE => 'Tạo mới (Create)',
                Version::ACTION_UPDATE => 'Cập nhật (Update)',
                Version::ACTION_DELETE => 'Xóa dữ liệu (Delete)',
            ], ['class' => 'form-select']) ?>
        </div>

        <div class="col-md-2">
            <label class="form-label fw-semibold">Người thực hiện</label>
            <?= $form->field($model, 'username', ['template' => '{input}'])->textInput([
                'placeholder' => 'Tên đăng nhập...',
                'class' => 'form-control',
            ]) ?>
        </div>

        <div class="col-md-2">
            <label class="form-label fw-semibold">Từ ngày</label>
            <?= $form->field($model, 'date_from', ['template' => '{input}'])->textInput([
                'placeholder' => 'dd/mm/yyyy',
                'type' => 'date',
                'class' => 'form-control',
            ]) ?>
        </div>

        <div class="col-md-2">
            <label class="form-label fw-semibold">Đến ngày</label>
            <?= $form->field($model, 'date_to', ['template' => '{input}'])->textInput([
                'placeholder' => 'dd/mm/yyyy',
                'type' => 'date',
                'class' => 'form-control',
            ]) ?>
        </div>

        <div class="col-md-1 d-flex gap-1">
            <?= Html::submitButton('<i class="fa fa-search me-1"></i> Lọc', ['class' => 'btn btn-primary w-100']) ?>
            <?= Html::a('<i class="fa fa-redo"></i>', ['index', 'VersionSearch[object_type]' => $activeType], ['class' => 'btn btn-alt-secondary', 'title' => 'Đặt lại bộ lọc']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
