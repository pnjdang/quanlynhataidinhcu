<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\NenDat */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="nen-dat-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'duan_id')->textInput() ?>

    <?= $form->field($model, 'diachi')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'phuongxa_id')->textInput() ?>

    <?= $form->field($model, 'soto_bando')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'sothua')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'dientich')->textInput() ?>

    <?= $form->field($model, 'hientrang')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'trangthaisudung_id')->textInput() ?>

    <?= $form->field($model, 'trangthaiphaply_id')->textInput() ?>

    <?= $form->field($model, 'giatri')->textInput() ?>

    <?= $form->field($model, 'hinhanh')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'ghichu')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'geom')->textInput() ?>

    <?= $form->field($model, 'lat')->textInput() ?>

    <?= $form->field($model, 'long')->textInput() ?>

    <?= $form->field($model, 'geom_geojson')->textarea(['rows' => 6]) ?>

  
	<?php if (!Yii::$app->request->isAjax){ ?>
	  	<div class="form-group">
	        <?= Html::submitButton('Lưu', ['class' => 'btn btn-primary']) ?>
	    </div>
	<?php } ?>

    <?php ActiveForm::end(); ?>
    
</div>
