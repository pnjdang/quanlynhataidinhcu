<?php

use app\modules\quanly\models\ChuHo;
use yii\helpers\Html;
use yii\widgets\MaskedInputAsset;
use kartik\date\DatePickerAsset;

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\CanHo|app\modules\quanly\models\NenDat */

MaskedInputAsset::register($this);
DatePickerAsset::register($this);
$this->registerCss('.datepicker-dropdown { z-index: 1080 !important; }');

// Lấy danh sách chủ hộ đã lưu
$chuHos = [];
if (!empty($model->id)) {
    $chuHos = $model->chuHos;
}
?>

<div class="chuho-section">
    <input type="hidden" name="chuho_submitted" value="1">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h6 class="fw-bold text-primary mb-0">
            <i class="fa fa-users me-1"></i> Danh sách Chủ hộ / Thành viên trong hộ
        </h6>
    </div>
    <p class="text-muted small mb-3">
        Quản lý thông tin tất cả các thành viên/đồng sở hữu của hộ dân. Nhập vai trò hoặc mối quan hệ tại cột Ghi chú nếu cần.
    </p>

    <div class="table-responsive">
        <table class="table table-bordered table-sm align-middle table-hover mb-0" id="table-chuho">
            <thead class="table-light text-center small">
                <tr>
                    <th style="width: 40px;">STT</th>
                    <th style="min-width: 180px;">Họ và tên <span class="text-danger">*</span></th>
                    <th style="width: 170px;">Ngày sinh</th>
                    <th style="width: 150px;">Số CCCD (12 số)</th>
                    <th style="width: 170px;">Ngày cấp</th>
                    <th style="min-width: 140px;">Nơi cấp</th>
                    <th style="width: 130px;">Số ĐT</th>
                    <th style="min-width: 140px;">Ghi chú</th>
                    <th style="width: 50px;">Xóa</th>
                </tr>
            </thead>
            <tbody>
                <tr id="chuho-empty-row" style="<?= empty($chuHos) ? '' : 'display:none;' ?>">
                    <td colspan="9" class="text-center text-muted py-3 fst-italic">
                        Chưa có thông tin chủ hộ / thành viên trong hộ.
                    </td>
                </tr>
                <?php foreach ($chuHos as $index => $item): ?>
                    <?php 
                        $ngaysinhDisp = ChuHo::toDisplayDate($item->ngaysinh);
                        $ngaycapDisp = ChuHo::toDisplayDate($item->ngaycap);
                    ?>
                    <tr class="chuho-row" data-index="<?= $index ?>">
                        <td class="text-center fw-bold text-muted row-stt"><?= $index + 1 ?></td>
                        <td>
                            <input type="text" 
                                   name="ChuHo[<?= $index ?>][hoten]" 
                                   class="form-control form-control-sm chuho-hoten" 
                                   value="<?= Html::encode($item->hoten) ?>" 
                                   placeholder="Họ và tên...">
                        </td>
                        <td>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text chuho-date-trigger" style="cursor: pointer;" title="Chọn ngày"><i class="fa fa-calendar-alt"></i></span>
                                <input type="text" 
                                       name="ChuHo[<?= $index ?>][ngaysinh]" 
                                       class="form-control chuho-date chuho-ngaysinh" 
                                       value="<?= Html::encode($ngaysinhDisp) ?>" 
                                       placeholder="dd/mm/yyyy" 
                                       autocomplete="off">
                            </div>
                        </td>
                        <td>
                            <input type="text" 
                                   name="ChuHo[<?= $index ?>][cccd]" 
                                   class="form-control form-control-sm chuho-cccd" 
                                   value="<?= Html::encode($item->cccd) ?>" 
                                   placeholder="12 số CCCD" 
                                   maxlength="12"
                                   oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 12)">
                        </td>
                        <td>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text chuho-date-trigger" style="cursor: pointer;" title="Chọn ngày"><i class="fa fa-calendar-alt"></i></span>
                                <input type="text" 
                                       name="ChuHo[<?= $index ?>][ngaycap]" 
                                       class="form-control chuho-date chuho-ngaycap" 
                                       value="<?= Html::encode($ngaycapDisp) ?>" 
                                       placeholder="dd/mm/yyyy" 
                                       autocomplete="off">
                            </div>
                        </td>
                        <td>
                            <input type="text" 
                                   name="ChuHo[<?= $index ?>][noicap]" 
                                   class="form-control form-control-sm" 
                                   value="<?= Html::encode($item->noicap) ?>" 
                                   placeholder="Nơi cấp...">
                        </td>
                        <td>
                            <input type="text" 
                                   name="ChuHo[<?= $index ?>][sdt]" 
                                   class="form-control form-control-sm chuho-sdt" 
                                   value="<?= Html::encode($item->sdt) ?>" 
                                   placeholder="Số ĐT...">
                        </td>
                        <td>
                            <input type="text" 
                                   name="ChuHo[<?= $index ?>][ghichu]" 
                                   class="form-control form-control-sm" 
                                   value="<?= Html::encode($item->ghichu) ?>" 
                                   placeholder="Ghi chú...">
                        </td>
                        <td class="text-center">
                            <button type="button" 
                                    class="btn btn-outline-danger btn-sm btn-remove-chuho" 
                                    title="Xóa dòng này">
                                <i class="fa fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="9" class="text-center bg-light">
                        <button type="button" class="btn btn-sm btn-link fw-bold text-primary text-decoration-none" id="btn-add-chuho">
                            <i class="fa fa-plus-circle me-1"></i> Thêm chủ hộ / thành viên
                        </button>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<template id="chuho-row-template">
    <tr class="chuho-row" data-index="__INDEX__">
        <td class="text-center fw-bold text-muted row-stt">__STT__</td>
        <td>
            <input type="text" 
                   name="ChuHo[__INDEX__][hoten]" 
                   class="form-control form-control-sm chuho-hoten" 
                   placeholder="Họ và tên...">
        </td>
        <td>
            <div class="input-group input-group-sm">
                <span class="input-group-text chuho-date-trigger" style="cursor: pointer;" title="Chọn ngày"><i class="fa fa-calendar-alt"></i></span>
                <input type="text" 
                       name="ChuHo[__INDEX__][ngaysinh]" 
                       class="form-control chuho-date chuho-ngaysinh" 
                       placeholder="dd/mm/yyyy" 
                       autocomplete="off">
            </div>
        </td>
        <td>
            <input type="text" 
                   name="ChuHo[__INDEX__][cccd]" 
                   class="form-control form-control-sm chuho-cccd" 
                   placeholder="12 số CCCD" 
                   maxlength="12"
                   oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 12)">
        </td>
        <td>
            <div class="input-group input-group-sm">
                <span class="input-group-text chuho-date-trigger" style="cursor: pointer;" title="Chọn ngày"><i class="fa fa-calendar-alt"></i></span>
                <input type="text" 
                       name="ChuHo[__INDEX__][ngaycap]" 
                       class="form-control chuho-date chuho-ngaycap" 
                       placeholder="dd/mm/yyyy" 
                       autocomplete="off">
            </div>
        </td>
        <td>
            <input type="text" 
                   name="ChuHo[__INDEX__][noicap]" 
                   class="form-control form-control-sm" 
                   placeholder="Nơi cấp...">
        </td>
        <td>
            <input type="text" 
                   name="ChuHo[__INDEX__][sdt]" 
                   class="form-control form-control-sm chuho-sdt" 
                   placeholder="Số ĐT...">
        </td>
        <td>
            <input type="text" 
                   name="ChuHo[__INDEX__][ghichu]" 
                   class="form-control form-control-sm" 
                   placeholder="Ghi chú...">
        </td>
        <td class="text-center">
            <button type="button" class="btn btn-outline-danger btn-sm btn-remove-chuho" title="Xóa dòng này">
                <i class="fa fa-trash"></i>
            </button>
        </td>
    </tr>
</template>

<?php
$js = <<<JS
(function () {
    var tableBody = document.querySelector('#table-chuho tbody');
    var btnAdd = document.getElementById('btn-add-chuho');
    var templateElem = document.getElementById('chuho-row-template');
    if (!tableBody || !templateElem) return;
    var templateHtml = templateElem.innerHTML;

    // Khởi tạo mask & datepicker cho 1 container / row
    function initPlugins(context) {
        if (typeof $ === 'undefined') return;

        // Mask 12 số cho CCCD
        if ($.fn.inputmask) {
            $(context).find('.chuho-cccd').inputmask({
                mask: '999999999999',
                placeholder: '',
                clearIncomplete: false
            });
            $(context).find('.chuho-sdt').inputmask({
                mask: ['9999 999 999', '9999 999 999 9'],
                placeholder: '',
                clearIncomplete: false
            });
            $(context).find('.chuho-date').inputmask({
                alias: 'datetime',
                inputFormat: 'dd/mm/yyyy',
                placeholder: 'dd/mm/yyyy',
                clearIncomplete: false
            });
        }

        // DatePicker UI
        var dateInputs = $(context).find('.chuho-date').filter(function () {
            return !this.dataset.dpInit;
        });
        if (dateInputs.length) {
            var dpOpts = {
                autoclose: true,
                format: 'dd/mm/yyyy',
                todayHighlight: true,
                container: 'body'
            };
            if ($.fn.kvDatepicker) {
                dateInputs.kvDatepicker(dpOpts);
            } else if ($.fn.datepicker) {
                dateInputs.datepicker(dpOpts);
            }
            dateInputs.each(function () {
                this.dataset.dpInit = '1';
            });
        }
    }

    // Cập nhật lại số thứ tự và trạng thái dòng trống
    function refreshRows() {
        var rows = tableBody.querySelectorAll('tr.chuho-row');
        var emptyRow = document.getElementById('chuho-empty-row');
        if (emptyRow) {
            emptyRow.style.display = (rows.length === 0) ? '' : 'none';
        }
        rows.forEach(function (row, idx) {
            var sttElem = row.querySelector('.row-stt');
            if (sttElem) sttElem.textContent = idx + 1;
        });
    }

    // Thêm dòng mới
    if (btnAdd) {
        btnAdd.addEventListener('click', function () {
            var newIndex = new Date().getTime(); // Dùng timestamp để tránh trùng lặp name input
            var newStt = tableBody.querySelectorAll('tr.chuho-row').length + 1;
            
            var rowHtml = templateHtml
                .replace(/__INDEX__/g, newIndex)
                .replace(/__STT__/g, newStt);

            var tempDiv = document.createElement('tbody');
            tempDiv.innerHTML = rowHtml;
            var newRow = tempDiv.firstElementChild;

            tableBody.appendChild(newRow);
            initPlugins(newRow);
            refreshRows();
        });
    }

    // Mở lịch khi bấm icon & xóa dòng
    tableBody.addEventListener('click', function (e) {
        var trigger = e.target.closest('.chuho-date-trigger');
        if (trigger) {
            var row = trigger.closest('tr.chuho-row');
            var inp = trigger.parentElement ? trigger.parentElement.querySelector('.chuho-date') : null;
            if (inp) {
                initPlugins(row || tableBody);
                if (typeof $ !== 'undefined' && $.fn.kvDatepicker) {
                    $(inp).kvDatepicker('show');
                } else if (typeof $ !== 'undefined' && $.fn.datepicker) {
                    $(inp).datepicker('show');
                } else {
                    inp.focus();
                }
            }
            return;
        }

        var btn = e.target.closest('.btn-remove-chuho');
        if (!btn) return;

        var row = btn.closest('tr.chuho-row');
        if (row) {
            row.remove();
            refreshRows();
        }
    });

    // Khởi tạo ban đầu
    initPlugins(tableBody);
    refreshRows();
})();
JS;
$this->registerJs($js);
?>
