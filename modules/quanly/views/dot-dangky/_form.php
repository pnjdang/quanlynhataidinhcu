
<?php
use kartik\form\ActiveForm;
use yii\helpers\Url;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use kartik\select2\Select2;
use app\assets\LeafletAsset;
use kartik\file\FileInput;
use app\modules\base\ExcelTemp;

LeafletAsset::register($this);


/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\DotDangky */
/* @var $form yii\widgets\ActiveForm */

$requestedAction = Yii::$app->requestedAction;
$controller = $requestedAction->controller;
$label = $controller->label;

$this->title = 'Tạo đợt đăng ký TĐC';
$this->params['breadcrumbs'][] = ['label' => $label['index'] . ' ' . $controller->title, 'url' => Url::to(['index'])];
$this->params['breadcrumbs'][] = $this->title;
?>

<style>
    .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
            background: #ffeeba;
            color: #856404;
        }
        .status-badge.sent {
            background: #d4edda;
            color: #155724;
        }

        /* Notification Toast */
        #notification {
            position: fixed;
            bottom: 100px;
            right: 50px;
            background: #333;
            color: #fff;
            padding: 15px 25px;
            border-radius: 5px;
            display: none;
            z-index: 1000;
        }
    </style>

<div class="row">
    <div class="col-lg-12">

        <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

        <div class="block block-themed">
            <div class="block-header">
                <h5 class="mb-0"><?= $this->title ?></h5>
            </div>
            <div class="block-content">
                <?php if (isset($duan) && $duan): ?>
                    <div class="alert alert-info mb-3">
                        <h6 class="alert-heading fw-bold mb-1">Thông tin dự án</h6>
                        <p class="mb-0">
                            <strong>Tên dự án:</strong> <?= Html::encode($duan->ten) ?><br>
                            <strong>Mã dự án:</strong> <?= Html::encode($duan->ma) ?><br>
                            <strong>Chủ đầu tư:</strong> <?= Html::encode($duan->chudautu) ?>
                        </p>
                    </div>
                <?php endif; ?>
                <div class="row mb-3">
                    <div class="col-md-9 col-sm-12">
                        <?= $form->field($model, 'ten')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-3 col-sm-12">
                        <?= $form->field($model, 'thoihan')->textInput(['type' => 'date']) ?>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Tài liệu đính kèm</label>
                        <?= Html::fileInput('tai_lieu[]', null, ['class' => 'form-control', 'multiple' => true]) ?>
                    </div>
                </div>

                <hr>

                <div class="block block-themed">
    <div class="block-header">
        <h3 class="block-title">Nhập dữ liệu hộ dân từ Excel</h3>
    </div>
    <div class="block-content">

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
                        'uploadUrl' => Url::to(['import-ho-dan']),
                        'uploadExtraData' => [
                            'duan_id' => $model->duan_id
                        ],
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
                    ],
                    'pluginEvents' => [
                        'fileuploaded' => "function(event, data, previewId, index) {
                            var res = data.response;
                            if (res.success) {
                                $('#table-body').html(res.html);
                                $('#table-body').show();
                                var msg = 'Kết quả: Thêm mới ' + res.summary.new + ', Cập nhật ' + res.summary.updated + ', Lỗi ' + res.summary.error;
                                showToast(msg, 'success');
                            } else {
                                showToast(res.error, 'error');
                            }
                        }",
                        'fileuploaderror' => "function(event, data, msg) {
                            showToast(msg, 'error');
                        }",
                    ],
                ])->label(false) ?>
            </div>
            <div class="col-lg-3">
                <a class="btn btn-outline-success" href="<?= Yii::$app->homeUrl?>uploads/template/hodan_filemau.xlsx" download><i class="fa fa-download"></i> File mẫu</a>
            </div>
        </div>

    </div>
</div>

                <div class="block block-themed">
                    <div class="block-header">
                        <h6 class="mb-0">Danh sách Hộ dân</h6> 
                    </div>
                    </div>
                    <div class="block-content p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-vcenter" style="font-size: 13px;">
                                <thead>
                                    <tr>
                                        <th rowspan="2" class="text-center">MHS</th>
                                        <th rowspan="2" class="text-center">Họ và tên</th>
                                        <th rowspan="2" class="text-center">CCCD</th>
                                        <th rowspan="2" class="text-center">Địa chỉ thường trú</th>
                                        <th colspan="4" class="text-center">Hiện trạng giải tỏa</th>
                                        <th colspan="6" class="text-center">Về đất</th>
                                        <th colspan="4" class="text-center">Về xây dựng</th>
                                        <th rowspan="2" class="text-center">Tổng giá trị BT, HT</th>
                                        <th rowspan="2" class="text-center">Loại</th>
                                        <th colspan="1" class="text-center">TĐC</th>
                                    </tr>
                                    <tr>
                                        <th class="text-center">Địa chỉ</th>
                                        <th class="text-center">Giải tỏa (TB1/MPKĐCPXD2)</th>
                                        <th class="text-center">Vị trí</th>
                                        <th class="text-center">V/A chu co gtri</th>
                                        <th class="text-center">Tổng DT thu hồi</th>
                                        <th class="text-center">DT đất ở</th>
                                        <th class="text-center">DT đất NN</th>
                                        <th class="text-center">DT đất khác</th>
                                        <th class="text-center">Giá trị BT, HT đất ở</th>
                                        <th class="text-center">Tổng giá trị BT, HT đất</th>
                                        <th class="text-center">Tổng DT xây dựng</th>
                                        <th class="text-center">DT nhà</th>
                                        <th class="text-center">DT CT khác</th>
                                        <th class="text-center">DT sân</th>
                                        <th class="text-center">Tiêu chuẩn TĐC (Được nhà nước)</th>
                                    </tr>
                                </thead>
                                <tbody id="table-body"></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="row mb-3 mt-3">
                    <div class="col-lg-12">
                        <?= Html::submitButton("<i class='fa fa-save'></i> Lưu", ['class' => 'btn btn-success float-start']) ?>
                        <?= Html::a(
                            "<i class='fa fa-angle-left'></i> Quay lại",
                            "javascript:window.history.back()",
                            ['class' => 'btn btn-outline-secondary float-end']
                        ) ?>
                    </div>
                </div>
            </div>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>

<div id="notification">Thông báo hệ thống</div>

    <script>

        function showToast(message, type = 'success') {
            const toast = document.getElementById('notification');
            toast.innerText = message;
            toast.style.display = 'block';
            toast.style.backgroundColor = type === 'success' ? '#28a745' : '#333';
            
            setTimeout(() => {
                toast.style.display = 'none';
            }, 3000);
        }

        function submitInvestorData() {
            // Simulate API call
            const btn = document.querySelector('#investorForm button');
            const originalText = btn.innerText;
            btn.innerText = "Đang tải lên...";
            btn.disabled = true;

            setTimeout(() => {
                showToast("Dữ liệu người dân đã được lưu thành công!");
                btn.innerText = originalText;
                btn.disabled = false;
                
                // Optional: Auto switch to next step for demo flow
                // setTimeout(() => document.querySelectorAll('.role-btn')[1].click(), 1500);
            }, 1500);
        }

        function sendNotifications() {
            if(!confirm("Xác nhận danh sách người dân đã được nhập vào hệ thống?")) return;

            showToast("Đang xử lý...");
            
            setTimeout(() => {
                showToast("Lưu thành công! Đang chuyển hướng...", 'success');
                setTimeout(() => {
                    window.location.href = '<?= Url::to(['/phuongxa/duan']) ?>';
                }, 1000);
            }, 3000);
        }
</script>
