<?php
use yii\helpers\Html;
use yii\helpers\Url;
use kartik\form\ActiveForm;
use kartik\file\FileInput;

$this->title = 'Bước 2: Nhập danh sách hộ dân';
$this->params['breadcrumbs'][] = ['label' => 'Danh sách đợt đăng ký', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->ten, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = $this->title;          
?>

<div class="dot-dangky-step2">
    <?php
    $checkStep2 = \app\modules\quanly\models\DotHodan::find()->where(['dot_id' => $model->id])->exists();
    $checkStep3 = \app\modules\quanly\models\DotNendat::find()->where(['dot_id' => $model->id])->exists() 
            || \app\modules\quanly\models\DotCanho::find()->where(['dot_id' => $model->id])->exists();
    ?>
    <!-- Stepper -->
    <div class="row mb-4">
        <div class="col-12">
            <ul class="nav nav-pills nav-fill bg-white p-2 rounded shadow-sm">
                <li class="nav-item"><a class="nav-link" href="<?= Url::to(['update', 'id' => $model->id]) ?>">1. Nhập thông tin đợt</a></li>
                <li class="nav-item"><a class="nav-link active fw-bold" href="<?= Url::to(['step2', 'id' => $model->id]) ?>">2. Nhập danh sách hộ dân</a></li>
                <li class="nav-item"><a class="nav-link <?= ($checkStep2) ? '' : 'disabled' ?>" href="<?= ($checkStep2) ? Url::to(['step3', 'id' => $model->id]) : 'javascript:void(0)' ?>">3. Chọn căn hộ/nền đất</a></li>
                <li class="nav-item"><a class="nav-link <?= ($checkStep3) ? '' : 'disabled' ?>" href="<?= ($checkStep3) ? Url::to(['step4', 'id' => $model->id]) : 'javascript:void(0)' ?>">4. Tạo Mã định danh</a></li>
            </ul>
        </div>
    </div>

    <div class="block block-themed">
        <div class="block-header">
            <h3 class="block-title">Nhập dữ liệu từ Excel</h3>
        </div>
        <div class="block-content">
            <div class="row">
                <div class="col-lg-9">
                    <?php $form = ActiveForm::begin(); ?>
                    <?= $form->field($excelTemp, 'fileupload', ['enableClientValidation' => false])->widget(FileInput::class, [
                        'pluginOptions' => [
                            'uploadUrl' => Url::to(['preview-import']),
                            'showPreview' => false,
                            'showCaption' => true,
                            'showUpload' => true,
                            'uploadLabel' => 'Xem trước',
                            'uploadClass' => 'btn btn-info',
                            'browseLabel' =>  'Chọn file',
                            'removeLabel' => 'Xóa',
                        ],
                        'pluginEvents' => [
                            'fileuploaded' => "function(event, data, previewId, index) {
                                var res = data.response;
                                if (res.success) {
                                    var newData = res.data;
                                    var map = {};
                                    // Tạo map dữ liệu hiện tại theo ma_hs
                                    currentData.forEach(function(item, idx) {
                                        if(item.ma_hs) map[item.ma_hs] = idx;
                                    });
                                    
                                    newData.forEach(function(item) {
                                        if (map.hasOwnProperty(item.ma_hs)) {
                                            // Cập nhật nếu đã tồn tại
                                            var idx = map[item.ma_hs];
                                            currentData[idx] = item;
                                        } else {
                                            // Thêm mới
                                            currentData.push(item);
                                        }
                                    });
                                    renderTable(currentData);
                                    $('#table-container').show();
                                } else {
                                    alert(res.error);
                                }
                            }",
                        ],
                    ])->label(false) ?>
                    <?php ActiveForm::end(); ?>
                </div>
                <div class="col-lg-3">
                    <a class="btn btn-outline-success w-100" href="<?= Yii::$app->homeUrl?>uploads/template/hodan_filemau.xlsx" download><i class="fa fa-download"></i> Tải file mẫu</a>
                </div>
            </div>
        </div>
    </div>

    <?= Html::beginForm(['save-step2', 'id' => $model->id], 'post', ['id' => 'form-save-step2']) ?>
    <div class="block block-themed" id="table-container" style="display: none;">
        <div class="block-header">
            <h6 class="mb-0">Danh sách Hộ dân (Vui lòng kiểm tra và chọn các hộ dân cần lưu)</h6> 
        </div>
        <div class="block-content p-2">
            <div class="table-responsive p-1">
                <table class="table table-bordered table-striped table-vcenter text-nowrap" style="font-size: 13px;">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 50px;">
                                <input type="checkbox" id="check-all" checked>
                            </th>
                            <th class="text-center" style="min-width: 100px;">MHS</th>
                            <th class="text-center" style="min-width: 150px;">Họ và tên</th>
                            <th class="text-center" style="min-width: 120px;">CCCD</th>
                            <th class="text-center" style="min-width: 200px;">Địa chỉ thường trú</th>
                            <th class="text-center" style="min-width: 200px;">Địa chỉ giải tỏa</th>
                            <th class="text-center" style="min-width: 100px;">Loại giải tỏa</th>
                            <th class="text-center" style="min-width: 100px;">Vị trí đất</th>
                            <th class="text-center" style="min-width: 150px;">Mô tả vị trí</th>
                            <th class="text-center" style="min-width: 100px;">Tổng DT thu hồi</th>
                            <th class="text-center" style="min-width: 100px;">DT đất ở</th>
                            <th class="text-center" style="min-width: 100px;">DT đất NN</th>
                            <th class="text-center" style="min-width: 100px;">DT đất khác</th>
                            <th class="text-center" style="min-width: 120px;">Giá trị BT đất ở</th>
                            <th class="text-center" style="min-width: 120px;">Tổng giá trị BT đất</th>
                            <th class="text-center" style="min-width: 100px;">Tổng DT xây dựng</th>
                            <th class="text-center" style="min-width: 100px;">DT nhà</th>
                            <th class="text-center" style="min-width: 100px;">DT CT khác</th>
                            <th class="text-center" style="min-width: 100px;">DT sân</th>
                            <th class="text-center" style="min-width: 120px;">Tổng giá trị BT HT</th>
                            <th class="text-center" style="min-width: 100px;">Loại hồ sơ</th>
                            <th class="text-center" style="min-width: 150px;">Tiêu chuẩn TĐC</th>
                        </tr>
                    </thead>
                    <tbody id="table-body"></tbody>
                </table>
            </div>
        </div>
        <div class="block-content block-content-full bg-body-light d-flex justify-content-between">
            <a href="<?= Url::to(['update', 'id' => $model->id]) ?>" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Quay lại Bước 1</a>
            <?= Html::submitButton("Lưu và Tiếp tục <i class='fa fa-arrow-right'></i>", ['class' => 'btn btn-primary']) ?>
        </div>
    </div>
    <?= Html::endForm() ?>
</div>

<script>
var currentData = [];

function renderTable(data) {
    var html = '';
    data.forEach(function(row, index) {
        html += '<tr>';
        html += '<td class="text-center">';
        html += '<input type="checkbox" name="selection[]" value="' + index + '" class="row-checkbox" checked>';
        html += '<input type="hidden" name="HoDan[' + index + '][raw_data]" value=\'' + row.raw_data.replace(/'/g, "&#39;") + '\'>';
        html += '</td>';
        html += '<td>' + (row.ma_hs || '') + '</td>';
        html += '<td>' + (row.ten || '') + '</td>';
        html += '<td>' + (row.cccd || '') + '</td>';
        html += '<td>' + (row.diachi_thuongtru || '') + '</td>';
        html += '<td>' + (row.diachi_giaitoa || '') + '</td>';
        html += '<td>' + (row.giaitoa_id || '') + '</td>';
        html += '<td>' + (row.vitridat_id || '') + '</td>';
        html += '<td>' + (row.mota_vitri || '') + '</td>';
        html += '<td>' + (row.tong_dt_thuhoi || '') + '</td>';
        html += '<td>' + (row.dt_dat_o || '') + '</td>';
        html += '<td>' + (row.dt_dat_nn || '') + '</td>';
        html += '<td>' + (row.dt_dat_khac || '') + '</td>';
        html += '<td>' + (row.giatri_bt_dat_o || '') + '</td>';
        html += '<td>' + (row.tong_giatri_bt_dat || '') + '</td>';
        html += '<td>' + (row.tong_dt_xaydung || '') + '</td>';
        html += '<td>' + (row.dt_nha || '') + '</td>';
        html += '<td>' + (row.dt_congtrinh_khac || '') + '</td>';
        html += '<td>' + (row.dt_san || '') + '</td>';
        html += '<td>' + (row.tong_giatri_bt_ht || '') + '</td>';
        html += '<td>' + (row.hoso_id || '') + '</td>';
        html += '<td>' + (row.tieuchuan_tdc || '') + '</td>';
        html += '</tr>';
    });
    if (data.length > 0) {
        html += '<tr class="table-info fw-bold"><td colspan="22" class="text-left pl-3">Tổng số: ' + data.length + ' hộ dân</td></tr>';
    }
    document.getElementById('table-body').innerHTML = html;
}

var existingData = <?= json_encode($existingData ?? []) ?>;
if (existingData && existingData.length > 0) {
    currentData = existingData;
    renderTable(currentData);
    document.getElementById('table-container').style.display = 'block';
}

document.getElementById('check-all').addEventListener('change', function() {
    var checkboxes = document.querySelectorAll('.row-checkbox');
    for (var checkbox of checkboxes) {
        checkbox.checked = this.checked;
    }
});
</script>
