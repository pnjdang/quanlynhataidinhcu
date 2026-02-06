<?php
use yii\helpers\Html;
use yii\helpers\Url;
use kartik\form\ActiveForm;
use kartik\file\FileInput;

$this->title = 'Tạo đợt đăng ký - Bước 2: Cập nhật danh sách hộ dân';
?>

<div class="dot-dangky-step2">
    <!-- Stepper -->
    <div class="row mb-4">
        <div class="col-12">
            <ul class="nav nav-pills nav-fill bg-white p-2 rounded shadow-sm">
                <li class="nav-item"><a class="nav-link disabled" href="javascript:void(0)">1. Tạo đợt đăng ký</a></li>
                <li class="nav-item"><a class="nav-link active fw-bold" href="javascript:void(0)">2. Cập nhật danh sách</a></li>
                <li class="nav-item"><a class="nav-link disabled" href="javascript:void(0)">3. Chọn căn hộ/nền đất</a></li>
                <li class="nav-item"><a class="nav-link disabled" href="javascript:void(0)">4. Gửi thông báo</a></li>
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
                                    renderTable(res.data);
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
        <div class="block-content p-0">
            <div class="table-responsive">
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
        <div class="block-content block-content-full bg-body-light text-end">
            <?= Html::submitButton("Lưu và Tiếp tục <i class='fa fa-arrow-right'></i>", ['class' => 'btn btn-primary']) ?>
        </div>
    </div>
    <?= Html::endForm() ?>
</div>

<script>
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
    document.getElementById('table-body').innerHTML = html;
}

document.getElementById('check-all').addEventListener('change', function() {
    var checkboxes = document.querySelectorAll('.row-checkbox');
    for (var checkbox of checkboxes) {
        checkbox.checked = this.checked;
    }
});
</script>
