<?php

use yii\helpers\Html;
use yii\web\View;

/* @var $this yii\web\View */
/* @var $storageKey string */
/* @var $modelFormName string */
/* @var $defaultFields array */
/* @var $rangeFieldMap array  Map of paramName => parentFieldKey, e.g. ['nhucau_canho_from' => 'nhucau_canho'] */
/* @var $groups array  List of ['title' => string, 'icon' => string, 'color' => string, 'fields' => [['key' => ..., 'label' => ..., 'default' => bool]]] */

$rangeFieldMap = isset($rangeFieldMap) ? $rangeFieldMap : [];
?>

<!-- Modal Tùy chọn trường tìm kiếm (Nâng cao) -->
<div class="modal fade" id="searchFieldsModal" tabindex="-1" aria-labelledby="searchFieldsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary-dark text-white">
                <h5 class="modal-title" id="searchFieldsModalLabel">
                    <i class="fa fa-sliders-h me-2"></i> Tùy chọn trường tìm kiếm (Nâng cao)
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small mb-3">
                    <i class="fa fa-info-circle me-1"></i>
                    Tick chọn các trường bạn muốn hiển thị trên khung tìm kiếm. Lựa chọn của bạn sẽ được lưu tự động trên trình duyệt.
                </p>

                <div class="d-flex flex-wrap gap-2 mb-3 pb-2 border-bottom">
                    <button type="button" class="btn btn-sm btn-outline-primary" id="btn-select-all-fields">
                        <i class="fa fa-check-double me-1"></i> Chọn tất cả
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="btn-deselect-all-fields">
                        <i class="fa fa-minus-square me-1"></i> Bỏ chọn trường nâng cao
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-warning" id="btn-reset-default-fields">
                        <i class="fa fa-undo me-1"></i> Khôi phục mặc định
                    </button>
                </div>

                <?php foreach ($groups as $g): ?>
                    <div class="card mb-3 border">
                        <div class="card-header bg-light py-2">
                            <h6 class="mb-0 fw-bold <?= Html::encode($g['color'] ?? 'text-primary') ?>">
                                <i class="<?= Html::encode($g['icon'] ?? 'fa fa-list') ?> me-1"></i>
                                <?= Html::encode($g['title']) ?>
                            </h6>
                        </div>
                        <div class="card-body py-2">
                            <div class="row">
                                <?php foreach ($g['fields'] as $f):
                                    $key = $f['key'];
                                    $isDef = !empty($f['default']);
                                ?>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input search-field-chk"
                                                   type="checkbox"
                                                   id="chk_adv_<?= Html::encode($key) ?>"
                                                   data-field-key="<?= Html::encode($key) ?>"
                                                   data-default="<?= $isDef ? '1' : '0' ?>"
                                                   <?= $isDef ? 'checked' : '' ?>>
                                            <label class="form-check-label <?= $isDef ? 'fw-semibold' : '' ?>" for="chk_adv_<?= Html::encode($key) ?>">
                                                <?= Html::encode($f['label']) ?>
                                                <?php if ($isDef): ?>
                                                    <span class="badge bg-secondary ms-1">Mặc định</span>
                                                <?php endif; ?>
                                            </label>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Đóng</button>
                <button type="button" class="btn btn-primary btn-sm" id="btn-apply-search-fields">
                    <i class="fa fa-check me-1"></i> Áp dụng
                </button>
            </div>
        </div>
    </div>
</div>

<?php
$storageKeyJs = json_encode($storageKey);
$modelFormNameJs = json_encode($modelFormName);
$defaultFieldsJs = json_encode(array_values($defaultFields));
$rangeMapJs = json_encode($rangeFieldMap);

$js = <<<JS
(function() {
    var STORAGE_KEY = $storageKeyJs;
    var MODEL_PREFIX = $modelFormNameJs + '[';
    var DEFAULT_FIELDS = $defaultFieldsJs;
    var RANGE_MAP = $rangeMapJs;

    function getActiveFieldsFromParams() {
        var activeFields = [];
        var urlParams = new URLSearchParams(window.location.search);
        urlParams.forEach(function(value, key) {
            if (value !== null && value !== '' && key.indexOf(MODEL_PREFIX) === 0) {
                var fieldName = key.replace(MODEL_PREFIX, '').replace(/\](\[\])?$/, '');
                var mapped = RANGE_MAP[fieldName] || fieldName;
                if (activeFields.indexOf(mapped) === -1) {
                    activeFields.push(mapped);
                }
            }
        });
        return activeFields;
    }

    function loadSavedFields() {
        var saved = localStorage.getItem(STORAGE_KEY);
        var visibleFields = [];
        if (saved) {
            try {
                visibleFields = JSON.parse(saved);
            } catch (e) {
                visibleFields = [];
            }
        }
        if (!Array.isArray(visibleFields) || visibleFields.length === 0) {
            visibleFields = DEFAULT_FIELDS.slice();
        }
        var activeFromUrl = getActiveFieldsFromParams();
        activeFromUrl.forEach(function(f) {
            if (visibleFields.indexOf(f) === -1) {
                visibleFields.push(f);
            }
        });
        return visibleFields;
    }

    function applyFieldVisibility() {
        var visibleFields = loadSavedFields();

        $('.search-field-col').each(function() {
            var fieldKey = $(this).data('field-key');
            if (visibleFields.indexOf(fieldKey) !== -1) {
                $(this).removeClass('d-none');
            } else {
                $(this).addClass('d-none');
            }
        });

        $('.search-card-block').each(function() {
            var hasVisibleChild = $(this).find('.search-field-col:not(.d-none)').length > 0;
            $(this).toggleClass('d-none', !hasVisibleChild);
        });

        $('.search-field-chk').each(function() {
            var fieldKey = $(this).data('field-key');
            $(this).prop('checked', visibleFields.indexOf(fieldKey) !== -1);
        });
    }

    applyFieldVisibility();

    $(document).on('pjax:complete', function() {
        applyFieldVisibility();
    });

    $(document).on('click', '#btn-apply-search-fields', function() {
        var selectedFields = [];
        $('.search-field-chk:checked').each(function() {
            selectedFields.push($(this).data('field-key'));
        });
        localStorage.setItem(STORAGE_KEY, JSON.stringify(selectedFields));
        applyFieldVisibility();

        var modalEl = document.getElementById('searchFieldsModal');
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            var modal = bootstrap.Modal.getInstance(modalEl) || bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.hide();
        } else {
            $('#searchFieldsModal').modal('hide');
        }
    });

    $(document).on('click', '#btn-select-all-fields', function() {
        $('.search-field-chk').prop('checked', true);
    });

    $(document).on('click', '#btn-deselect-all-fields', function() {
        $('.search-field-chk:not([data-default="1"])').prop('checked', false);
    });

    $(document).on('click', '#btn-reset-default-fields', function() {
        $('.search-field-chk').each(function() {
            $(this).prop('checked', $(this).data('default') == 1);
        });
    });
})();
JS;
$this->registerJs($js, View::POS_READY);
?>
