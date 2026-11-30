<?php

use yii\helpers\Html;
use kartik\date\DatePickerAsset;

/* @var $this yii\web\View */
/* @var $models app\modules\quanly\models\QdBotriDieuchinh[] */
/* @var $canEdit bool */
/* @var $inputPrefix string */

$canEdit = isset($canEdit) ? (bool) $canEdit : true;
$inputPrefix = isset($inputPrefix) ? $inputPrefix : 'QdDieuChinh';
$models = isset($models) && is_array($models) ? $models : [];
$widgetId = 'qd-dc-' . uniqid();
if ($canEdit) {
    DatePickerAsset::register($this);
    $this->registerCss('.datepicker-dropdown { z-index: 1080 !important; }');
}
?>
<div class="qd-dieuchinh-wrapper mt-2" id="<?= Html::encode($widgetId) ?>">
    <?php if ($canEdit): ?>
        <input type="hidden" name="qd_dieuchinh_submitted" value="1">
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-bordered table-sm align-middle mb-2 qd-dc-table">
            <thead class="table-light">
                <tr>
                    <th class="text-center" style="width: 48px;">STT</th>
                    <th style="width: 24%;">Số QĐ điều chỉnh <span class="text-danger">*</span></th>
                    <th style="width: 175px;">Ngày ban hành</th>
                    <th style="width: 24%;">Nơi ban hành</th>
                    <th>Ghi chú</th>
                    <?php if ($canEdit): ?>
                        <th class="text-center" style="width: 165px;">Thao tác</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody class="qd-dc-tbody">
                <?php if (empty($models)): ?>
                    <tr class="qd-dc-empty">
                        <td colspan="<?= $canEdit ? 6 : 5 ?>" class="text-center text-muted py-3 fst-italic">
                            Chưa có quyết định bố trí điều chỉnh nào.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($models as $idx => $item):
                        $rowKey = 'e_' . $idx;
                        $ngayDisp = $item->formatDisplayDate();
                    ?>
                        <tr class="qd-dc-row">
                            <td class="text-center qd-dc-stt"><?= $idx + 1 ?></td>
                            <td>
                                <span class="qd-disp fw-semibold text-primary"><?= Html::encode($item->so_qd) ?></span>
                                <?php if ($canEdit): ?>
                                    <input type="hidden" name="<?= Html::encode($inputPrefix) ?>[<?= $rowKey ?>][id]" value="<?= (int) $item->id ?>">
                                    <input type="text" class="form-control form-control-sm qd-inp d-none" name="<?= Html::encode($inputPrefix) ?>[<?= $rowKey ?>][so_qd]" value="<?= Html::encode($item->so_qd) ?>" placeholder="Số QĐ điều chỉnh...">
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="qd-disp"><?= Html::encode($ngayDisp) ?></span>
                                <?php if ($canEdit): ?>
                                    <div class="input-group input-group-sm qd-inp d-none">
                                        <span class="input-group-text qd-date-trigger" style="cursor: pointer;" title="Chọn ngày"><i class="fa fa-calendar-alt"></i></span>
                                        <input type="text" class="form-control qd-date-inp" name="<?= Html::encode($inputPrefix) ?>[<?= $rowKey ?>][ngay_qd]" value="<?= Html::encode($ngayDisp) ?>" placeholder="dd/mm/yyyy" autocomplete="off">
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="qd-disp"><?= Html::encode($item->noi_ban_hanh) ?></span>
                                <?php if ($canEdit): ?>
                                    <input type="text" class="form-control form-control-sm qd-inp d-none" name="<?= Html::encode($inputPrefix) ?>[<?= $rowKey ?>][noi_ban_hanh]" value="<?= Html::encode($item->noi_ban_hanh) ?>" placeholder="Ủy ban / Cơ quan ban hành...">
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="qd-disp"><?= Html::encode($item->ghi_chu) ?></span>
                                <?php if ($canEdit): ?>
                                    <input type="text" class="form-control form-control-sm qd-inp d-none" name="<?= Html::encode($inputPrefix) ?>[<?= $rowKey ?>][ghi_chu]" value="<?= Html::encode($item->ghi_chu) ?>" placeholder="Ghi chú...">
                                <?php endif; ?>
                            </td>
                            <?php if ($canEdit): ?>
                                <td class="text-center text-nowrap">
                                    <button type="button" class="btn btn-sm btn-outline-primary qd-btn-edit me-1">
                                        <i class="fa fa-pen me-1"></i>Chỉnh sửa
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger qd-btn-del">
                                        <i class="fa fa-trash me-1"></i>Xóa
                                    </button>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
            <?php if ($canEdit): ?>
                <tfoot>
                    <tr>
                        <td colspan="6" class="text-center bg-light">
                            <button type="button" class="btn btn-sm btn-link fw-bold text-primary text-decoration-none qd-btn-add">
                                <i class="fa fa-plus-circle me-1"></i> Thêm một dòng
                            </button>
                        </td>
                    </tr>
                </tfoot>
            <?php endif; ?>
        </table>
    </div>
</div>

<?php if ($canEdit):
    $prefixJs = json_encode($inputPrefix);
    $wrapIdJs = json_encode($widgetId);
    $this->registerJs(<<<JS
(function () {
    var wrap = document.getElementById({$wrapIdJs});
    if (!wrap) return;
    var prefix = {$prefixJs};
    var rowCounter = wrap.querySelectorAll('.qd-dc-row').length + 100;

    function renumber() {
        var rows = wrap.querySelectorAll('.qd-dc-row');
        var emptyRow = wrap.querySelector('.qd-dc-empty');
        if (rows.length === 0) {
            if (!emptyRow) {
                var tr = document.createElement('tr');
                tr.className = 'qd-dc-empty';
                tr.innerHTML = '<td colspan="6" class="text-center text-muted py-3 fst-italic">Chưa có quyết định bố trí điều chỉnh nào.</td>';
                wrap.querySelector('.qd-dc-tbody').appendChild(tr);
            }
        } else {
            if (emptyRow) emptyRow.remove();
            rows.forEach(function (r, idx) {
                var stt = r.querySelector('.qd-dc-stt');
                if (stt) stt.textContent = idx + 1;
            });
        }
    }

    function initDatePickers(container) {
        if (!window.jQuery || !container) return;
        var $ = window.jQuery;
        var inputs = $(container).find('.qd-date-inp').filter(function () {
            return !this.dataset.dpInit;
        });
        if (!inputs.length) return;
        var opts = {
            autoclose: true,
            format: 'dd/mm/yyyy',
            todayHighlight: true,
            container: 'body'
        };
        if ($.fn.kvDatepicker) {
            inputs.kvDatepicker(opts);
        } else if ($.fn.datepicker) {
            inputs.datepicker(opts);
        }
        inputs.each(function () {
            this.dataset.dpInit = '1';
        });
    }

    function openEdit(tr) {
        if (!tr) return;
        var disps = tr.querySelectorAll('.qd-disp');
        var inps = tr.querySelectorAll('.qd-inp');
        var btn = tr.querySelector('.qd-btn-edit');

        disps.forEach(function (el) { el.classList.add('d-none'); });
        inps.forEach(function (el) { el.classList.remove('d-none'); });
        if (btn) {
            btn.classList.add('d-none');
        }
        initDatePickers(tr);
        var firstInp = tr.querySelector('input[type="text"]');
        if (firstInp) firstInp.focus();
    }

    wrap.addEventListener('click', function (e) {
        var trigger = e.target.closest('.qd-date-trigger');
        if (trigger) {
            var row = trigger.closest('.qd-dc-row');
            var inp = trigger.parentElement ? trigger.parentElement.querySelector('.qd-date-inp') : null;
            if (inp) {
                initDatePickers(row || wrap);
                if (window.jQuery && window.jQuery.fn.kvDatepicker) {
                    window.jQuery(inp).kvDatepicker('show');
                } else if (window.jQuery && window.jQuery.fn.datepicker) {
                    window.jQuery(inp).datepicker('show');
                } else {
                    inp.focus();
                }
            }
            return;
        }

        var addBtn = e.target.closest('.qd-btn-add');
        if (addBtn) {
            rowCounter++;
            var key = 'n_' + rowCounter;
            var emptyRow = wrap.querySelector('.qd-dc-empty');
            if (emptyRow) emptyRow.remove();

            var tr = document.createElement('tr');
            tr.className = 'qd-dc-row';
            tr.innerHTML =
                '<td class="text-center qd-dc-stt"></td>' +
                '<td><span class="qd-disp fw-semibold text-primary d-none"></span>' +
                '<input type="hidden" name="' + prefix + '[' + key + '][id]" value="0">' +
                '<input type="text" class="form-control form-control-sm qd-inp" name="' + prefix + '[' + key + '][so_qd]" placeholder="Số QĐ điều chỉnh..."></td>' +
                '<td><span class="qd-disp d-none"></span>' +
                '<div class="input-group input-group-sm qd-inp">' +
                '<span class="input-group-text qd-date-trigger" style="cursor: pointer;" title="Chọn ngày"><i class="fa fa-calendar-alt"></i></span>' +
                '<input type="text" class="form-control qd-date-inp" name="' + prefix + '[' + key + '][ngay_qd]" placeholder="dd/mm/yyyy" autocomplete="off">' +
                '</div></td>' +
                '<td><span class="qd-disp d-none"></span>' +
                '<input type="text" class="form-control form-control-sm qd-inp" name="' + prefix + '[' + key + '][noi_ban_hanh]" placeholder="Ủy ban / Cơ quan ban hành..."></td>' +
                '<td><span class="qd-disp d-none"></span>' +
                '<input type="text" class="form-control form-control-sm qd-inp" name="' + prefix + '[' + key + '][ghi_chu]" placeholder="Ghi chú..."></td>' +
                '<td class="text-center text-nowrap">' +
                '<button type="button" class="btn btn-sm btn-outline-danger qd-btn-del"><i class="fa fa-trash me-1"></i>Xóa</button>' +
                '</td>';
            wrap.querySelector('.qd-dc-tbody').appendChild(tr);
            renumber();
            initDatePickers(tr);
            var firstInp = tr.querySelector('input[type="text"]');
            if (firstInp) firstInp.focus();
            return;
        }

        var editBtn = e.target.closest('.qd-btn-edit');
        if (editBtn) {
            openEdit(editBtn.closest('.qd-dc-row'));
            return;
        }

        var delBtn = e.target.closest('.qd-btn-del');
        if (delBtn) {
            var tr = delBtn.closest('.qd-dc-row');
            if (tr && confirm('Xóa dòng Quyết định điều chỉnh này?')) {
                tr.remove();
                renumber();
            }
        }
    });
})();
JS
    );
endif; ?>
