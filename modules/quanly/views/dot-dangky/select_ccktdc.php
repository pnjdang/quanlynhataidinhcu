<?php
use yii\helpers\Html;
use yii\helpers\Url;
use kartik\grid\GridView;
use app\assets\LeafletAsset;

LeafletAsset::register($this);
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css');
$this->registerJsFile('https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js', ['depends' => [\app\assets\LeafletAsset::class]]);

$backUrl = method_exists($this->context, 'getBackListUrl') ? $this->context->getBackListUrl() : ['index'];
$backLabel = method_exists($this->context, 'getBackListLabel') ? $this->context->getBackListLabel() : 'Danh sách đợt đăng ký';
$ctxParams = method_exists($this->context, 'withContextParams') ? $this->context->withContextParams(['id' => $model->id]) : ['id' => $model->id];

$this->title = 'Bước 2: Chọn căn hộ/nền đất';
$this->params['breadcrumbs'][] = ['label' => $backLabel, 'url' => $backUrl];
$this->params['breadcrumbs'][] = ['label' => $model->ten, 'url' => array_merge(['view'], $ctxParams)];
$this->params['breadcrumbs'][] = $this->title;

// Lấy danh sách CanHo/NenDat đã có để highlight bước này
$checkStep2 = \app\modules\quanly\models\DotNendat::find()->where(['dot_id' => $model->id])->exists() 
            || \app\modules\quanly\models\DotCanho::find()->where(['dot_id' => $model->id])->exists();
?>

<div class="dot-dangky-step3">
    <div class="row mb-4">
        <div class="col-12">
            <ul class="nav nav-pills nav-fill bg-white p-2 rounded shadow-sm">
                <li class="nav-item"><a class="nav-link" href="<?= Url::to(array_merge(['update'], $ctxParams)) ?>">1. Nhập thông tin đợt</a></li>
                <li class="nav-item"><a class="nav-link active fw-bold" href="<?= Url::to(array_merge(['select-ccktdc'], $ctxParams)) ?>">2. Chọn căn hộ/nền đất</a></li>
                <li class="nav-item"><a class="nav-link <?= ($checkStep2) ? '' : 'disabled' ?>" href="<?= ($checkStep2) ? Url::to(array_merge(['select-boctham'], $ctxParams)) : 'javascript:void(0)' ?>">3. Bốc thăm &amp; Ban hành QĐ</a></li>
            </ul>
        </div>
    </div>

    <!-- Map Section -->
    <?php if ($theotuyen): ?>
        <div class="alert alert-info">
            <i class="fa fa-exclamation-circle"></i> <strong>Lưu ý:</strong> Vui lòng sử dụng công cụ đánh dấu điểm (Marker) trên bản đồ để chọn tâm tìm kiếm chung cư/khu TĐC.
        </div>
    <?php endif; ?>
    <div class="block block-themed mb-4">
        <div class="block-header bg-primary-dark">
            <h3 class="block-title"><i class="fa fa-map-marked-alt text-white-75 me-2"></i>Bản đồ lọc vị trí</h3>
        </div>
        <div class="block-content p-0">
            <div id="map-step3" style="width: 100%; height: 450px; border-bottom: 2px solid #ddd;"></div>
            <div id="filter-status" class="bg-body-light p-2 text-center d-none">
                <span class="badge bg-info fw-bold"><i class="fa fa-filter me-1"></i> Đang lọc: <span id="filtered-count">0</span> Chung cư/Khu TĐC</span>
            </div>
        </div>
    </div>

    <div class="block block-themed">
        <div class="block-header">
            <h3 class="block-title">
                Danh sách Chung cư/Khu TĐC có quỹ trống
                <?php if (!empty($isDuanDacBiet)): ?>
                    <span class="badge bg-danger ms-2"><i class="fa fa-star me-1"></i>Dự án đặc biệt</span>
                <?php endif; ?>
            </h3>
            <div class="block-options d-flex align-items-center">
                <div class="me-3 border-end pe-3">
                    <span><i class="fa fa-bullseye me-1"></i> Nhu cầu dự kiến:</span>
                    <span class="fw-bold text-info ms-1"><?= number_format($model->nhucau_canho ?: 0) ?></span> Căn hộ
                    <span class="fw-bold text-warning ms-2"><?= number_format($model->nhucau_nendat ?: 0) ?></span> Nền đất
                </div>
                <div>
                    <span class="badge bg-primary">Đã chọn: <span id="total-trong">0</span>/<?= number_format($model->nhucau_canho + $model->nhucau_nendat ?: 0) ?></span>
                    <span class="badge bg-info ms-2">Căn hộ: <span id="total-canho">0</span>/<?= number_format($model->nhucau_canho ?: 0) ?></span>
                    <span class="badge bg-warning ms-2 text-dark">Nền đất: <span id="total-nendat">0</span>/<?= number_format($model->nhucau_nendat ?: 0) ?></span>
                </div>
            </div>
        </div>

        <?php if (!empty($isDuanDacBiet)): ?>
            <div class="alert alert-warning py-2 px-3 m-3 mb-0 d-flex align-items-center">
                <i class="fa fa-star text-warning fs-5 me-2"></i>
                <div><strong>Dự án đặc biệt:</strong> Khi chuyển sang bước bốc thăm, các căn hộ và nền đất được chọn sẽ được <strong>ưu tiên duy nhất</strong> cho dự án này (cập nhật trạng thái <strong>Đặc biệt</strong>, tự động loại bỏ khỏi các đợt đăng ký khác và không hiển thị cho các đợt khác lựa chọn).</div>
            </div>
        <?php endif; ?>
        
        <?= Html::beginForm(array_merge(['save-select-ccktdc'], $ctxParams), 'post', ['id' => 'form-step3']) ?>
        <?= Html::hiddenInput('lat', $model->filter_lat, ['id' => 'save-lat']) ?>
        <?= Html::hiddenInput('lng', $model->filter_lng, ['id' => 'save-lng']) ?>
        <div class="p-3 border-bottom bg-body-light d-flex flex-wrap align-items-center gap-3">
            <div class="input-group" style="max-width: 380px;">
                <span class="input-group-text"><i class="fa fa-search"></i></span>
                <input type="text" id="building-search" class="form-control" placeholder="Tìm chung cư/khu TĐC theo tên hoặc địa chỉ…" autocomplete="off">
            </div>
            <small class="text-muted ms-auto"><i class="fa fa-info-circle me-1"></i>Gõ tên để chọn chung cư/khu TĐC ngoài phạm vi gợi ý.</small>
        </div>
        <div class="block-content p-0">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'id' => 'grid-buildings',
                'pjax' => false,
                'summary' => false,
                'rowOptions' => function($model) {
                    return [
                        'data-id' => $model['grid_id'],
                        'data-count' => $model['count_trong'],
                        'data-selected' => $model['count_selected'] ?? 0,
                        'data-mode' => $model['selection_mode'] ?? 'none',
                        'data-type' => $model['type'],
                        'data-search' => trim(($model['ten'] ?? '') . ' ' . ($model['diachi'] ?? '')),
                        'class' => 'building-row'
                    ];
                },
                'columns' => [
                    [
                        'class' => 'kartik\grid\CheckboxColumn',
                        'headerOptions' => ['class' => 'kartik-sheet-style'],
                        'checkboxOptions' => function ($model, $key, $index, $column) use ($selectedIds) {
                            return [
                                'value' => $model['grid_id'],
                                'checked' => in_array($model['grid_id'], $selectedIds),
                                'class' => 'kv-row-checkbox'
                            ];
                        }
                    ],
                    [
                        'attribute' => 'ten',
                        'label' => 'Tên Chung cư/Khu TĐC',
                        'format' => 'raw',
                        'value' => function($model) {
                            $badgeOutside = " <span class='badge bg-secondary ms-1 badge-outside d-none'>Ngoài gợi ý</span>";
                            $iconToggle = "<i class='fa fa-chevron-right me-2 text-primary toggle-icon' id='icon-{$model['grid_id']}'></i>";
                            $title = "<a href='javascript:void(0)' class='btn-toggle-units text-primary text-decoration-none fw-bold' data-id='{$model['grid_id']}' title='Click để xem danh sách chi tiết'>{$iconToggle}<strong>{$model['ten']}</strong></a>";
                            $hint = " <span class='badge bg-light text-primary border ms-2 cursor-pointer btn-hint-units' onclick=\"$(this).closest('td').find('.btn-toggle-units').click()\"><i class='fa fa-list me-1'></i>Xem chi tiết</span>";
                            $diachi = "<small class='text-muted d-block ps-4'>{$model['diachi']}</small>";
                            $hiddenMode = Html::hiddenInput("building_mode[{$model['grid_id']}]", $model['selection_mode'] ?? 'none', ['id' => "mode-{$model['grid_id']}", 'class' => 'building-mode-input']);
                            return $title . $badgeOutside . $hint . $diachi . $hiddenMode;
                        }
                    ],
                    [
                        'attribute' => 'type',
                        'label' => 'Loại',
                        'width' => '100px',
                        'format' => 'raw',
                        'value' => function($model){
                            $class = $model['type'] == 'Chung cư' ? 'bg-info text-white' : 'bg-warning text-dark';
                            return "<span class='badge $class'>{$model['type']}</span>";
                        }
                    ],
                    [
                        'attribute' => 'count_trong',
                        'label' => 'Số lượng',
                        'hAlign' => 'center',
                        'width' => '180px',
                        'format' => 'raw',
                        'value' => function($model) {
                            $total = (int)$model['count_trong'];
                            $selected = (int)($model['count_selected'] ?? 0);
                            $badgeSelected = "<div class='selected-badge-wrap mt-1'>
                                <span class='badge bg-success badge-selected-count " . ($selected > 0 ? '' : 'd-none') . "'>
                                    Đã chọn: <span class='sel-num'>{$selected}</span>/{$total}
                                </span>
                            </div>";
                            return "<div class='unit-count-display'>
                                        <span class='badge bg-light text-dark border'>Tổng trống: <strong class='text-primary'>{$total}</strong></span>
                                        {$badgeSelected}
                                    </div>";
                        }
                    ],
                ],
            ]); ?>
        </div>

        <div class="dot-sticky-spacer"></div>
        <div class="dot-sticky-action-bar">
            <div class="content py-0">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <a href="<?= Url::to(array_merge(['update'], $ctxParams)) ?>" class="btn btn-secondary">
                        <i class="fa fa-arrow-left me-1"></i> Quay lại Bước 1
                    </a>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <?= Html::submitButton("<i class='fa fa-save me-1'></i>Lưu và thoát", ['class' => 'btn btn-primary', 'name' => 'submit_type', 'value' => 'exit']) ?>
                        <?= Html::submitButton("Tiếp tục bước 3 <i class='fa fa-arrow-right ms-1'></i>", ['class' => 'btn btn-success', 'name' => 'submit_type', 'value' => 'continue']) ?>
                    </div>
                </div>
            </div>
        </div>
        <?= Html::endForm() ?>
    </div>
</div>

<!-- Modal chi tiết các dự án / đợt đăng ký đang chọn trùng căn hộ / nền đất -->
<div class="modal fade" id="modal-unit-duplicates" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-warning bg-opacity-25">
                <h5 class="modal-title fw-bold text-dark">
                    <i class="fa fa-exclamation-triangle text-warning me-2"></i>
                    Danh sách dự án / đợt đăng ký đã chọn trước — <span id="dup-modal-unit-code" class="text-primary"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-light border border-start border-4 border-warning py-2 px-3 small mb-3">
                    <i class="fa fa-info-circle text-warning me-1"></i>
                    Các dự án và đợt đăng ký bên dưới hiện <strong>đang hoạt động</strong> và đã đưa <span id="dup-modal-unit-type">căn hộ/nền đất</span> này vào danh sách chọn (ngoài đợt hiện tại). Vui lòng cân nhắc trước khi chọn trùng.
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" style="width: 50px;">STT</th>
                                <th style="width: 190px;">Phường / Xã</th>
                                <th>Dự án ĐTC</th>
                                <th style="width: 220px;">Đợt đăng ký</th>
                                <th class="text-center" style="width: 115px;">Thời hạn đợt</th>
                                <th class="text-center" style="width: 115px;">Ngày chọn</th>
                            </tr>
                        </thead>
                        <tbody id="dup-modal-tbody"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer bg-light py-2">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>

<?php
$projectsJson = json_encode($allData);
$filterUrl = Url::to(['filter-algorithm']);
$getUnitsUrl = Url::to(['get-units']);
$theotuyenJs = $theotuyen ? 'true' : 'false';
$duanLatJs = $duanLat ? (float)$duanLat : 'null';
$duanLngJs = $duanLng ? (float)$duanLng : 'null';
$dotIdJs = $model->id;

$js = <<<JS
$(document).ready(function() {
    var projects = $projectsJson;
    var getUnitsUrl = '$getUnitsUrl';
    var dotId = $dotIdJs;
    var map = L.map('map-step3').setView([10.7769, 106.7009], 10);
    var currentMarker = null;
    var markers = [];

    var searchTerm = '';
    var mapFilterActive = false;
    var filteredIds = [];

    function normalize(s) {
        return (s || '').toString().toLowerCase()
            .normalize('NFD').replace(/[̀-ͯ]/g, '')
            .replace(/đ/g, 'd');
    }

    function applyRowVisibility() {
        var q = normalize(searchTerm);
        $('.building-row').each(function() {
            var row = $(this);
            var id = row.attr('data-id');
            var isChecked = row.find('.kv-row-checkbox').is(':checked');
            var visible;
            if (isChecked) {
                visible = true;
            } else if (q !== '') {
                visible = normalize(row.attr('data-search')).indexOf(q) !== -1;
            } else if (mapFilterActive) {
                visible = filteredIds.indexOf(id) !== -1;
            } else {
                visible = true;
            }
            row.toggleClass('d-none', !visible);

            var subRow = $('#units-subrow-' + id);
            if (subRow.length) {
                if (!visible) {
                    subRow.addClass('d-none');
                } else if (subRow.data('expanded')) {
                    subRow.removeClass('d-none');
                }
            }

            var outside = isChecked && mapFilterActive && filteredIds.indexOf(id) === -1;
            row.toggleClass('row-outside-suggest', outside);
            row.find('.badge-outside').toggleClass('d-none', !outside);
        });
    }

    L.tileLayer('https://bando.tphcm.gov.vn/service/gisp/tile/HCMGIS/{z}/{x}/{y}', {
        attribution: 'Bản đồ TP.HCM',
        maxZoom: 20
    }).addTo(map);

    // Thêm marker cho các building
    var bounds = L.latLngBounds();
    projects.forEach(function(p) {
        if (p.lat && p.long) {
            var color = p.type == 'Chung cư' ? '#17a2b8' : '#ffc107';
            var marker = L.circleMarker([p.lat, p.long], {
                radius: 8,
                fillColor: color,
                color: "#fff",
                weight: 2,
                opacity: 1,
                fillOpacity: 0.8
            }).addTo(map);

            marker.bindPopup('<b>' + p.type + ': ' + p.ten + '</b><br>' + p.diachi + '<br><b>Trống: ' + p.count_trong + '</b>');
            markers.push({id: p.grid_id, marker: marker, originalColor: color});
            bounds.extend([p.lat, p.long]);
        }
    });

    // Cấu hình drawing
    var drawnItems = new L.FeatureGroup();
    map.addLayer(drawnItems);

    var drawControl = new L.Control.Draw({
        draw: {
            polyline: false,
            polygon: false,
            rectangle: false,
            marker: $theotuyenJs ? true : false,
            circlemarker: false,
            circle: false
        },
        edit: {
            featureGroup: drawnItems,
            remove: true
        }
    });
    
    if ($theotuyenJs) {
        map.addControl(drawControl);
    }

    // Xử lý khi vẽ xong
    map.on('draw:created', function (e) {
        drawnItems.clearLayers();
        var layer = e.layer;
        drawnItems.addLayer(layer);
        currentMarker = layer;
        
        var center = layer.getLatLng();
        
        $('#save-lat').val(center.lat);
        $('#save-lng').val(center.lng);
        filterData(center.lat, center.lng);
    });

    map.on('draw:edited', function (e) {
        var layers = e.layers;
        layers.eachLayer(function (layer) {
            currentMarker = layer;
            var center = layer.getLatLng();
            $('#save-lat').val(center.lat);
            $('#save-lng').val(center.lng);
            filterData(center.lat, center.lng);
        });
    });

    map.on('draw:deleted', function (e) {
        resetFilter();
    });

    function filterData(lat, lng) {
        $.ajax({
            url: '$filterUrl',
            type: 'POST',
            data: {
                lat: lat,
                lng: lng,
                dot_id: $dotIdJs,
                _csrf: yii.getCsrfToken()
            },
            success: function(response) {
                if (response.success) {
                    var ids = response.ids;
                    filteredIds = ids;
                    mapFilterActive = true;
                    applyRowVisibility();

                    // Highlight marker trên bản đồ
                    var fitBounds = L.latLngBounds();
                    var hasFiltered = false;

                    markers.forEach(function(m) {
                        if (ids.includes(m.id)) {
                            m.marker.setStyle({opacity: 1, fillOpacity: 0.9, weight: 3, color: '#dc3545', fillColor: m.originalColor});
                            m.marker.setRadius(10);
                            m.marker.bringToFront();
                            fitBounds.extend(m.marker.getLatLng());
                            hasFiltered = true;
                        } else {
                            m.marker.setStyle({opacity: 1, fillOpacity: 0.8, weight: 2, color: '#fff', fillColor: m.originalColor});
                            m.marker.setRadius(8);
                        }
                    });

                    if (currentMarker) fitBounds.extend(currentMarker.getLatLng());
                    if (hasFiltered || currentMarker) map.fitBounds(fitBounds, {padding: [50, 50]});

                    $('#filter-status').removeClass('d-none');
                    $('#filtered-count').text(ids.length);
                    updateTotalTrong();
                } else {
                    alert('Lỗi khi lọc: ' + response.message);
                }
            }
        });
    }

    function resetFilter() {
        drawnItems.clearLayers();
        currentMarker = null;
        mapFilterActive = false;
        filteredIds = [];
        applyRowVisibility();
        $('#filter-status').addClass('d-none');
        $('#save-lat, #save-lng').val('');

        // Khôi phục marker trên bản đồ
        markers.forEach(function(m) {
            m.marker.setStyle({opacity: 1, fillOpacity: 0.8, weight: 2, color: '#fff', fillColor: m.originalColor});
            m.marker.setRadius(8);
        });

        updateTotalTrong();
    }

    // Toggle hiển thị sub-row chi tiết căn hộ / nền đất
    $(document).on('click', '.btn-toggle-units', function(e) {
        e.preventDefault();
        var btn = $(this);
        var gridId = btn.attr('data-id');
        var parentRow = btn.closest('tr.building-row');
        var toggleIcon = btn.find('.toggle-icon');
        var subRow = $('#units-subrow-' + gridId);

        if (subRow.length) {
            var isHidden = subRow.hasClass('d-none');
            subRow.toggleClass('d-none');
            subRow.data('expanded', isHidden);
            if (isHidden) {
                toggleIcon.removeClass('fa-chevron-right').addClass('fa-chevron-down');
            } else {
                toggleIcon.removeClass('fa-chevron-down').addClass('fa-chevron-right');
            }
        } else {
            toggleIcon.removeClass('fa-chevron-right').addClass('fa-spinner fa-spin');
            var colspan = parentRow.find('td').length;
            var placeholderRow = $('<tr class="units-subrow" id="units-subrow-' + gridId + '" data-parent-id="' + gridId + '"><td colspan="' + colspan + '" class="p-3 bg-body-light text-center text-muted"><i class="fa fa-spinner fa-spin me-2"></i>Đang tải danh sách chi tiết...</td></tr>');
            placeholderRow.data('expanded', true);
            parentRow.after(placeholderRow);

            $.ajax({
                url: getUnitsUrl,
                type: 'GET',
                data: {
                    grid_id: gridId,
                    dot_id: dotId
                },
                success: function(res) {
                    toggleIcon.removeClass('fa-spinner fa-spin').addClass('fa-chevron-down');
                    if (res.success) {
                        renderUnitsSubtable(gridId, parentRow, placeholderRow, res);
                    } else {
                        placeholderRow.find('td').html('<div class="alert alert-danger mb-0 p-2"><i class="fa fa-exclamation-triangle me-1"></i> ' + (res.message || 'Lỗi khi tải dữ liệu') + '</div>');
                    }
                },
                error: function() {
                    toggleIcon.removeClass('fa-spinner fa-spin').addClass('fa-chevron-right');
                    placeholderRow.find('td').html('<div class="alert alert-danger mb-0 p-2"><i class="fa fa-exclamation-triangle me-1"></i> Không thể kết nối đến máy chủ.</div>');
                }
            });
        }
    });

    var unitsDupCache = {};

    function escapeHtml(str) {
        return String(str == null ? '' : str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function renderUnitsSubtable(gridId, parentRow, subRow, res) {
        var type = res.type;
        var typeLabel = res.type_label;
        var units = res.units || [];
        var parentChecked = parentRow.find('.kv-row-checkbox').is(':checked');
        var parentMode = parentRow.attr('data-mode') || 'none';

        var inputName = (type === 'cc' ? 'canho_ids' : 'nendat_ids') + '[' + gridId + '][]';

        var countClean = 0;
        var countDup = 0;
        units.forEach(function(u) {
            var dupCnt = parseInt(u.other_dots_count || 0, 10);
            if (dupCnt > 0) countDup++; else countClean++;
            unitsDupCache[gridId + ':' + u.id] = {
                code: u.code,
                typeLabel: typeLabel,
                other_dots: u.other_dots || []
            };
        });

        var html = '<div class="units-container p-3 border-start border-4 border-primary rounded bg-white shadow-sm m-2">';
        html += '  <div class="d-flex align-items-center justify-content-between mb-2 pb-2 border-bottom flex-wrap gap-2">';
        html += '    <div>';
        html += '      <strong class="text-primary fs-sm"><i class="fa fa-list me-1"></i> Danh sách ' + escapeHtml(typeLabel) + ' (' + units.length + ')</strong>';
        html += '      <small class="text-muted ms-2"><i class="fa fa-info-circle me-1"></i>Tick chọn các ' + escapeHtml(typeLabel) + ' muốn đưa vào đợt đăng ký</small>';
        html += '    </div>';
        html += '    <div class="d-flex align-items-center flex-wrap gap-2">';
        html += '      <div class="btn-group btn-group-sm" role="group" aria-label="Lọc trùng">';
        html += '        <button type="button" class="btn btn-outline-secondary active btn-filter-dup py-1 px-2 fs-xs" data-id="' + gridId + '" data-filter="all">Tất cả (' + units.length + ')</button>';
        html += '        <button type="button" class="btn btn-outline-success btn-filter-dup py-1 px-2 fs-xs" data-id="' + gridId + '" data-filter="clean">Chưa trùng (' + countClean + ')</button>';
        html += '        <button type="button" class="btn btn-outline-warning btn-filter-dup py-1 px-2 fs-xs" data-id="' + gridId + '" data-filter="dup">Đã trùng (' + countDup + ')</button>';
        html += '      </div>';
        html += '      <div>';
        html += '        <button type="button" class="btn btn-sm btn-outline-primary btn-select-all-units me-1 py-1 px-2 fs-xs" data-id="' + gridId + '" title="Chọn tất cả các dòng đang hiển thị"><i class="fa fa-check-square me-1"></i>Chọn tất cả</button>';
        html += '        <button type="button" class="btn btn-sm btn-outline-secondary btn-deselect-all-units py-1 px-2 fs-xs" data-id="' + gridId + '" title="Bỏ chọn các dòng đang hiển thị"><i class="fa fa-square me-1"></i>Bỏ chọn</button>';
        html += '      </div>';
        html += '    </div>';
        html += '  </div>';

        html += '  <div class="table-responsive" style="max-height: 380px; overflow-y: auto;">';
        html += '    <table class="table table-sm table-hover table-bordered mb-0 align-middle fs-sm">';
        html += '      <thead class="table-light sticky-top">';
        html += '        <tr>';
        html += '          <th style="width: 40px;" class="text-center"><input type="checkbox" class="form-check-input check-all-units-header" data-id="' + gridId + '"></th>';
        html += '          <th>Số hiệu / Mã</th>';
        html += '          <th>Vị trí / Phân bổ</th>';
        html += '          <th class="text-center">Diện tích</th>';
        html += '          <th class="text-center">Tình trạng</th>';
        html += '          <th class="text-center" style="width: 175px;">Đã chọn ở đợt khác</th>';
        html += '          <th class="text-end">Giá trị</th>';
        html += '        </tr>';
        html += '      </thead>';
        html += '      <tbody>';

        var checkedInSub = 0;
        units.forEach(function(u) {
            var isChecked = false;
            if (parentChecked) {
                if (parentMode === 'all') {
                    isChecked = true;
                } else if (parentMode === 'custom') {
                    isChecked = !!u.is_selected;
                }
            }
            if (isChecked) checkedInSub++;

            var dupCnt = parseInt(u.other_dots_count || 0, 10);
            var dupCell = '';
            if (dupCnt <= 0) {
                dupCell = '<span class="badge bg-success-light text-success border border-success-subtle"><i class="fa fa-check-circle me-1"></i>Chưa trùng</span>';
            } else {
                var btnCls = dupCnt === 1 ? 'btn-warning text-dark' : 'btn-danger text-white';
                var cacheKey = gridId + ':' + u.id;
                dupCell = '<button type="button" class="btn btn-sm ' + btnCls + ' py-0 px-2 fs-xs fw-semibold btn-view-unit-dups" data-cache-key="' + escapeHtml(cacheKey) + '" title="Bấm để xem danh sách dự án/đợt đang chọn trùng">'
                        + '<i class="fa fa-exclamation-triangle me-1"></i>Trùng ' + dupCnt + ' đợt</button>';
                if (dupCnt === 1 && u.other_dots && u.other_dots[0] && u.other_dots[0].phuongxa_ten) {
                    dupCell += '<small class="d-block text-muted text-truncate mt-1" style="max-width: 165px;" title="' + escapeHtml(u.other_dots[0].phuongxa_ten) + '">' + escapeHtml(u.other_dots[0].phuongxa_ten) + '</small>';
                }
            }

            html += '<tr class="unit-item-row" data-dup="' + (dupCnt > 0 ? '1' : '0') + '">';
            html += '  <td class="text-center"><input type="checkbox" class="form-check-input unit-checkbox" name="' + inputName + '" value="' + u.id + '" data-grid-id="' + gridId + '" data-type="' + type + '" ' + (isChecked ? 'checked' : '') + '></td>';
            html += '  <td><strong class="text-primary">' + escapeHtml(u.code) + '</strong></td>';
            html += '  <td><small class="text-muted">' + escapeHtml(u.sub_info) + '</small></td>';
            html += '  <td class="text-center">' + escapeHtml(u.dientich) + '</td>';
            html += '  <td class="text-center"><span class="badge bg-secondary">' + escapeHtml(u.tinhtrang) + '</span></td>';
            html += '  <td class="text-center">' + dupCell + '</td>';
            html += '  <td class="text-end text-success fw-semibold">' + escapeHtml(u.gia) + '</td>';
            html += '</tr>';
        });

        html += '      </tbody>';
        html += '    </table>';
        html += '  </div>';
        html += '</div>';

        subRow.find('td').html(html);

        subRow.find('.check-all-units-header').prop('checked', units.length > 0 && checkedInSub === units.length);
        subRow.find('.check-all-units-header').prop('indeterminate', checkedInSub > 0 && checkedInSub < units.length);
    }

    // Lọc nhanh Chưa trùng / Đã trùng ngay trong bảng con
    $(document).on('click', '.btn-filter-dup', function() {
        var btn = $(this);
        var gridId = btn.attr('data-id');
        var filter = btn.attr('data-filter');
        btn.closest('.btn-group').find('.btn-filter-dup').removeClass('active');
        btn.addClass('active');

        var subRow = $('#units-subrow-' + gridId);
        subRow.find('tr.unit-item-row').each(function() {
            var isDup = $(this).attr('data-dup') === '1';
            var show = (filter === 'all') || (filter === 'clean' && !isDup) || (filter === 'dup' && isDup);
            $(this).toggleClass('d-none', !show);
        });
    });

    // Mở Modal chi tiết các dự án / đợt đang chọn trùng
    $(document).on('click', '.btn-view-unit-dups', function() {
        var key = $(this).attr('data-cache-key');
        var info = unitsDupCache[key];
        if (!info) return;

        $('#dup-modal-unit-code').text(info.code || '');
        $('#dup-modal-unit-type').text(info.typeLabel || 'căn hộ/nền đất');

        var rowsHtml = '';
        var list = info.other_dots || [];
        if (list.length === 0) {
            rowsHtml = '<tr><td colspan="6" class="text-center text-muted py-3">Không có dự án/đợt nào khác đang chọn.</td></tr>';
        } else {
            list.forEach(function(item, idx) {
                var specialBadge = item.duan_dacbiet ? ' <span class="badge bg-danger ms-1">Đặc biệt</span>' : '';
                var maText = item.duan_ma ? '<div class="small text-muted">Mã: ' + escapeHtml(item.duan_ma) + '</div>' : '';
                rowsHtml += '<tr>'
                    + '<td class="text-center fw-semibold">' + (idx + 1) + '</td>'
                    + '<td><span class="badge bg-info text-white">' + escapeHtml(item.phuongxa_ten) + '</span></td>'
                    + '<td><a href="' + escapeHtml(item.duan_url) + '" target="_blank" class="fw-semibold text-primary text-decoration-none">' + escapeHtml(item.duan_ten) + ' <i class="fa fa-external-link-alt small text-muted ms-1"></i></a>' + specialBadge + maText + '</td>'
                    + '<td><a href="' + escapeHtml(item.dot_url) + '" target="_blank" class="text-dark text-decoration-none">' + escapeHtml(item.dot_ten) + ' <i class="fa fa-external-link-alt small text-muted ms-1"></i></a></td>'
                    + '<td class="text-center">' + escapeHtml(item.dot_thoihan) + '</td>'
                    + '<td class="text-center text-muted">' + escapeHtml(item.selected_at) + '</td>'
                    + '</tr>';
            });
        }
        $('#dup-modal-tbody').html(rowsHtml);

        var modalEl = document.getElementById('modal-unit-duplicates');
        var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        modal.show();
    });

    // Đồng bộ trạng thái khi checkbox con thay đổi
    function syncUnitState(gridId) {
        var parentRow = $('tr.building-row[data-id="' + gridId + '"]');
        var subRow = $('#units-subrow-' + gridId);
        var totalUnits = subRow.find('.unit-checkbox').length;
        var checkedUnits = subRow.find('.unit-checkbox:checked').length;
        var parentCheckbox = parentRow.find('.kv-row-checkbox');
        var modeInput = $('#mode-' + gridId);

        subRow.find('.check-all-units-header').prop('checked', totalUnits > 0 && checkedUnits === totalUnits);
        subRow.find('.check-all-units-header').prop('indeterminate', checkedUnits > 0 && checkedUnits < totalUnits);

        parentRow.attr('data-selected', checkedUnits);

        if (checkedUnits === 0) {
            parentRow.attr('data-mode', 'none');
            modeInput.val('none');
            parentCheckbox.prop('checked', false);
            parentRow.find('.badge-selected-count').addClass('d-none');
        } else if (checkedUnits === totalUnits) {
            parentRow.attr('data-mode', 'all');
            modeInput.val('all');
            parentCheckbox.prop('checked', true);
            parentRow.find('.badge-selected-count').removeClass('d-none');
            parentRow.find('.badge-selected-count .sel-num').text(checkedUnits);
        } else {
            parentRow.attr('data-mode', 'custom');
            modeInput.val('custom');
            parentCheckbox.prop('checked', true);
            parentRow.find('.badge-selected-count').removeClass('d-none');
            parentRow.find('.badge-selected-count .sel-num').text(checkedUnits);
        }

        applyRowVisibility();
        updateTotalTrong();
    }

    $(document).on('change', '.unit-checkbox', function() {
        var gridId = $(this).attr('data-grid-id');
        syncUnitState(gridId);
    });

    $(document).on('change', '.check-all-units-header', function() {
        var gridId = $(this).attr('data-id');
        var isChecked = $(this).is(':checked');
        $('#units-subrow-' + gridId + ' tr.unit-item-row:not(.d-none) .unit-checkbox').prop('checked', isChecked);
        syncUnitState(gridId);
    });

    $(document).on('click', '.btn-select-all-units', function() {
        var gridId = $(this).attr('data-id');
        $('#units-subrow-' + gridId + ' tr.unit-item-row:not(.d-none) .unit-checkbox').prop('checked', true);
        syncUnitState(gridId);
    });

    $(document).on('click', '.btn-deselect-all-units', function() {
        var gridId = $(this).attr('data-id');
        $('#units-subrow-' + gridId + ' tr.unit-item-row:not(.d-none) .unit-checkbox').prop('checked', false);
        syncUnitState(gridId);
    });

    // Thay đổi checkbox cha (Chung cư/Khu TĐC)
    $(document).on('change', '.kv-row-checkbox', function() {
        var row = $(this).closest('tr.building-row');
        var gridId = row.attr('data-id');
        var isChecked = $(this).is(':checked');
        var totalCount = parseInt(row.attr('data-count')) || 0;
        var subRow = $('#units-subrow-' + gridId);
        var modeInput = $('#mode-' + gridId);

        if (isChecked) {
            row.attr('data-mode', 'all');
            row.attr('data-selected', totalCount);
            modeInput.val('all');
            row.find('.badge-selected-count').removeClass('d-none');
            row.find('.badge-selected-count .sel-num').text(totalCount);
            if (subRow.length) {
                subRow.find('.unit-checkbox').prop('checked', true);
                subRow.find('.check-all-units-header').prop('checked', true).prop('indeterminate', false);
            }
        } else {
            row.attr('data-mode', 'none');
            row.attr('data-selected', 0);
            modeInput.val('none');
            row.find('.badge-selected-count').addClass('d-none');
            if (subRow.length) {
                subRow.find('.unit-checkbox').prop('checked', false);
                subRow.find('.check-all-units-header').prop('checked', false).prop('indeterminate', false);
            }
        }

        applyRowVisibility();
        updateTotalTrong();
    });

    // Chọn tất cả ở header bảng chính
    $(document).on('change', '.select-on-check-all, .kv-all-select, thead input[name="selection_all"]', function() {
        var isChecked = $(this).is(':checked');
        $('.building-row').each(function() {
            var row = $(this);
            var gridId = row.attr('data-id');
            var totalCount = parseInt(row.attr('data-count')) || 0;
            var subRow = $('#units-subrow-' + gridId);
            var modeInput = $('#mode-' + gridId);

            if (isChecked) {
                row.attr('data-mode', 'all');
                row.attr('data-selected', totalCount);
                modeInput.val('all');
                row.find('.badge-selected-count').removeClass('d-none');
                row.find('.badge-selected-count .sel-num').text(totalCount);
                if (subRow.length) {
                    subRow.find('.unit-checkbox').prop('checked', true);
                    subRow.find('.check-all-units-header').prop('checked', true).prop('indeterminate', false);
                }
            } else {
                row.attr('data-mode', 'none');
                row.attr('data-selected', 0);
                modeInput.val('none');
                row.find('.badge-selected-count').addClass('d-none');
                if (subRow.length) {
                    subRow.find('.unit-checkbox').prop('checked', false);
                    subRow.find('.check-all-units-header').prop('checked', false).prop('indeterminate', false);
                }
            }
        });
        applyRowVisibility();
        updateTotalTrong();
    });

    function updateTotalTrong() {
        var total = 0;
        var totalCanHo = 0;
        var totalNenDat = 0;
        $('.building-row').each(function() {
            var row = $(this);
            var isChecked = row.find('.kv-row-checkbox').is(':checked');
            if (!isChecked) return;

            var mode = row.attr('data-mode') || 'none';
            var type = row.attr('data-type');
            var totalCount = parseInt(row.attr('data-count')) || 0;
            var selectedCount = parseInt(row.attr('data-selected')) || 0;

            var count = 0;
            if (mode === 'custom') {
                count = selectedCount;
            } else {
                count = totalCount;
            }

            total += count;
            if (type == 'Chung cư') {
                totalCanHo += count;
            } else {
                totalNenDat += count;
            }
        });
        $('#total-trong').text(new Intl.NumberFormat().format(total));
        $('#total-canho').text(new Intl.NumberFormat().format(totalCanHo));
        $('#total-nendat').text(new Intl.NumberFormat().format(totalNenDat));
    }

    $('#building-search').on('input', function() {
        searchTerm = $(this).val();
        applyRowVisibility();
    });

    // Khôi phục marker nếu đã lưu
    var savedLat = parseFloat($('#save-lat').val());
    var savedLng = parseFloat($('#save-lng').val());

    if (!isNaN(savedLat) && !isNaN(savedLng)) {
        currentMarker = L.marker([savedLat, savedLng]).addTo(drawnItems);
        filterData(savedLat, savedLng);
    } else if (!$theotuyenJs && $duanLatJs !== null && $duanLngJs !== null) {
        currentMarker = L.marker([$duanLatJs, $duanLngJs]).addTo(drawnItems);
        $('#save-lat').val($duanLatJs);
        $('#save-lng').val($duanLngJs);
        filterData($duanLatJs, $duanLngJs);
    }

    // Khởi tạo ban đầu
    applyRowVisibility();
    updateTotalTrong();
    setTimeout(function(){ map.invalidateSize(); }, 300);
});
JS;
$this->registerJs($js);
?>
<style>
    .building-row.d-none { display: none !important; }
    #map-step3 { background: #f8f9fa; }
    .nav-pills .disabled { opacity: 0.6; cursor: not-allowed; }
    .row-outside-suggest td:first-child { box-shadow: inset 4px 0 0 #6c757d; }
    .cursor-pointer { cursor: pointer; }
    .units-subrow > td { background-color: #fcfcfd !important; }
    .units-container { background: #fff; }
    .sticky-top { top: 0; z-index: 10; }
    .dot-sticky-action-bar {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        z-index: 1030;
        background: rgba(255, 255, 255, 0.96);
        backdrop-filter: blur(8px);
        border-top: 1px solid #dee2e6;
        box-shadow: 0 -4px 16px rgba(15, 23, 42, 0.08);
        padding: 0.75rem 0;
    }
    .dot-sticky-spacer {
        height: 76px;
    }
</style>
