<?php
use kartik\form\ActiveForm;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use kartik\select2\Select2;
use app\assets\LeafletAsset;
use kartik\switchinput\SwitchInput;
use kartik\file\FileInput;
use app\modules\commons\models\SysFiles;

LeafletAsset::register($this);

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\DuAn */
/* @var $form kartik\form\ActiveForm */

$requestedAction = Yii::$app->requestedAction;
$controller = $requestedAction->controller;
$label = $controller->label;

$this->title = $label[$requestedAction->id] . ' ' . $controller->title;
$this->params['breadcrumbs'][] = ['label' => $label['index'] . ' ' . $controller->title, 'url' => Url::to(['index'])];
$this->params['breadcrumbs'][] = $this->title;

$existingFiles = [];
if (!$model->isNewRecord) {
    $existingFiles = SysFiles::find()->where([
        'object_id' => $model->id,
        'object_type' => \app\modules\quanly\models\DuAn::class,
        'group_code' => 'DU_AN_PHAP_LY'
    ])->all();
}
?>

<style>
    /* Forms */
        
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .file-upload-group {
            border: 2px dashed var(--border-color);
            padding: 15px;
            background: #fafafa;
            border-radius: 4px;
        }
</style>

<div class="row">
    <div class="col-lg-12">
        <?php $form = ActiveForm::begin(['id' => 'du-an-form', 'options' => ['enctype' => 'multipart/form-data']]); ?>

        <div class="block block-themed">
            <div class="block-header">
                <h3 class="block-title"><?= Html::encode($this->title) ?></h3>
            </div>
            <div class="block-content">

                <div class="row">
                    <div class="col-md-2">
                        <?= $form->field($model, 'ma')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-4">
                        <?= $form->field($model, 'ten')->textInput(['maxlength' => true]) ?>
                    </div>
                    
                    <div class="col-md-3">
                        <?= $form->field($model, 'chudautu')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-3">
                        <?= $form->field($model, 'loai')->dropDownList([
                            'Căn hộ' => 'Căn hộ',
                            'Nền đất' => 'Nền đất',
                            'Hỗn hợp' => 'Hỗn hợp'
                        ], ['prompt' => 'Chọn loại']) ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <h3>Đính kèm pháp lý</h3>
                        <?php if (!empty($existingFiles)): ?>
                            <div class="mb-3 p-3 bg-light border rounded">
                                <label class="text-info fw-bold">Các tệp đã tải lên:</label>
                                <div class="list-group mt-2">
                                    <?php foreach ($existingFiles as $file): ?>
                                        <div class="list-group-item d-flex justify-content-between align-items-center">
                                            <a href="<?= Url::to(['download-file', 'id' => $file->id]) ?>" target="_blank" class="text-decoration-none">
                                                <i class="fa fa-paperclip text-secondary"></i> <?= Html::encode($file->file_name) ?>
                                            </a>
                                            <a href="<?= Url::to(['delete-file', 'id' => $file->id]) ?>" class="btn btn-sm btn-outline-danger" data-confirm="Bạn có chắc chắn muốn xóa file này?" data-method="post" title="Xóa">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                        <div class="file-upload-group">
                            <?= $form->field($model, 'file_phaply[]')->widget(FileInput::class, [
                                'options' => ['multiple' => true],
                                'pluginOptions' => [
                                    'showPreview' => false,
                                    'showUpload' => false,
                                    'allowedFileExtensions' => ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'xls', 'xlsx'],
                                ]
                            ])->label('Chọn tệp để tải lên (Hỗ trợ Excel, Word, PDF, Ảnh)') ?>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <?= $form->field($model, 'ghichu')->textarea(['rows' => 4]) ?>
                    </div>
                    
                </div>

                <div class="row mb-3 mt-3">
                    <div class="col-lg-12">
                        <?php if (!Yii::$app->request->isAjax){ ?>
                            <?= Html::submitButton('<i class="fa fa-save"></i> Lưu', ['class' => 'btn btn-primary float-start']) ?>
                            <?= Html::a('<i class="fa fa-angle-left"></i> Quay lại', ['index'], ['class' => 'btn btn-outline-secondary float-end']) ?>
                        <?php } else { ?>
                            <?= Html::submitButton('<i class="fa fa-save"></i> Lưu', ['class' => 'btn btn-primary']) ?>
                        <?php } ?>
                    </div>
                </div>

            </div>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
