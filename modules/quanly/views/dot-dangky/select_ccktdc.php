<?php
use yii\helpers\Html;
use yii\helpers\Url;
use kartik\grid\GridView;
use app\assets\LeafletAsset;

LeafletAsset::register($this);
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css');
$this->registerJsFile('https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js', ['depends' => [\app\assets\LeafletAsset::class]]);

$this->title = 'Bước 2: Chọn căn hộ/nền đất';
$this->params['breadcrumbs'][] = ['label' => 'Danh sách đợt đăng ký', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->ten, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = $this->title;

// Lấy danh sách CanHo/NenDat đã có để highlight bước này
$checkStep2 = \app\modules\quanly\models\DotNendat::find()->where(['dot_id' => $model->id])->exists() 
            || \app\modules\quanly\models\DotCanho::find()->where(['dot_id' => $model->id])->exists();
?>

<div class="dot-dangky-step3">
    <div class="row mb-4">
        <div class="col-12">
            <ul class="nav nav-pills nav-fill bg-white p-2 rounded shadow-sm">
                <li class="nav-item"><a class="nav-link" href="<?= Url::to(['update', 'id' => $model->id]) ?>">1. Nhập thông tin đợt</a></li>
                <li class="nav-item"><a class="nav-link active fw-bold" href="<?= Url::to(['select-ccktdc', 'id' => $model->id]) ?>">2. Chọn căn hộ/nền đất</a></li>
                <li class="nav-item"><a class="nav-link <?= ($checkStep2) ? '' : 'disabled' ?>" href="<?= ($checkStep2) ? Url::to(['select-hodan', 'id' => $model->id]) : 'javascript:void(0)' ?>">3. Nhập danh sách hộ dân</a></li>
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
            <h3 class="block-title">Danh sách Chung cư/Khu TĐC có quỹ trống</h3>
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
        
        <?= Html::beginForm(['save-select-ccktdc', 'id' => $model->id], 'post', ['id' => 'form-step3']) ?>
        <?= Html::hiddenInput('lat', $model->filter_lat, ['id' => 'save-lat']) ?>
        <?= Html::hiddenInput('lng', $model->filter_lng, ['id' => 'save-lng']) ?>
        <div class="p-3 border-bottom bg-body-light d-flex flex-wrap align-items-center gap-3">
            <div class="input-group" style="max-width: 380px;">
                <span class="input-group-text"><i class="fa fa-search"></i></span>
                <input type="text" id="building-search" class="form-control" placeholder="Tìm chung cư/khu TĐC theo tên hoặc địa chỉ…" autocomplete="off">
            </div>
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="show-all-toggle">
                <label class="form-check-label" for="show-all-toggle">Hiện tất cả (bỏ lọc theo vị trí)</label>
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
                            return "<strong>{$model['ten']}</strong> <span class='badge bg-secondary ms-1 badge-outside d-none'>Ngoài gợi ý</span><br><small class='text-muted'>{$model['diachi']}</small>";
                        }
                    ],
                    [
                        'attribute' => 'type',
                        'label' => 'Loại',
                        'width' => '100px',
                        'format' => 'raw',
                        'value' => function($model){
                            $class = $model['type'] == 'Chung cư' ? 'bg-info' : 'bg-warning';
                            return "<span class='badge $class text-dark'>{$model['type']}</span>";
                        }
                    ],
                    [
                        'attribute' => 'count_trong',
                        'label' => 'Số lượng trống',
                        'hAlign' => 'center',
                        'width' => '150px',
                        'format' => ['decimal', 0],
                        'contentOptions' => ['class' => 'fw-bold text-primary']
                    ],
                ],
            ]); ?>
        </div>

        <div class="block-content block-content-full bg-body-light d-flex justify-content-between">
            <a href="<?= Url::to(['update', 'id' => $model->id]) ?>" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Quay lại Bước 1</a>
            <div>
                <?= Html::submitButton("Lưu và Tiếp tục <i class='fa fa-arrow-right'></i>", ['class' => 'btn btn-primary', 'name' => 'submit_type', 'value' => 'continue']) ?>
                <?= Html::submitButton("Lưu và Hoàn tất <i class='fa fa-check'></i>", ['class' => 'btn btn-success ms-2', 'name' => 'submit_type', 'value' => 'complete']) ?>
            </div>
        </div>
        <?= Html::endForm() ?>
    </div>
</div>

<?php
$projectsJson = json_encode($allData);
$filterUrl = Url::to(['filter-algorithm']);
$theotuyenJs = $theotuyen ? 'true' : 'false';
$duanLatJs = $duanLat ? (float)$duanLat : 'null';
$duanLngJs = $duanLng ? (float)$duanLng : 'null';
$dotIdJs = $model->id;

$js = <<<JS
$(document).ready(function() {
    var projects = $projectsJson;
    var map = L.map('map-step3').setView([10.7769, 106.7009], 10);
    var currentMarker = null;
    var markers = [];

    var searchTerm = '';
    var showAll = false;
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
            } else if (showAll) {
                visible = true;
            } else if (mapFilterActive) {
                visible = filteredIds.indexOf(id) !== -1;
            } else {
                visible = true;
            }
            row.toggleClass('d-none', !visible);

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

    // if (markers.length > 0) map.fitBounds(bounds, {padding: [50, 50]});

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

    function updateTotalTrong() {
        var total = 0;
        var totalCanHo = 0;
        var totalNenDat = 0;
        $('.building-row .kv-row-checkbox:checked').each(function() {
            var row = $(this).closest('tr');
            var count = parseInt(row.attr('data-count')) || 0;
            var type = row.attr('data-type');
            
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

    $(document).on('change', '.kv-row-checkbox, .select-on-check-all', function() {
        applyRowVisibility();
        updateTotalTrong();
    });

    $('#building-search').on('input', function() {
        searchTerm = $(this).val();
        applyRowVisibility();
    });

    $('#show-all-toggle').on('change', function() {
        showAll = $(this).is(':checked');
        applyRowVisibility();
    });

    // Khôi phục marker nếu đã lưu
    var savedLat = parseFloat($('#save-lat').val());
    var savedLng = parseFloat($('#save-lng').val());

    if (!isNaN(savedLat) && !isNaN(savedLng)) {
        currentMarker = L.marker([savedLat, savedLng]).addTo(drawnItems);
        filterData(savedLat, savedLng);
    } else if (!$theotuyenJs && $duanLatJs !== null && $duanLngJs !== null) {
        // Tự động sử dụng tâm của dự án để lọc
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
</style>
