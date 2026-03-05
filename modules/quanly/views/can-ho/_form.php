<?php
use yii\helpers\Html;
use kartik\form\ActiveForm;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use app\modules\quanly\models\ChungCu;
use app\modules\danhmuc\models\DmTrangthaisudung;
use app\modules\danhmuc\models\DmPhaply;
use app\modules\danhmuc\models\DmTinhtrangVatly;
use app\modules\quanly\models\HoDan;
use kartik\number\NumberControl;
use kartik\date\DatePicker;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\CanHo */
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
                <div class="col-md-12">
                    <?= $form->field($model, 'chungcu_id')->widget(Select2::class, [
                        'options' => array_merge(
                            ['placeholder' => 'Chọn chung cư...'],
                            $model->chungcu_id ? ['disabled' => true] : []
                        ),
                        'pluginOptions' => [
                            'allowClear' => !$model->chungcu_id,
                            'minimumInputLength' => 2,
                            'ajax' => [
                                'url' => Url::to(['chung-cu/list']),
                                'dataType' => 'json',
                                'data' => new \yii\web\JsExpression('function(params){return {q:params.term};}')
                            ],
                            'escapeMarkup' => new \yii\web\JsExpression('function(markup){return markup;}'),
                            'templateResult' => new \yii\web\JsExpression('function(data){return data.text;}'),
                            'templateSelection' => new \yii\web\JsExpression('function(data){return data.text;}'),
                        ],
                        'initValueText' => $model->chungcu ? ($model->chungcu->ten_chungcu . ($model->chungcu->phuongxa ? ' (' . $model->chungcu->phuongxa->ten . ')' : '')) : ''
                    ]) ?>
                </div>
                
            </div>

            <div class="row">
                <div class="col-md-3">
                    <?= $form->field($model, 'khoi')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($model, 'tang')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($model, 'sohieu_can')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($model, 'sophong_ngu')->textInput(['type' => 'number']) ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-3">
                    <?= $form->field($model, 'dientich')->widget(NumberControl::class, [
                        'maskedInputOptions' => [
                            'suffix' => ' m²',
                            'allowMinus' => false,
                            'rightAlign' => false,
                        ],
                    ]) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($model, 'dai')->widget(NumberControl::class, [
                        'maskedInputOptions' => [
                            'suffix' => ' m',
                            'allowMinus' => false,
                            'rightAlign' => false,
                        ],
                    ]) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($model, 'rong')->widget(NumberControl::class, [
                        'maskedInputOptions' => [
                            'suffix' => ' m',
                            'allowMinus' => false,
                            'rightAlign' => false,
                        ],
                    ]) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($model, 'giatri')->widget(NumberControl::class, [
                        'maskedInputOptions' => [
                            'prefix' => 'đ ',
                            'groupSeparator' => '.',
                            'radixPoint' => ',',
                            'allowMinus' => false,
                            'rightAlign' => false,
                        ],
                    ]) ?>
                </div>
                
            </div>

            <div class="row">
                <div class="col-md-4">
                    <?= $form->field($model, 'trangthaisudung_id')->widget(Select2::class, [
                        'data' => ArrayHelper::map(DmTrangthaisudung::find()->all(), 'id', 'ten'),
                        'options' => ['placeholder' => 'Chọn trạng thái...'],
                        'pluginOptions' => [
                            'allowClear' => true
                        ],
                    ]) ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($model, 'tinhtrangvatly_id')->widget(Select2::class, [
                        'data' => ArrayHelper::map(DmTinhtrangVatly::find()->all(), 'id', 'ten'),
                        'options' => ['placeholder' => 'Chọn tình trạng...'],
                        'pluginOptions' => [
                            'allowClear' => true
                        ],
                    ]) ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($model, 'trangthaiphaply_id')->widget(Select2::class, [
                        'data' => ArrayHelper::map(DmPhaply::find()->all(), 'id', 'ten'),
                        'options' => ['placeholder' => 'Chọn pháp lý...'],
                        'pluginOptions' => [
                            'allowClear' => true
                        ],
                    ]) ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'ngay_tiepnhan')->widget(DatePicker::class, [
                        'options' => ['placeholder' => 'Chọn ngày...'],
                        'pluginOptions' => ['autoclose' => true, 'format' => 'dd/mm/yyyy']
                    ]); ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'ngay_bangiao')->widget(DatePicker::class, [
                        'options' => ['placeholder' => 'Chọn ngày...'],
                        'pluginOptions' => ['autoclose' => true, 'format' => 'dd/mm/yyyy']
                    ]); ?>
                </div>
            </div>

    <?= $form->field($model, 'ghichu')->textarea(['rows' => 3]) ?>

    <div class="row">
                <div class="col-md-12 mb-3">
                    <label class="form-label">Thông tin hộ dân được bố trí</label>
                    <?php
                    if ($model->nguoidan_id && ($hoDan = HoDan::findOne($model->nguoidan_id))) {
                        echo Html::activeHiddenInput($model, 'nguoidan_id'); 
                        ?>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-vcenter">
                                <thead class="table-light">
                                    <tr>
                                        <th>Họ và tên</th>
                                        <th>CCCD</th>
                                        <th>Địa chỉ thường trú</th>
                                        <th>Địa chỉ giải tỏa</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong><?= Html::encode($hoDan->ten) ?></strong></td>
                                        <td><?= Html::encode($hoDan->cccd) ?></td>
                                        <td><?= Html::encode($hoDan->diachi_thuongtru) ?></td>
                                        <td><?= Html::encode($hoDan->diachi_giaitoa) ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <?php
                    } else {
                        echo '<div class="alert alert-secondary mb-0"><i class="fa fa-info-circle me-1"></i> Chưa có thông tin người dân (Thông tin này được cập nhật ở quy trình bố trí/bốc thăm).</div>';
                    }
                    ?>
                </div>
            </div>
  
	<?php if (!Yii::$app->request->isAjax){ ?>
	  	<div class="form-group mt-3">
	        <?= Html::submitButton('Lưu', ['class' => 'btn btn-primary']) ?>
	    </div>
	<?php } ?>

    <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>
