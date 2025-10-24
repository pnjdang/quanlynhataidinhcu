<?php

use app\assets\LeafletAsset;

LeafletAsset::register($this);
?>
<div class="card card-body p-0">
    <div class="row px-3">
        <div class="col-6 my-3">
            <h5 class="mb-3">Thông tin chi tiết chung cư</h5>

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

                const baseLayersData = await get('/data/baseLayers.json')
                // Create base layers from the fetched data and add to control layer
                const baseLayers = {};
                baseLayersData.forEach(layerInfo => {
                    const layer = L.tileLayer(layerInfo.domain, layerInfo);
                    baseLayers[layerInfo.attribution] = layer;
                });
                // Add first base layer to the map
                const firstLayerKey = Object.keys(baseLayers)[0];
                baseLayers[firstLayerKey].addTo(map);




                const wmsUrl = 'https://hcmgis-geoserver.hcmgis.vn/geoserver/ows'
                const layers = [{
                        key: 'kinhte_vanhoa_xahoi_hcm:CT_Cho',
                        name: 'Chợ',
                        active: true
                    },
                    {
                        key: 'kinhte_vanhoa_xahoi_hcm:CT_TTTM',
                        name: 'Trung tâm thương mại',
                        active: true
                    },
                    {
                        key: 'kinhte_vanhoa_xahoi_hcm:DL_NhaHang',
                        name: 'Nhà Hàng',
                        active: true
                    },
                    {
                        key: 'kinhte_vanhoa_xahoi_hcm:YTe_NhaThuoc',
                        name: 'Cơ sở Y tế',
                        active: false
                    },
                    {
                        key: 'kinhte_vanhoa_xahoi_hcm:GiaoDuc_TruongHoc',
                        name: 'Cơ sở giáo dục',
                        active: false
                    },
                    {
                        key: 'kinhte_vanhoa_xahoi_hcm:CT_TramXangDau',
                        name: 'Trạm xăng dầu',
                        active: false
                    },
                    {
                        key: 'kinhte_vanhoa_xahoi_hcm:CT_ATM',
                        name: 'Cây ATM',
                        active: false
                    }
                ]
                const overlayLayers = {};
                for (const layer of layers) {
                    const wmsLayer = L.tileLayer.wms(wmsUrl, {
                        layers: layer.key,
                        format: 'image/png',
                        transparent: true,
                    })
                    if (layer.active) {
                        wmsLayer.addTo(map);
                    }
                    overlayLayers[layer.name] = wmsLayer;
                }
                L.control.layers(baseLayers, overlayLayers).addTo(map);


                const customIcon = L.icon({
                    iconUrl: 'https://cdn-icons-png.flaticon.com/512/684/684908.png',
                    iconSize: [32, 32],
                    iconAnchor: [16, 32],
                    popupAnchor: [0, -28]
                });

                const demoData = await get('/data/demo-duan-tdc.geojson');
                L.geoJSON(demoData, {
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