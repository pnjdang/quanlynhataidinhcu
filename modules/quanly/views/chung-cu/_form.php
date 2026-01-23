<?php
use kartik\form\ActiveForm;
use yii\helpers\Url;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use kartik\select2\Select2;

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\ChungCu */
/* @var $form yii\widgets\ActiveForm */

$requestedAction = Yii::$app->requestedAction;
$controller = $requestedAction->controller;
$label = $controller->label;

$this->title = $label[$requestedAction->id] . ' ' . $controller->title;
$this->params['breadcrumbs'][] = ['label' => $label['index'] . ' ' . $controller->title, 'url' => Url::to(['index'])];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="row">
    <div class="col-lg-12">
        <?php $form = ActiveForm::begin(['id' => 'dynamic-form','options' => ['enctype' => 'multipart/form-data']]); ?>

        <div class="block block-themed">
            <div class="block-header">
                <h5 class="mb-0"><?= $this->title ?></h5>
            </div>
            <div class="block-content">
                <div class="row">
                    <div class="col-lg-12">
                        <div id="mapupdate" style="height: 400px"></div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <?= $form->field($model, 'long')->input('text',['id' => 'cosotinnguong-long']) ?>
                    </div>
                    <div class="col-lg-6">
                        <?= $form->field($model, 'lat')->input('text',['id' => 'cosotinnguong-lat']) ?>
                    </div>
                </div>
                <hr>

                <div class="row">
                    <div class="col-lg-12">
                        <?= $form->field($model, 'ten_chungcu')->input('text') ?>
                    </div>

                    <div class="col-lg-9">
                        <?= $form->field($model, 'diachi')->input('number') ?>
                    </div>

                    <div class="col-lg-3">
                        <?= $form->field($model, 'phuongxa_id')->widget(Select2::class, [
                            'data' => ArrayHelper::map($danhmuc['phuongxa'], 'id', 'ten'),
                            'options' => [
                                'placeholder' => 'Chọn phường',
                            ],
                            'pluginOptions' => [
                                'allowClear' => true,
                            ]
                        ]) ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <?= $form->field($model, 'duan_id')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-lg-6">
                        <?= $form->field($model, 'donvi_quanly')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-lg-3">
                        <?= $form->field($model, 'tongso_can')->input('number') ?>
                    </div>
                    <div class="col-lg-3">
                        <?= $form->field($model, 'sotang')->input('number') ?>
                    </div>
                    <div class="col-lg-3">
                        <?= $form->field($model, 'nam_bangiao')->input('number') ?>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-lg-12">
                        <?= Html::submitButton(
                            "<i class='fa fa-save'></i> Lưu",
                            ['class' => 'btn btn-primary float-start']
                        ) ?>
                        <?= Html::a(
                            "<i class='fa fa-angle-left'></i> Quay lại danh sách " . $controller->title,
                            Url::to(['index']),
                            ['class' => 'btn btn-outline-secondary float-end']
                        ) ?>
                    </div>
                </div>
            </div>
        </div>
        <?php ActiveForm::end() ?>
    </div>
</div>

