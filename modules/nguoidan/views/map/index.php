<?php

use app\assets\LeafletAsset;

LeafletAsset::register($this);
?>
<div class="card card-body p-0">
    <div class="row px-3">
        <div class="col-6 my-3">
            <h5 class="mb-3">Bản đồ người dân</h5>
            <p>Hiển thị các dự án tái định cư trên địa bàn Quận Thủ Đức.</p>
            <ul>
                <li>Sử dụng thư viện <a href="https://leafletjs.com/" target="_blank">Leaflet.js</a> để hiển thị bản đồ.</li>
                <li>Dữ liệu bản đồ nền từ <a href="https://hcmgis.vn" target="_blank">HCMGIS</a>.</li>
                <li>Dữ liệu dự án tái định cư từ file GeoJSON mẫu.</li>
            </ul>
        </div>
        <div class="col-6 p-0">
            <div id="mapNguoidanContainer" v-scope="NguoidanMap()" @vue:mounted="mounted">
                <div id="map"></div>
            </div>
        </div>
    </div>
</div>
<style>
    #map {
        height: calc(100vh - 10.5rem);
    }
</style>

<script type="module">
    window.NguoidanMap = () => {
        return {
            async mounted() {
                const map = L.map('map').setView([10.789773010041397, 106.69825428278688], 11);

                L.tileLayer('https://thuduc-maps.hcmgis.vn/thuducserver/gwc/service/wmts?layer=thuduc:thuduc_maps&style=&tilematrixset=EPSG:900913&Service=WMTS&Request=GetTile&Version=1.0.0&Format=image/png&TileMatrix=EPSG:900913:{z}&TileCol={x}&TileRow={y}', {
                    attribution: '&copy; <a href="https://hcmgis.vn">HCMGIS</a>'
                }).addTo(map);

                const wmsUrl = 'https://hcmgis-geoserver.hcmgis.vn/geoserver/ows'
                const layers = ['kinhte_vanhoa_xahoi_hcm:YTe_NhaThuoc', 'kinhte_vanhoa_xahoi_hcm:GiaoDuc_TruongHoc']



                const customIcon = L.icon({
                    iconUrl: 'https://cdn-icons-png.flaticon.com/512/684/684908.png',
                    iconSize: [32, 32],
                    iconAnchor: [16, 32],
                    popupAnchor: [0, -28]
                });

                const data = await get('/data/demo-duan-tdc.geojson');
                L.geoJSON(data, {
                    pointToLayer: function(feature, latlng) {
                        return L.marker(latlng, { icon: customIcon });
                    },
                    onEachFeature: function(feature, layer) {
                        if (feature.properties && feature.properties.Dự_án) {
                            layer.bindPopup('<b>' + feature.properties.Dự_án + '</b>');
                        }
                    }
                }).addTo(map);
            }
        };

    }
    PetiteVue.createApp().mount('#mapNguoidanContainer');
</script>