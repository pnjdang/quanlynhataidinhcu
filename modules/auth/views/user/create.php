<?php

use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\web\View;
use yii\widgets\ActiveForm;

/* @var $this View */
/* @var $model app\modules\quanly\models\PgVungnuoi */

$this->title = (isset($const['title'])) ? $const['title'] : 'Thêm mới';
$this->params['breadcrumbs'][] = ['label' => 'Tài khoàn người dùng', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="auth-user-create">
    <?php $form = ActiveForm::begin(); ?>
    <div class="row">
        <div class="col-lg-12">
            <?= $form->field($model, 'fullname')->textInput(['maxlength' => true]) ?>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <?= $form->field($model, 'is_admin')->checkbox() ?>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <?= $form->field($model, 'username')->textInput(['maxlength' => true]) ?>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <?= $form->field($model, 'password')->passwordInput(['maxlength' => true]) ?>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <?= $form->field($model, 'loaitaikhoan_id')->dropDownList(ArrayHelper::map($loaitaikhoan,'id','ten'), ['prompt' => '--- Chọn loại tài khoản ---', 'id' => 'authuser-loaitaikhoan_id'])->label('Loại tài khoản') ?>
        </div>
    </div>
    
    <div class="row div-phuongxa" style="display:none;">
        <div class="col-lg-12">
            <?= $form->field($model, 'phuongxa_id')->dropDownList(ArrayHelper::map($phuongXas,'id','ten'), ['prompt' => '--- Chọn Phường / Xã ---']) ?>
        </div>
    </div>

    <div class="row div-chudautu" style="display:none;">
        <div class="col-lg-12">
            <?= $form->field($model, 'chudautu_id')->dropDownList(ArrayHelper::map($chuDauTus,'id','ten'), ['prompt' => '--- Chọn Chủ đầu tư ---']) ?>
        </div>
    </div>

    <div class="row div-donviquanly" style="display:none;">
        <div class="col-lg-12">
            <?= $form->field($model, 'donvi_quanly_id')->dropDownList(ArrayHelper::map($donviQuanLys,'id','ten'), ['prompt' => '--- Chọn Đơn vị quản lý ---']) ?>
        </div>
    </div>
    
    <?php
    $loaitaikhoan_json = json_encode(ArrayHelper::map($loaitaikhoan, 'id', 'code'));
    $js = <<<JS
        var loaiTaiKhoanMap = $loaitaikhoan_json;
        function updateVisibility() {
            var selectedId = $('#authuser-loaitaikhoan_id').val();
            var code = loaiTaiKhoanMap[selectedId] || '';
            
            $('.div-phuongxa').hide();
            $('.div-chudautu').hide();
            $('.div-donviquanly').hide();
            
            if (code === 'PHUONGXA' || code === 'PHUONGXA_NENDAT') {
                $('.div-phuongxa').show();
            } else if (code === 'CHUDAUTU') {
                $('.div-chudautu').show();
            } else if (code === 'DONVIQUANLY' || code === 'QUANLY_NENDAT') {
                $('.div-donviquanly').show();
            }
        }
        $('#authuser-loaitaikhoan_id').on('change', updateVisibility);
        updateVisibility();
    JS;
    $this->registerJs($js);
    ?>
    <?php ActiveForm::end(); ?>
</div>