<?php
use yii\helpers\Html;
use yii\helpers\Url;
use kartik\form\ActiveForm;
use kartik\file\FileInput;
use yii\widgets\MaskedInput;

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
                            'uploadUrl' => Url::to(['save-import-direct', 'id' => $model->id]),
                            'showPreview' => false,
                            'showCaption' => true,
                            'showUpload' => true,
                            'uploadLabel' => 'Tải lên',
                            'uploadClass' => 'btn btn-success',
                            'browseLabel' =>  'Chọn file',
                            'removeLabel' => 'Xóa',
                        ],
                        'pluginEvents' => [
                            'fileuploaded' => "function(event, data, previewId, index) {
                                var res = data.response;
                                if (res.success) {
                                    alert('Tải lên thành công!');
                                    location.reload();
                                } else {
                                    alert(res.error || 'Tải lên thất bại');
                                }
                            }",
                        ],
                    ])->label(false) ?>
                    <?php ActiveForm::end(); ?>
                </div>
                <div class="col-lg-3">
                    <a class="btn btn-outline-success w-100 mb-2" href="<?= Yii::$app->homeUrl?>uploads/template/hodan_filemau.xlsx" download><i class="fa fa-download"></i> Tải file mẫu</a>
                </div>
            </div>
        </div>
    </div>

    <?= Html::beginForm(['step2', 'id' => $model->id], 'get', ['id' => 'form-save-step2', 'style' => '']) ?>
    <div class="block block-themed" id="table-container">
        <div class="block-header d-flex justify-content-between align-items-center">
            <h6 class="mb-0">Danh sách Hộ dân</h6>
            <div>
                <button type="button" class="btn btn-primary btn-sm me-1" id="btn-select-hodan"><i class="fa fa-users"></i> Chọn hộ dân</button>
                <button type="button" class="btn btn-success btn-sm" id="btn-add-hodan"><i class="fa fa-plus"></i> Thêm hộ dân</button>
            </div>
        </div>
        <div class="block-content p-2">
            <div id="no-data-message" class="alert alert-info" style="display: none;">
                <i class="fa fa-info-circle"></i> Chưa có dữ liệu hộ dân. Vui lòng tải lên file hoặc thêm hộ dân thủ công.
            </div>
            <div class="table-responsive p-1" id="table-wrapper" style="display: none;">
                <table class="table table-bordered table-striped table-vcenter text-nowrap" style="font-size: 13px;">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 80px;">Hành động</th>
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
        <div class="block-content block-content-full bg-body-light d-flex justify-content-between" id="button-wrapper" style="display: none;">
            <a href="<?= Url::to(['update', 'id' => $model->id]) ?>" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Quay lại Bước 1</a>
            <a href="<?= Url::to(['step3', 'id' => $model->id]) ?>" class="btn btn-primary">Tiếp tục <i class='fa fa-arrow-right'></i></a>
        </div>
    </div>
    <?= Html::endForm() ?>
</div>

<script>
var dotDangkyId = <?= $model->id ?>;

function renderTable(data) {
    var html = '';
    if (!Array.isArray(data) || data.length === 0) {
        console.log('renderTable: data is empty or not an array');
        return;
    }
    
    console.log('renderTable: processing', data.length, 'rows');
    data.forEach(function(row, index) {
        try {
            html += '<tr>';
            html += '<td class="text-center">';
            html += '<button type="button" class="btn btn-sm btn-danger btn-delete-hodan" data-hodan-id="' + (row.id || '') + '">';
            html += '<i class="fa fa-trash"></i> Xóa';
            html += '</button>';
            html += '</td>';
            html += '<td>' + htmlEncode(row.ma_hs || '') + '</td>';
            html += '<td>' + htmlEncode(row.ten || '') + '</td>';
            html += '<td>' + htmlEncode(row.cccd || '') + '</td>';
            html += '<td>' + htmlEncode(row.diachi_thuongtru || '') + '</td>';
            html += '<td>' + htmlEncode(row.diachi_giaitoa || '') + '</td>';
            html += '<td>' + htmlEncode(row.giaitoa_id || '') + '</td>';
            html += '<td>' + htmlEncode(row.vitridat_id || '') + '</td>';
            html += '<td>' + htmlEncode(row.mota_vitri || '') + '</td>';
            html += '<td>' + htmlEncode(row.tong_dt_thuhoi || '') + '</td>';
            html += '<td>' + htmlEncode(row.dt_dat_o || '') + '</td>';
            html += '<td>' + htmlEncode(row.dt_dat_nn || '') + '</td>';
            html += '<td>' + htmlEncode(row.dt_dat_khac || '') + '</td>';
            html += '<td>' + htmlEncode(row.giatri_bt_dat_o || '') + '</td>';
            html += '<td>' + htmlEncode(row.tong_giatri_bt_dat || '') + '</td>';
            html += '<td>' + htmlEncode(row.tong_dt_xaydung || '') + '</td>';
            html += '<td>' + htmlEncode(row.dt_nha || '') + '</td>';
            html += '<td>' + htmlEncode(row.dt_congtrinh_khac || '') + '</td>';
            html += '<td>' + htmlEncode(row.dt_san || '') + '</td>';
            html += '<td>' + htmlEncode(row.tong_giatri_bt_ht || '') + '</td>';
            html += '<td>' + htmlEncode(row.hoso_id || '') + '</td>';
            html += '<td>' + htmlEncode(row.tieuchuan_tdc || '') + '</td>';
            html += '</tr>';
        } catch(e) {
            console.error('Error rendering row', index, e);
        }
    });
    if (data.length > 0) {
        html += '<tr class="table-info fw-bold"><td colspan="22" class="text-left pl-3">Tổng số: ' + data.length + ' hộ dân</td></tr>';
    }
    document.getElementById('table-body').innerHTML = html;
    console.log('renderTable: html rendered');
    
    // Attach delete event listeners
    document.querySelectorAll('.btn-delete-hodan').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var hodanId = this.getAttribute('data-hodan-id');
            if (confirm('Bạn có chắc chắn muốn xóa hộ dân này khỏi đợt?')) {
                deleteHoDan(hodanId);
            }
        });
    });
    console.log('renderTable: delete buttons attached');
}

function htmlEncode(str) {
    var map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return String(str).replace(/[&<>"']/g, function(s) { return map[s]; });
}

function deleteHoDan(hodanId) {
    var csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    
    fetch('<?= Url::to(['delete-hodan-from-dot']) ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-CSRF-Token': csrfToken
        },
        body: new URLSearchParams({
            'dot_id': dotDangkyId,
            'hodan_id': hodanId,
            '_csrf': csrfToken
        })
    })
    .then(response => response.json())
    .then(res => {
        console.log('deleteHoDan response:', res);
        if (res.success) {
            alert('Xóa thành công!');
            loadHoDanData();
        } else {
            alert('Xóa thất bại: ' + (res.error || 'Lỗi không xác định'));
        }
    })
    .catch(error => {
        console.error('Delete error:', error);
        alert('Có lỗi xảy ra!');
    });
}

function loadHoDanData() {
    fetch('<?= Url::to(['get-hodan-list']) ?>?dot_id=' + dotDangkyId)
    .then(response => response.json())
    .then(res => {
        console.log('getHodanList response:', res);
        console.log('res.success:', res.success);
        console.log('res.data:', res.data);
        console.log('res.data length:', res.data ? res.data.length : 'null/undefined');
        
        if (res.success) {
            if (res.data && Array.isArray(res.data) && res.data.length > 0) {
                console.log('Rendering table with', res.data.length, 'rows');
                renderTable(res.data);
                document.getElementById('table-wrapper').style.display = 'block';
                document.getElementById('button-wrapper').style.display = 'flex';
                document.getElementById('no-data-message').style.display = 'none';
                console.log('Table displayed');
            } else {
                console.log('No data or empty array');
                document.getElementById('table-wrapper').style.display = 'none';
                document.getElementById('button-wrapper').style.display = 'none';
                document.getElementById('no-data-message').style.display = 'block';
                document.getElementById('no-data-message').innerHTML = '<i class="fa fa-info-circle"></i> Chưa có dữ liệu hộ dân. Vui lòng tải lên file hoặc thêm hộ dân thủ công.';
            }
        } else {
            console.error('loadHoDanData failed, success=false:', res.error);
            document.getElementById('table-wrapper').style.display = 'none';
            document.getElementById('button-wrapper').style.display = 'none';
            document.getElementById('no-data-message').style.display = 'block';
            document.getElementById('no-data-message').innerHTML = '<i class="fa fa-exclamation-triangle"></i> Lỗi tải dữ liệu: ' + (res.error || 'Không xác định');
        }
    })
    .catch(error => {
        console.error('Fetch error:', error);
        document.getElementById('table-wrapper').style.display = 'none';
        document.getElementById('button-wrapper').style.display = 'none';
        document.getElementById('no-data-message').style.display = 'block';
        document.getElementById('no-data-message').innerHTML = '<i class="fa fa-exclamation-triangle"></i> Lỗi kết nối: ' + error;
    });
}

// Load initial data
document.addEventListener('DOMContentLoaded', function() {
    loadHoDanData();
    
    // Handle add new ho dan button
    var btnAddHoDan = document.getElementById('btn-add-hodan');
    if (btnAddHoDan) {
        btnAddHoDan.addEventListener('click', function() {
            fetch('<?= Url::to(['/quanly/ho-dan/create-modal']) ?>?dot_id=' + dotDangkyId)
            .then(response => response.text())
            .then(html => {
                // Create modal HTML
                var modal = document.createElement('div');
                modal.className = 'modal fade';
                modal.id = 'modal-add-hodan';
                modal.setAttribute('tabindex', '-1');
                modal.innerHTML = '<div class="modal-dialog modal-xl" role="document">' +
                    '<div class="modal-content">' +
                    '<div class="modal-header">' +
                    '<h5 class="modal-title">Thêm hộ dân</h5>' +
                    '<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>' +
                    '</div>' +
                    '<form id="form-add-hodan" method="POST">' +
                    '<div class="modal-body">' + html + '</div>' +
                    '<div class="modal-footer">' +
                    '</form>' +
                    '</div></div>';
                
                document.body.appendChild(modal);
                
                // Reinitialize Yii and Select2 widgets
                setTimeout(function() {
                    // Call Yii JS initialization if available
                    if (typeof yii !== 'undefined' && yii.initModule) {
                        yii.initModule(modal);
                    }
                    
                    // Try to initialize Select2
                    var selects = modal.querySelectorAll('select.form-control');
                    selects.forEach(function(select) {
                        try {
                            if (typeof $ !== 'undefined' && $.fn.select2) {
                                var $select = $(select);
                                if (!$select.hasClass('select2-hidden-accessible')) {
                                    $select.select2({
                                        allowClear: true,
                                        width: '100%'
                                    });
                                }
                            }
                        } catch(e) {
                            console.warn('Select2 initialization failed:', e);
                        }
                    });
                }, 100);
                
                var bsModal = new bootstrap.Modal(modal);
                bsModal.show();
                
                // Handle form submit
                var form = document.getElementById('form-add-hodan');
                if (form) {
                    form.addEventListener('submit', function(e) {
                        e.preventDefault();
                        
                        var formData = new FormData(form);
                        // Ensure dot_id is in the request
                        formData.append('dot_id', dotDangkyId);
                        
                        var submitUrl = '<?= Url::to(['/quanly/ho-dan/create-modal']) ?>?dot_id=' + dotDangkyId;
                        console.log('Submitting to:', submitUrl);
                        
                        fetch(submitUrl, {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => response.text())
                        .then(response => {
                            console.log('Response:', response);
                            if (response === 'SUCCESS') {
                                alert('Thêm hộ dân thành công!');
                                bsModal.hide();
                                modal.remove();
                                loadHoDanData();
                            } else {
                                console.error('Error response:', response);
                                alert('Có lỗi xảy ra!');
                            }
                        })
                        .catch(error => {
                            console.error('Submit error:', error);
                            alert('Có lỗi xảy ra: ' + error);
                        });
                    });
                }
                
                // Clean up modal on hidden
                modal.addEventListener('hidden.bs.modal', function() {
                    modal.remove();
                });
            })
            .catch(error => {
                console.error('Load form error:', error);
                alert('Không thể tải form!');
            });
        });
    }

    // Handle select ho dan button
    var btnSelectHoDan = document.getElementById('btn-select-hodan');
    if (btnSelectHoDan) {
        btnSelectHoDan.addEventListener('click', function() {
            fetch('<?= Url::to(['select-hodan-modal']) ?>?id=' + dotDangkyId)
            .then(response => response.text())
            .then(html => {
                // Create modal HTML
                var modal = document.createElement('div');
                modal.className = 'modal fade';
                modal.id = 'modal-select-hodan';
                modal.setAttribute('tabindex', '-1');
                modal.innerHTML = '<div class="modal-dialog modal-xl" role="document">' +
                    '<div class="modal-content">' +
                    '<div class="modal-header">' +
                    '<h5 class="modal-title"><i class="fa fa-users"></i> Chọn hộ dân từ hệ thống</h5>' +
                    '<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>' +
                    '</div>' +
                    '<div class="modal-body" style="max-height: 70vh; overflow-y: auto;">' + html + '</div>' +
                    '<div class="modal-footer d-flex justify-content-between">' +
                    '<button type="button" class="btn btn-primary" id="btn-save-selected-hodan"><i class="fa fa-save"></i> Thêm vào đợt</button>' +
                    '<button type="button" class="btn btn-light" data-bs-dismiss="modal">Đóng</button>' +
                    '</div></div></div>';
                
                document.body.appendChild(modal);
                var bsModal = new bootstrap.Modal(modal);
                bsModal.show();
                
                // Reinitialize yii module and pjax inside modal if needed
                setTimeout(function() {
                    if (typeof yii !== 'undefined' && yii.initModule) {
                        yii.initModule(modal);
                    }
                }, 100);
                
                // Handle saving selected ho dan
                var btnSaveSelected = document.getElementById('btn-save-selected-hodan');
                if (btnSaveSelected) {
                    btnSaveSelected.addEventListener('click', function() {
                        var selectedIds = [];
                        modal.querySelectorAll('.select-hodan-checkbox:checked').forEach(function(cb) {
                            selectedIds.push(cb.value);
                        });
                        
                        if (selectedIds.length === 0) {
                            alert('Vui lòng chọn ít nhất một hộ dân!');
                            return;
                        }
                        
                        var csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                        
                        var params = new URLSearchParams();
                        selectedIds.forEach(function(id) {
                            params.append('hodan_ids[]', id);
                        });
                        params.append('_csrf', csrfToken);
                        
                        fetch('<?= Url::to(['add-hodan-to-dot']) ?>?id=' + dotDangkyId, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded',
                                'X-CSRF-Token': csrfToken
                            },
                            body: params
                        })
                        .then(response => response.json())
                        .then(res => {
                            if (res.success) {
                                alert(res.message || 'Thêm thành công!');
                                bsModal.hide();
                                modal.remove();
                                loadHoDanData();
                            } else {
                                alert(res.message || 'Có lỗi xảy ra!');
                            }
                        })
                        .catch(error => {
                            console.error('Submit error:', error);
                            alert('Có lỗi xảy ra: ' + error);
                        });
                    });
                }
                
                // Clean up modal on hidden
                modal.addEventListener('hidden.bs.modal', function() {
                    modal.remove();
                });
            })
            .catch(error => {
                console.error('Load modal error:', error);
                alert('Không thể tải danh sách hộ dân!');
            });
        });
    }
});
</script>
