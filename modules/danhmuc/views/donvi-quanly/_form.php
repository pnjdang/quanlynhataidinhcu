<?php

use kartik\color\ColorInput;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\danhmuc\models\Donviquanly */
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
		<?php $form = ActiveForm::begin(); ?>
		<div class="row">
			<div class="col-lg-12">
				<?= $form->field($model, 'ten')->textInput(['maxlength' => 255]) ?>
			</div>
		</div>
		<?php if (!Yii::$app->request->isAjax) { ?>
			<div class="row form-group">
				<div class="col-lg-12">
					<a class="btn btn-outline-secondary float-right" href="javascript:window.history.back()">
						Quay lại
					</a>
					<button type="submit" class="btn btn-primary float-left">Lưu</button>
				</div>
			</div>
		<?php } ?>
		<?php ActiveForm::end(); ?>
	</div>
</div>