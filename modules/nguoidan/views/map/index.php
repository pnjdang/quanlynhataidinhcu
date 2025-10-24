<?php

use app\assets\LeafletAsset;

LeafletAsset::register($this);
?>
<div class="card card-body p-0">
    <div class="row px-3">
        <div id="chungcuDetail" class="col-6 my-3 overflow-auto" v-scope="Detail()" @vue:mounted="mounted">
            <div class="row pb-3">
                <div class="image-slider-container">
                    <div class="main-image-wrapper">
                        <img id="mainImage" class="main-image" :src="images[0]" alt="Property Image">

                        <button class="nav-button prev" id="prevBtn">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M12 16L6 10L12 4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>

                        <button class="nav-button next" id="nextBtn">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M8 4L14 10L8 16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>

                        <div class="image-counter" id="imageCounter">{{currentIndex + 1}} / {{imagesCount}}</div>
                    </div>

                    <div class="thumbnail-container">
                        <div v-for="(image, index) in images" class="thumbnail-wrapper" @click="showImage(index)">
                            <img class="thumbnail" :src="image" alt="Thumbnail">
                        </div>

                    </div>
                </div>
                <h3 class="card-title"> Chung cư khối nhà C-lô CD </h3>
                <p class="card-subtitle text-muted"> Phường 22, Q.Bình Thạnh (Phường Thạnh Mỹ Tây)</p>
            </div>

            <div class="card-text">
                <h5>1. Vị trí & Khung cảnh</h5>
                <p>Chung cư <strong>Khối nhà C – Lô CD</strong> thuộc <strong>Khu tái định cư Bình Khánh</strong>,
                    nằm tại phường Bình Khánh, TP. Thủ Đức (trước đây là Quận 2), TP. Hồ Chí Minh.
                    Vị trí gần sông Sài Gòn, giao thông thuận tiện, dễ dàng di chuyển đến trung tâm Quận 1, Thủ Thiêm và Bình Thạnh.</p>

                <h5>2. Đặc điểm chung cư</h5>
                <p>Các căn hộ có diện tích phổ biến khoảng <strong>62.6 m²</strong>, bố trí <strong>2 phòng ngủ, 2 phòng vệ sinh</strong>.
                    Thiết kế thoáng mát, nhiều căn có <strong>view sông hoặc view Landmark 81</strong>, đặc biệt với các căn góc và tầng cao.</p>
                <p>Dự án đã bàn giao, dân cư vào ở ổn định, khu vực đang được nâng cấp hạ tầng và bổ sung nhiều tiện ích mới.</p>

                <h5>3. Tiện ích & Môi trường xung quanh</h5>
                <ul>
                    <li>Gần công viên, trường học các cấp, siêu thị và khu vực dịch vụ.</li>
                    <li>Có khu để xe 2 tầng, khuôn viên cây xanh rộng.</li>
                    <li>Một số căn hộ có ban công rộng, đón gió sông tự nhiên.</li>
                    <li>Môi trường sống an ninh, dân trí cao, hạ tầng đồng bộ.</li>
                </ul>
            </div>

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

    #chungcuDetail {
        height: calc(100vh - 13rem);
    }
</style>

<script type="module">
    window.Detail = () => {
        return {
            images: [
                "/images/chungcu/chungcu1.jpg",
                "/images/chungcu/chungcu2.jpg",
                "/images/chungcu/chungcu3.jpg",
                "/images/chungcu/chungcu4.jpg",
                "/images/chungcu/chungcu5.jpg",
                "/images/chungcu/chungcu6.jpg",
                "/images/chungcu/chungcu7.jpg",
                "/images/chungcu/chungcu8.jpg",
                "/images/chungcu/chungcu9.jpg"
            ],
            currentIndex: 0,
            get imagesCount() {
                return this.images.length;
            },
            showImage(index) {
                const images = this.images;
                if (index < 0) index = images.length - 1;
                if (index >= images.length) index = 0;

                this.currentIndex = index;

                // Update main image
                $('#mainImage').attr('src', images[index]);

                // Update counter
                $('#imageCounter').text((index + 1) + ' / ' + images.length);

                // Update active thumbnail
                $('.thumbnail-wrapper').removeClass('active');
                $('.thumbnail-wrapper').eq(index).addClass('active');

                // Scroll thumbnail into view
                const thumbnail = $('.thumbnail-wrapper').eq(index)[0];
                if (thumbnail) {
                    thumbnail.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
                }
            },
            mounted() {
                this.showImage(0);

                $('#prevBtn').click(() => {
                    this.showImage(this.currentIndex - 1);
                });

                $('#nextBtn').click(() => {
                    this.showImage(this.currentIndex + 1);
                });

                // $('.thumbnail-wrapper').click(() => {
                //     const index = $(this).data('index');
                //     this.showImage(index);
                // });

                // Keyboard navigation
                $(document).keydown((e) => {
                    if (e.key === 'ArrowLeft') this.showImage(this.currentIndex - 1);
                    if (e.key === 'ArrowRight') this.showImage(this.currentIndex + 1);
                });
            }
        }
    }
    PetiteVue.createApp().mount('#chungcuDetail');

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