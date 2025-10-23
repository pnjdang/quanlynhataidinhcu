<?php

use yii\helpers\ArrayHelper;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;

/* @var $this yii\web\View */
/* @var $model app\modules\tainguyenmoitruong\moitruong\models\NhavesinhCongcong */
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
			<div class="col-lg-3">
				<?= $form->field($model, 'ma_quan')->textInput(['maxlength' => 255]) ?>
			</div>
			<div class="col-lg-3">
				<?= $form->field($model, 'ten_quan')->textInput(['maxlength' => 255]) ?>
			</div>
		</div>
		<?php if (!Yii::$app->request->isAjax) { ?>
			<div class="row form-group">
				<div class="col-lg-12">
					<a class="btn btn-outline-secondary float-right" href="javascript:window.history.back()">
						Quay lại
					</a>
					<button type="submit" class="btn btn-primary float-right">Lưu</button>
				</div>
			</div>
		<?php } ?>
		<?php ActiveForm::end(); ?>
	</div>
</div>