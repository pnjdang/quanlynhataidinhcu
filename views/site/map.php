<?php

use app\assets\LeafletAsset;

LeafletAsset::register($this);
?>

<div id="mapContainer" v-scope="DashboardMap()" @vue:mounted="mounted" class="bg-light d-flex justify-content-center align-items-center rounded" style="height:410px;">
    <div id="map" style="height: 100%; width:100%"></div>
</div>

<script type="module">
    window.DashboardMap = () => {
        return {
            async mounted() {
                const map = L.map('map').setView([10.789773010041397, 106.69825428278688], 11);

                L.tileLayer('https://thuduc-maps.hcmgis.vn/thuducserver/gwc/service/wmts?layer=thuduc:thuduc_maps&style=&tilematrixset=EPSG:900913&Service=WMTS&Request=GetTile&Version=1.0.0&Format=image/png&TileMatrix=EPSG:900913:{z}&TileCol={x}&TileRow={y}', {
                    attribution: '&copy; <a href="https://hcmgis.vn">HCMGIS</a>'
                }).addTo(map);

                const wmsUrl = 'https://hcmgis-geoserver.hcmgis.vn/geoserver/ows'
                const layers = ['kinhte_vanhoa_xahoi_hcm:YTe_NhaThuoc', 'kinhte_vanhoa_xahoi_hcm:GiaoDuc_TruongHoc']

                // for (const layerName of layers) {
                //     L.tileLayer.wms(wmsUrl, {
                //         layers: layerName,
                //         format: 'image/png',
                //         transparent: true,
                //     }).addTo(map);
                // }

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
    PetiteVue.createApp().mount('#mapContainer');
</script>