<?php
use yii\helpers\Html;
use yii\helpers\Url;
use kartik\grid\GridView;
use app\assets\LeafletAsset;

LeafletAsset::register($this);
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css');
$this->registerJsFile('https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js', ['depends' => [\app\assets\LeafletAsset::class]]);

$this->title = 'Bước 3: Chọn Chung cư/Khu TĐC';
$this->params['breadcrumbs'][] = ['label' => 'Danh sách đợt đăng ký', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->ten, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = $this->title;

// Lấy danh sách CanHo/NenDat đã có để highlight bước này
$checkStep2 = \app\modules\quanly\models\DotHodan::find()->where(['dot_id' => $model->id])->exists();
$checkStep3 = \app\modules\quanly\models\DotNendat::find()->where(['dot_id' => $model->id])->exists() 
            || \app\modules\quanly\models\DotCanho::find()->where(['dot_id' => $model->id])->exists();
?>

<div class="dot-dangky-step3">
    <div class="row mb-4">
        <div class="col-12">
            <ul class="nav nav-pills nav-fill bg-white p-2 rounded shadow-sm">
                <li class="nav-item"><a class="nav-link" href="<?= Url::to(['update', 'id' => $model->id]) ?>">1. Nhập thông tin đợt</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= Url::to(['step2', 'id' => $model->id]) ?>">2. Nhập danh sách hộ dân</a></li>
                <li class="nav-item"><a class="nav-link active fw-bold <?= ($checkStep2) ? '' : 'disabled' ?>" href="<?= ($checkStep2) ? Url::to(['step3', 'id' => $model->id]) : 'javascript:void(0)' ?>">3. Chọn căn hộ/nền đất</a></li>
                <li class="nav-item"><a class="nav-link <?= ($checkStep3) ? '' : 'disabled' ?>" href="<?= ($checkStep3) ? Url::to(['step4', 'id' => $model->id]) : 'javascript:void(0)' ?>">4. Tạo Mã định danh</a></li>
            </ul>
        </div>
    </div>

    <!-- Map Section -->
    <div class="block block-themed mb-4">
        <div class="block-header bg-primary-dark">
            <h3 class="block-title"><i class="fa fa-map-marked-alt text-white-75 me-2"></i>Bản đồ lọc vị trí</h3>
            <div class="block-options">
                <div class="input-group input-group-sm" style="width: 250px;">
                    <span class="input-group-text bg-light">Bán kính (m):</span>
                    <input type="number" id="radius-input" class="form-control" placeholder="Bán kính..." value="1000">
                    <button class="btn btn-alt-secondary" type="button" id="btn-clear-filter" title="Xóa lọc">
                        <i class="fa fa-times text-danger"></i>
                    </button>
                </div>
            </div>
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
             <div class="block-options">
                 <span class="badge bg-primary">Tổng số trống: <span id="total-trong">0</span></span>
                 <span class="badge bg-info ms-2">Căn hộ: <span id="total-canho">0</span></span>
                 <span class="badge bg-warning ms-2">Nền đất: <span id="total-nendat">0</span></span>
             </div>
        </div>
        
        <?= Html::beginForm(['save-step3', 'id' => $model->id], 'post', ['id' => 'form-step3']) ?>
        <?= Html::hiddenInput('lat', $model->filter_lat, ['id' => 'save-lat']) ?>
        <?= Html::hiddenInput('lng', $model->filter_lng, ['id' => 'save-lng']) ?>
        <?= Html::hiddenInput('radius', $model->filter_radius, ['id' => 'save-radius']) ?>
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
                            return "<strong>{$model['ten']}</strong><br><small class='text-muted'>{$model['diachi']}</small>";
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
            <a href="<?= Url::to(['step2', 'id' => $model->id]) ?>" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Quay lại Bước 2</a>
            <?= Html::submitButton("Lưu và Tiếp tục <i class='fa fa-arrow-right'></i>", ['class' => 'btn btn-primary']) ?>
        </div>
        <?= Html::endForm() ?>
    </div>
</div>

<?php
$projectsJson = json_encode($allData);
$filterUrl = Url::to(['filter-by-circle']);

$js = <<<JS
$(document).ready(function() {
    var projects = $projectsJson;
    var map = L.map('map-step3').setView([10.7769, 106.7009], 12);
    var currentCircle = null;
    var markers = [];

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
            markers.push({id: p.grid_id, marker: marker});
            bounds.extend([p.lat, p.long]);
        }
    });

    if (markers.length > 0) map.fitBounds(bounds, {padding: [50, 50]});

    // Cấu hình drawing
    var drawnItems = new L.FeatureGroup();
    map.addLayer(drawnItems);

    var drawControl = new L.Control.Draw({
        draw: {
            polyline: false,
            polygon: false,
            rectangle: false,
            marker: false,
            circlemarker: false,
            circle: {
                metric: true,
                feet: false
            }
        },
        edit: {
            featureGroup: drawnItems,
            remove: true
        }
    });
    map.addControl(drawControl);

    // Xử lý khi vẽ xong
    map.on('draw:created', function (e) {
        drawnItems.clearLayers();
        var layer = e.layer;
        drawnItems.addLayer(layer);
        currentCircle = layer;
        
        var center = layer.getLatLng();
        var radius = layer.getRadius();
        
        $('#radius-input').val(Math.round(radius));
        $('#save-lat').val(center.lat);
        $('#save-lng').val(center.lng);
        $('#save-radius').val(radius);
        filterData(center.lat, center.lng, radius);
    });

    map.on('draw:edited', function (e) {
        var layers = e.layers;
        layers.eachLayer(function (layer) {
            currentCircle = layer;
            var center = layer.getLatLng();
            var radius = layer.getRadius();
            $('#radius-input').val(Math.round(radius));
            $('#save-lat').val(center.lat);
            $('#save-lng').val(center.lng);
            $('#save-radius').val(radius);
            filterData(center.lat, center.lng, radius);
        });
    });

    map.on('draw:deleted', function (e) {
        resetFilter();
    });

    // Thay đổi input bán kính
    $('#radius-input').on('change', function() {
        if (currentCircle) {
            var r = parseFloat($(this).val());
            currentCircle.setRadius(r);
            var center = currentCircle.getLatLng();
            $('#save-radius').val(r);
            filterData(center.lat, center.lng, r);
        }
    });

    $('#btn-clear-filter').on('click', function() {
        resetFilter();
    });

    function filterData(lat, lng, radius) {
        $.ajax({
            url: '$filterUrl',
            type: 'POST',
            data: {
                lat: lat,
                lng: lng,
                radius: radius,
                _csrf: yii.getCsrfToken()
            },
            success: function(response) {
                if (response.success) {
                    var ids = response.ids;
                    $('.building-row').addClass('d-none');
                    ids.forEach(function(id) {
                        $('.building-row[data-id="' + id + '"]').removeClass('d-none');
                    });
                    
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
        currentCircle = null;
        $('.building-row').removeClass('d-none');
        $('#filter-status').addClass('d-none');
        $('#radius-input').val(1000);
        $('#save-lat, #save-lng, #save-radius').val('');
        updateTotalTrong();
    }

    function updateTotalTrong() {
        var total = 0;
        var totalCanHo = 0;
        var totalNenDat = 0;
        $('.building-row:not(.d-none) .kv-row-checkbox:checked').each(function() {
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
        updateTotalTrong();
    });

    // Khôi phục hình tròn nếu đã lưu
    var savedLat = parseFloat($('#save-lat').val());
    var savedLng = parseFloat($('#save-lng').val());
    var savedRad = parseFloat($('#save-radius').val());

    if (!isNaN(savedLat) && !isNaN(savedLng) && !isNaN(savedRad)) {
        currentCircle = L.circle([savedLat, savedLng], {radius: savedRad}).addTo(drawnItems);
        $('#radius-input').val(Math.round(savedRad));
        // Đã có logic GridView từ server side? 
        // Không, server side trả về allData, nhưng chưa lọc hàng.
        // Ta trigger lọc client side ban đầu.
        filterData(savedLat, savedLng, savedRad);
        
        // Zoom vào vòng tròn
        map.fitBounds(currentCircle.getBounds(), {padding: [50, 50]});
    }

    // Khởi tạo ban đầu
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
</style>
