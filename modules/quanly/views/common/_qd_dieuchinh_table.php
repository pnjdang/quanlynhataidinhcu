<?php

use yii\helpers\Html;
use yii\helpers\Url;
use kartik\date\DatePickerAsset;

/* @var $this yii\web\View */
/* @var $models app\modules\quanly\models\QdBotriDieuchinh[] */
/* @var $canEdit bool */
/* @var $inputPrefix string */
/* @var $fileInputPrefix string */

$canEdit = isset($canEdit) ? (bool) $canEdit : true;
$inputPrefix = isset($inputPrefix) ? $inputPrefix : 'QdDieuChinh';
$fileInputPrefix = isset($fileInputPrefix) ? $fileInputPrefix : 'QdDieuChinhFiles';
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
                    <th class="text-center" style="width: 46px;">STT</th>
                    <th style="width: 22%;">Số Quyết định <span class="text-danger">*</span></th>
                    <th style="width: 150px;">Ngày ban hành</th>
                    <th style="width: 19%;">Nơi ban hành</th>
                    <th style="width: 15%;">Ghi chú</th>
                    <th style="width: 20%;">File đính kèm</th>
                    <?php if ($canEdit): ?>
                        <th class="text-center" style="width: 120px;">Thao tác</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody class="qd-dc-tbody">
                <?php if (empty($models)): ?>
                    <?php if ($canEdit): ?>
                        <!-- Dòng đầu mặc định là Quyết định bố trí ban đầu -->
                        <tr class="qd-dc-row">
                            <td class="text-center qd-dc-stt">1</td>
                            <td>
                                <span class="badge bg-primary text-white mb-1 qd-role-badge">Ban đầu</span>
                                <input type="hidden" name="<?= Html::encode($inputPrefix) ?>[n_0][id]" value="0">
                                <input type="text" class="form-control form-control-sm qd-inp" name="<?= Html::encode($inputPrefix) ?>[n_0][so_qd]" placeholder="Số Quyết định ban đầu...">
                            </td>
                            <td>
                                <div class="input-group input-group-sm qd-inp">
                                    <span class="input-group-text qd-date-trigger" style="cursor: pointer;" title="Chọn ngày"><i class="fa fa-calendar-alt"></i></span>
                                    <input type="text" class="form-control qd-date-inp" name="<?= Html::encode($inputPrefix) ?>[n_0][ngay_qd]" placeholder="dd/mm/yyyy" autocomplete="off">
                                </div>
                            </td>
                            <td>
                                <input type="text" class="form-control form-control-sm qd-inp" name="<?= Html::encode($inputPrefix) ?>[n_0][noi_ban_hanh]" placeholder="Ủy ban / Cơ quan ban hành...">
                            </td>
                            <td>
                                <input type="text" class="form-control form-control-sm qd-inp" name="<?= Html::encode($inputPrefix) ?>[n_0][ghi_chu]" placeholder="Ghi chú...">
                            </td>
                            <td>
                                <input type="file" multiple class="form-control form-control-sm qd-file-inp" name="<?= Html::encode($fileInputPrefix) ?>[n_0][]" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.zip,.rar,.7z,image/*">
                                <div class="form-text small text-muted mb-0">Chọn được nhiều file</div>
                            </td>
                            <td class="text-center text-nowrap">
                                <button type="button" class="btn btn-sm btn-outline-danger qd-btn-del" title="Xóa dòng">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    <?php else: ?>
                        <tr class="qd-dc-empty">
                            <td colspan="6" class="text-center text-muted py-3 fst-italic">
                                Chưa có Quyết định bố trí tái định cư nào.
                            </td>
                        </tr>
                    <?php endif; ?>
                <?php else: ?>
                    <?php foreach ($models as $idx => $item):
                        $rowKey = 'e_' . $idx;
                        $ngayDisp = $item->formatDisplayDate();
                        $isBanDau = ($idx === 0);
                        $rowFiles = $item->files ?? [];
                    ?>
                        <tr class="qd-dc-row" data-row-key="<?= Html::encode($rowKey) ?>">
                            <td class="text-center qd-dc-stt"><?= $idx + 1 ?></td>
                            <td>
                                <?php if ($isBanDau): ?>
                                    <span class="badge bg-primary text-white mb-1 qd-role-badge">Ban đầu</span><br>
                                <?php else: ?>
                                    <span class="badge bg-info text-white mb-1 qd-role-badge">Điều chỉnh / Bổ sung</span><br>
                                <?php endif; ?>
                                <span class="qd-disp fw-semibold text-primary"><?= Html::encode($item->so_qd) ?></span>
                                <?php if ($canEdit): ?>
                                    <input type="hidden" name="<?= Html::encode($inputPrefix) ?>[<?= $rowKey ?>][id]" value="<?= (int) $item->id ?>">
                                    <input type="text" class="form-control form-control-sm qd-inp d-none mt-1" name="<?= Html::encode($inputPrefix) ?>[<?= $rowKey ?>][so_qd]" value="<?= Html::encode($item->so_qd) ?>" placeholder="Số Quyết định...">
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
                            <td>
                                <?php if (!empty($rowFiles)): ?>
                                    <ul class="list-unstyled mb-1 qd-file-list">
                                        <?php foreach ($rowFiles as $rf): ?>
                                            <li class="d-flex align-items-center justify-content-between gap-1 small mb-1 qd-file-item">
                                                <a href="<?= Url::to(['download-file', 'id' => $rf->id]) ?>" target="_blank" class="text-truncate text-decoration-none" style="max-width: 170px;" title="<?= Html::encode($rf->file_name) ?>">
                                                    <i class="fa fa-paperclip me-1 text-primary"></i><?= Html::encode($rf->file_name) ?>
                                                </a>
                                                <?php if ($canEdit): ?>
                                                    <button type="button" class="btn btn-link btn-sm text-danger p-0 qd-btn-rm-file" data-file-id="<?= (int) $rf->id ?>" data-row-key="<?= Html::encode($rowKey) ?>" title="Gỡ file này khi lưu">
                                                        <i class="fa fa-times"></i>
                                                    </button>
                                                <?php endif; ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php elseif (!$canEdit): ?>
                                    <span class="text-muted small fst-italic">—</span>
                                <?php endif; ?>
                                <?php if ($canEdit): ?>
                                    <div class="qd-deleted-files-bag"></div>
                                    <input type="file" multiple class="form-control form-control-sm qd-file-inp mt-1" name="<?= Html::encode($fileInputPrefix) ?>[<?= $rowKey ?>][]" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.zip,.rar,.7z,image/*">
                                <?php endif; ?>
                            </td>
                            <?php if ($canEdit): ?>
                                <td class="text-center text-nowrap">
                                    <button type="button" class="btn btn-sm btn-outline-primary qd-btn-edit me-1" title="Chỉnh sửa">
                                        <i class="fa fa-pen"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger qd-btn-del" title="Xóa dòng">
                                        <i class="fa fa-trash"></i>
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
                        <td colspan="7" class="text-center bg-light">
                            <button type="button" class="btn btn-sm btn-link fw-bold text-primary text-decoration-none qd-btn-add">
                                <i class="fa fa-plus-circle me-1"></i> Thêm dòng Quyết định (điều chỉnh / bổ sung / cấp mới)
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
    $filePrefixJs = json_encode($fileInputPrefix);
    $wrapIdJs = json_encode($widgetId);
    $this->registerJs(<<<JS
(function () {
    var wrap = document.getElementById({$wrapIdJs});
    if (!wrap) return;
    var prefix = {$prefixJs};
    var filePrefix = {$filePrefixJs};
    var rowCounter = wrap.querySelectorAll('.qd-dc-row').length + 100;

    function renumber() {
        var rows = wrap.querySelectorAll('.qd-dc-row');
        var emptyRow = wrap.querySelector('.qd-dc-empty');
        if (rows.length === 0) {
            if (!emptyRow) {
                var tr = document.createElement('tr');
                tr.className = 'qd-dc-empty';
                tr.innerHTML = '<td colspan="7" class="text-center text-muted py-3 fst-italic">Chưa có Quyết định bố trí tái định cư nào.</td>';
                wrap.querySelector('.qd-dc-tbody').appendChild(tr);
            }
        } else {
            if (emptyRow) emptyRow.remove();
            rows.forEach(function (r, idx) {
                var stt = r.querySelector('.qd-dc-stt');
                if (stt) stt.textContent = idx + 1;
                var badge = r.querySelector('.qd-role-badge');
                if (badge) {
                    if (idx === 0) {
                        badge.className = 'badge bg-primary text-white mb-1 qd-role-badge';
                        badge.textContent = 'Ban đầu';
                    } else {
                        badge.className = 'badge bg-info text-white mb-1 qd-role-badge';
                        badge.textContent = 'Điều chỉnh / Bổ sung';
                    }
                }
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

    // Khởi tạo datepicker cho dòng mặc định ban đầu (nếu đang mở sẵn)
    initDatePickers(wrap);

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

        var rmFileBtn = e.target.closest('.qd-btn-rm-file');
        if (rmFileBtn) {
            var fileId = rmFileBtn.getAttribute('data-file-id');
            var rowKey = rmFileBtn.getAttribute('data-row-key');
            var row = rmFileBtn.closest('.qd-dc-row');
            var item = rmFileBtn.closest('.qd-file-item');
            if (row && fileId && confirm('Gỡ file đính kèm này khỏi Quyết định khi bấm Lưu?')) {
                var bag = row.querySelector('.qd-deleted-files-bag');
                if (bag) {
                    var hid = document.createElement('input');
                    hid.type = 'hidden';
                    hid.name = prefix + '[' + rowKey + '][delete_file_ids][]';
                    hid.value = fileId;
                    bag.appendChild(hid);
                }
                if (item) item.remove();
            }
            return;
        }

        var addBtn = e.target.closest('.qd-btn-add');
        if (addBtn) {
            rowCounter++;
            var key = 'n_' + rowCounter;
            var emptyRow = wrap.querySelector('.qd-dc-empty');
            if (emptyRow) emptyRow.remove();

            var isFirst = wrap.querySelectorAll('.qd-dc-row').length === 0;
            var badgeHtml = isFirst
                ? '<span class="badge bg-primary text-white mb-1 qd-role-badge">Ban đầu</span>'
                : '<span class="badge bg-info text-white mb-1 qd-role-badge">Điều chỉnh / Bổ sung</span>';
            var ph = isFirst ? 'Số Quyết định ban đầu...' : 'Số Quyết định...';

            var tr = document.createElement('tr');
            tr.className = 'qd-dc-row';
            tr.setAttribute('data-row-key', key);
            tr.innerHTML =
                '<td class="text-center qd-dc-stt"></td>' +
                '<td>' + badgeHtml +
                '<input type="hidden" name="' + prefix + '[' + key + '][id]" value="0">' +
                '<input type="text" class="form-control form-control-sm qd-inp" name="' + prefix + '[' + key + '][so_qd]" placeholder="' + ph + '"></td>' +
                '<td><div class="input-group input-group-sm qd-inp">' +
                '<span class="input-group-text qd-date-trigger" style="cursor: pointer;" title="Chọn ngày"><i class="fa fa-calendar-alt"></i></span>' +
                '<input type="text" class="form-control qd-date-inp" name="' + prefix + '[' + key + '][ngay_qd]" placeholder="dd/mm/yyyy" autocomplete="off">' +
                '</div></td>' +
                '<td><input type="text" class="form-control form-control-sm qd-inp" name="' + prefix + '[' + key + '][noi_ban_hanh]" placeholder="Ủy ban / Cơ quan ban hành..."></td>' +
                '<td><input type="text" class="form-control form-control-sm qd-inp" name="' + prefix + '[' + key + '][ghi_chu]" placeholder="Ghi chú..."></td>' +
                '<td><input type="file" multiple class="form-control form-control-sm qd-file-inp" name="' + filePrefix + '[' + key + '][]" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.zip,.rar,.7z,image/*"></td>' +
                '<td class="text-center text-nowrap">' +
                '<button type="button" class="btn btn-sm btn-outline-danger qd-btn-del" title="Xóa dòng"><i class="fa fa-trash"></i></button>' +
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
            if (tr && confirm('Xóa dòng Quyết định này?')) {
                tr.remove();
                renumber();
            }
        }
    });
})();
JS
    );
endif; ?>
