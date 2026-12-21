<div id="bando-data" class="gis-section sub-tab-content block block-rounded">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="m-0"><i class="fa fa-map"></i> Bản đồ GIS Tương Tác</h3>
        <div class="block-options">
            <button type="button" class="btn-block-option" data-toggle="block-option" data-action="fullscreen_toggle">
                <i class="fa fa-expand"></i>
            </button>
        </div>
    </div>
    <div id="map-container">
        <?= $this->render('_native_dashboard_map', [
            'mapId' => 'tab-bando-map',
            'height' => '600px',
            'showRanking' => false,
            'defaultMode' => 'combined',
        ]) ?>
    </div>
</div>
