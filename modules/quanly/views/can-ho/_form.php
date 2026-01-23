<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\CanHo */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="can-ho-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'chungcu_id')->textInput() ?>

    <?= $form->field($model, 'sohieu_can')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'tang')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'dientich')->textInput() ?>

    <?= $form->field($model, 'sophong_ngu')->textInput() ?>

    <?= $form->field($model, 'trangthaisudung_id')->textInput() ?>

    <?= $form->field($model, 'trangthaiphaply_id')->textInput() ?>

    <?= $form->field($model, 'bienban_bangiao')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'giatri')->textInput() ?>

    <?= $form->field($model, 'nguoidan_id')->textInput() ?>

    <?= $form->field($model, 'hinhanh')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'ghichu')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'tinhtrangvatly_id')->textInput() ?>

  
	<?php if (!Yii::$app->request->isAjax){ ?>
	  	<div class="form-group">
	        <?= Html::submitButton('Lưu', ['class' => 'btn btn-primary']) ?>
	    </div>
	<?php } ?>

    <?php ActiveForm::end(); ?>
    
</div>
