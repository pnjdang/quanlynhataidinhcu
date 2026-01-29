<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\KhuTdc */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="khu-tdc-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'ten_khu')->textInput() ?>

    <?= $form->field($model, 'diachi')->textInput() ?>

    <?= $form->field($model, 'phuongxa_id')->textInput() ?>

    <?= $form->field($model, 'duan_id')->textInput() ?>

    <?= $form->field($model, 'donvi_quanly')->textInput() ?>

    <?= $form->field($model, 'tongso_can')->textInput() ?>

    <?= $form->field($model, 'sotang')->textInput() ?>

    <?= $form->field($model, 'nam_bangiao')->textInput() ?>

    <?= $form->field($model, 'tienich')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'hinhanh')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'ghichu')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'geom')->textInput() ?>

    <?= $form->field($model, 'lat')->textInput() ?>

    <?= $form->field($model, 'long')->textInput() ?>

    <?= $form->field($model, 'geom_geojson')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'diachi_full')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'quan_cu')->textInput(['maxlength' => true]) ?>

  
	<?php if (!Yii::$app->request->isAjax){ ?>
	  	<div class="form-group">
	        <?= Html::submitButton('Lưu', ['class' => 'btn btn-primary']) ?>
	    </div>
	<?php } ?>

    <?php ActiveForm::end(); ?>
    
</div>
