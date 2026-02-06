<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\HoDan */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="ho-dan-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'ma_hs')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'ten')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'cccd')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'diachi_thuongtru')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'diachi_giaitoa')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'giaitoa_id')->textInput() ?>

    <?= $form->field($model, 'vitridat_id')->textInput() ?>

    <?= $form->field($model, 'mota_vitri')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'tong_dt_thuhoi')->textInput() ?>

    <?= $form->field($model, 'dt_dat_o')->textInput() ?>

    <?= $form->field($model, 'dt_dat_nn')->textInput() ?>

    <?= $form->field($model, 'dt_dat_khac')->textInput() ?>

    <?= $form->field($model, 'giatri_bt_dat_o')->textInput() ?>

    <?= $form->field($model, 'tong_giatri_bt_dat')->textInput() ?>

    <?= $form->field($model, 'tong_dt_xaydung')->textInput() ?>

    <?= $form->field($model, 'dt_nha')->textInput() ?>

    <?= $form->field($model, 'dt_congtrinh_khac')->textInput() ?>

    <?= $form->field($model, 'dt_san')->textInput() ?>

    <?= $form->field($model, 'tong_giatri_bt_ht')->textInput() ?>

    <?= $form->field($model, 'hoso_id')->textInput() ?>

    <?= $form->field($model, 'tieuchuan_tdc')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'ghichu')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'thanhvien')->textarea(['rows' => 6]) ?>

  
	<?php if (!Yii::$app->request->isAjax){ ?>
	  	<div class="form-group">
	        <?= Html::submitButton('Lưu', ['class' => 'btn btn-primary']) ?>
	    </div>
	<?php } ?>

    <?php ActiveForm::end(); ?>
    
</div>
