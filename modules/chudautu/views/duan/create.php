<?php

use kartik\file\FileInput;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use yii\base\DynamicModel;
use yii\helpers\Html;
use app\assets\LeafletAsset;

LeafletAsset::register($this);

$this->title = 'Thêm mới Dự án tái định cư';
$this->params['breadcrumbs'][] = ['label' => 'Danh sách dự án tái định cư', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<style>
        :root {
            --primary-color: #0056b3;
            --secondary-color: #f0f2f5;
            --text-color: #333;
            --border-color: #ddd;
            --success-color: #28a745;
        }

        .role-switcher {
            display: flex;
            gap: 10px;
        }

        .role-btn {
            padding: 8px 16px;
            border: 1px solid var(--primary-color);
            background: #fff;
            color: var(--primary-color);
            cursor: pointer;
            border-radius: 4px;
            font-weight: bold;
            transition: all 0.3s;
        }

        .role-btn.active {
            background: var(--primary-color);
            color: #fff;
        }

        .step-section {
            display: none; /* Hidden by default */
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            animation: fadeIn 0.5s;
        }

        .step-section.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h2 { border-bottom: 2px solid var(--secondary-color); padding-bottom: 10px; margin-top: 0;}

        /* Forms */
        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
        }

        input[type="text"], input[type="date"], select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            box-sizing: border-box;
        }

        .file-upload-group {
            border: 2px dashed var(--border-color);
            padding: 15px;
            background: #fafafa;
            border-radius: 4px;
        }


        /* Step 2 Specific Styles */
        .panel {
            border: 1px solid var(--border-color);
            border-radius: 4px;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .panel-header {
            font-weight: bold;
            background: #e9ecef;
            padding: 10px;
            margin: -15px -15px 15px -15px;
            border-radius: 4px 4px 0 0;
            display: flex;
            justify-content: space-between;
        }

        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
            background: #ffeeba;
            color: #856404;
        }
        .status-badge.sent {
            background: #d4edda;
            color: #155724;
        }

        /* Notification Toast */
        #notification {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #333;
            color: #fff;
            padding: 15px 25px;
            border-radius: 5px;
            display: none;
            z-index: 1000;
        }
    </style>

<div class="row">
    <div class="col-lg-12">
<div class="block block-themed">
    <div class="block-header d-flex justify-content-between align-items-center">
        <h3 class="block-title"><i class="fa fa-building me-2"></i><?= Html::encode($this->title) ?></h3>
        <i class="fa fa-file-alt text-white-50"></i>
    </div>
    <div class="block-content">
        <?php $form = ActiveForm::begin([
            'id' => 'fake-create-form',
            'options' => ['enctype' => 'multipart/form-data']
        ]); ?>

        <div id="map" style="width: 100%; height: 300px; margin-bottom: 20px; border: 1px solid #ccc;"></div>

        <div class="row mb-3">
            <div class="col-md-6">
                <?= $form->field(new DynamicModel(['lat']), 'lat')
                    ->textInput(['id' => 'input-lat', 'placeholder' => 'Nhập vĩ độ'])
                    ->label('Vĩ độ') ?>
            </div>
            <div class="col-md-6">
                <?= $form->field(new DynamicModel(['long']), 'long')
                    ->textInput(['id' => 'input-long', 'placeholder' => 'Nhập kinh độ'])
                    ->label('Kinh độ') ?>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-12">
                <?= $form->field(new DynamicModel(['project_name']), 'project_name')
                    ->textInput(['placeholder' => 'Nhập tên dự án'])
                    ->label('Tên dự án') ?>
            </div>
            <div class="col-md-6">
                <?= $form->field(new DynamicModel(['diachi']), 'diachi')
                    ->textInput(['placeholder' => 'Địa chỉ xây dựng'])
                    ->label('Địa chỉ xây dựng') ?>
            </div>
            <div class="col-md-6">
                <?= $form->field(new DynamicModel(['phuongxa']), 'phuongxa')->widget(Select2::class, [
                    'data' => $dsphuongxa,
                    'options' => [
                        'placeholder' => 'Chọn phường/xã',
                        'multiple' => true,
                    ],
                    'pluginOptions' => ['allowClear' => true],
                ])->label('Đi qua các phường/xã') ?>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <?= $form->field(new DynamicModel(['policy']), 'policy')
                    ->textInput(['placeholder' => 'Chủ trương'])
                    ->label('Chủ trương') ?>
            </div>
            <div class="col-md-6">
                <?= $form->field(new DynamicModel(['decision']), 'decision')
                    ->textInput(['placeholder' => 'Số quyết định phê duyệt'])
                    ->label('Quyết định phê duyệt') ?>
            </div>

            <div class="col-md-3">
                <?= $form->field(new DynamicModel(['tongso_can']), 'tongso_can')
                    ->textInput(['placeholder' => 'Tổng số căn'])
                    ->label('Tổng số căn') ?>
            </div>

            <div class="col-md-3">
                <?= $form->field(new DynamicModel(['sotang']), 'sotang')
                    ->textInput(['placeholder' => 'Số tầng'])
                    ->label('Số tầng') ?>
            </div>

            <div class="col-md-3">
                <?= $form->field(new DynamicModel(['nam_bangiao']), 'nam_bangiao')
                    ->textInput(['placeholder' => 'Năm bàn giao'])
                    ->label('Năm bàn giao') ?>
            </div>

            <div class="col-md-12">
                <?= $form->field(new DynamicModel(['tienich']), 'tienich')
                    ->textarea(['rows' => 6])
                    ->label('Tiện ích') ?>
            </div>

        </div>

        <h3>Hồ sơ & Bản vẽ đính kèm</h3>
                <div class="file-upload-group">
                    <div class="form-group">
                        <label>1. Bản đồ quy hoạch / Bản vẽ ranh dự án (.pdf, .dwg)</label>
                        <input type="file">
                    </div>
                    <div class="form-group">
                        <label>2. Quyết định thu hồi/giao đất</label>
                        <input type="file">
                    </div>
                    <div class="form-group">
                        <label>3. Quyết định phê duyệt dự án</label>
                        <input type="file">
                    </div>
                    <div class="form-group">
                        <label>4. Danh sách Quỹ nhà/đất bàn giao (File Excel)</label>
                        <input type="file" accept=".xlsx, .xls">
                    </div>
                </div>

        <div class="row form-group pb-3">
            <div class="col-lg-12">
                <a class="btn btn-outline-secondary float-right" href="javascript:window.history.back()">
                    Quay lại
                </a>
                <button type="button" class="btn btn-primary float-right">Lưu</button>
                <!-- <button type="submit" class="btn btn-primary float-right">Lưu</button> -->
            </div>
        </div>
        <?php ActiveForm::end(); ?>
    </div>
</div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Tọa độ mặc định (TP.HCM)
        var defaultPos = [10.7769, 106.7009];
        
        var map = L.map('map').setView(defaultPos, 13);

        L.tileLayer('https://bando.tphcm.gov.vn/service/gisp/tile/HCMGIS/{z}/{x}/{y}', {
            attribution: 'Bản đồ TP.HCM',
            maxZoom: 20
        }).addTo(map);

        var marker = L.marker(defaultPos, {draggable: true}).addTo(map);
        marker.bindPopup("Kéo thả để chọn vị trí").openPopup();

        marker.on('dragend', function(e) {
            var latlng = marker.getLatLng();
            document.getElementById('input-lat').value = latlng.lat.toFixed(6);
            document.getElementById('input-long').value = latlng.lng.toFixed(6);
        });

        function updateMarker() {
            var lat = parseFloat(document.getElementById('input-lat').value);
            var lng = parseFloat(document.getElementById('input-long').value);
            
            if (!isNaN(lat) && !isNaN(lng)) {
                var newLatLng = [lat, lng];
                marker.setLatLng(newLatLng);
                map.panTo(newLatLng);
            }
        }

        document.getElementById('input-lat').addEventListener('change', updateMarker);
        document.getElementById('input-long').addEventListener('change', updateMarker);
    });
</script>