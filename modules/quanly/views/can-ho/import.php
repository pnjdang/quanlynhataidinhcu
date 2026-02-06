<?php
use kartik\form\ActiveForm;
use yii\helpers\Html;
use yii\helpers\Url;
use kartik\file\FileInput;



/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\DuAn */
/* @var $form kartik\form\ActiveForm */

$requestedAction = Yii::$app->requestedAction;
$controller = $requestedAction->controller;
$label = $controller->label;

$this->title = $label[$requestedAction->id] . ' ' . $controller->title;
$this->params['breadcrumbs'][] = ['label' => $label['index'] . ' ' . $controller->title, 'url' => Url::to(['index'])];
$this->params['breadcrumbs'][] = $this->title;
?>


<div class="block block-themed">
    <div class="block-header">
        <h3 class="block-title">Import Data</h3>
    </div>
    <div class="block-content">
        <?php $form = ActiveForm::begin([
            'options' => ['enctype' => 'multipart/form-data']
        ]) ?>

        <div class="row">

            <div class="col-lg-12">
                <?php if (Yii::$app->session->hasFlash('uploadSuccess')) : ?>
                    <div class="alert alert-success alert-dismissible" role="alert">
                        <p class="mb-0"><?= Yii::$app->session->getFlash('uploadSuccess') ?></p>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if (Yii::$app->session->hasFlash('uploadError')) : ?>
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <p class="mb-0"><?= Yii::$app->session->getFlash('uploadError') ?></p>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-9">
                <?= $form->field($excelTemp, 'fileupload', ['enableClientValidation' => false])->widget(FileInput::class, [
                    'pluginOptions' => [
                        'showPreview' => false,
                        'showCaption' => true,

                        'showUpload' => true,
                        'uploadLabel' => 'Gửi',
                        'uploadClass' => 'btn btn-success',

                        'showCancel' => false,
                        'browseLabel' =>  'Chọn file',
                        'caption' =>  'Chọn file',

                        'showRemove' => true,
                        'removeLabel' => 'Xóa',
                        'removeClass' => 'btn btn-danger'
                    ]
                ])->label(false) ?>
            </div>
            <div class="col-lg-3">
                <a class="btn btn-outline-success" href="<?= Yii::$app->homeUrl?>uploads/template/canho_filemau.xlsx" download><i class="fa fa-download"></i> File mẫu</a>
            </div>
        </div>

        <?php ActiveForm::end() ?>
    </div>
</div>

<?php if (!empty($results)): ?>
    <div class="row">
        <div class="col-lg-12">
            <div class="alert alert-info">
                <strong>Kết quả nhập liệu:</strong><br>
                - Thêm mới: <?= $summary['new'] ?> dòng<br>
                - Cập nhật: <?= $summary['updated'] ?> dòng<br>
                - Lỗi: <?= $summary['error'] ?> dòng
            </div>
        </div>
    </div>

<div class="row">
    <div class="col-lg-12">
        <div class="block block-themed">
            <div class="block-header">
                <h3 class="block-title">Kết quả xử lý dữ liệu</h3>
            </div>
            <div class="block-content">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-vcenter">
                        <thead>
                            <tr>
                                <th>Mã căn/lô</th>
                                <th class="text-center">Tầng</th>
                                <th class="text-center">Block/Khối</th>
                                <th class="text-center">Diện tích (m²)</th>
                                <th class="text-center">Dài (m)</th>
                                <th class="text-center">Rộng (m)</th>
                                <th>Ngày tiếp nhận</th>
                                <th>Đơn vị bàn giao</th>
                                <th>Pháp lý tiếp nhận</th>
                                <th class="text-center">Trạng thái</th>
                                <th class="text-center">Kết quả</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($results as $row): 
                                $model = $row['data'];
                            ?>
                                <tr>
                                    <td><strong><?= Html::encode($model->sohieu_can) ?></strong></td>
                                    <td class="text-center"><?= Html::encode($model->tang) ?></td>
                                    <td class="text-center"><?= Html::encode($model->khoi) ?></td>
                                    <td class="text-center"><?= Html::encode($model->dientich) ?></td>
                                    <td class="text-center"><?= Html::encode($model->dai) ?></td>
                                    <td class="text-center"><?= Html::encode($model->rong) ?></td>
                                    <td><?= Html::encode($model->ngay_tiepnhan) ?></td>
                                    <td><?= Html::encode($model->dvci) ?></td>
                                    <td><?= Html::encode($model->quyetdinh) ?></td>
                                    <td class="text-center">
                                        <?php 
                                            if ($model->trangthaisudung_id == 2) echo '<span class="badge bg-success">Đã phân bổ</span>';
                                            elseif ($model->trangthaisudung_id == 1) echo '<span class="badge bg-info">Còn trống</span>';
                                            else echo '-';
                                        ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($row['status']): ?>
                                            <span class="badge bg-primary"><?= $row['action'] ?></span>
                                        <?php else: ?>
                                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="popover" data-bs-placement="left" title="Chi tiết lỗi" data-bs-content="<?= Html::encode($row['message']) ?>">
                                                Lỗi
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'))
        var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
            return new bootstrap.Popover(popoverTriggerEl)
        })
    });
</script>
<?php endif; ?>