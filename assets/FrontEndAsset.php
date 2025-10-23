<?php

namespace app\assets;

use yii\web\AssetBundle;

class FrontEndAsset extends AssetBundle
{
    public $basePath = '@webroot/frontend/';
    public $baseUrl = '@web/frontend/';

    public $css = [
        // Bootstrap CDN
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',
        'main.css',
        'custom.css', // File CSS tùy chỉnh của bạn
        'remixicon.min.css',
        'swiper-bundle.min.css',
    ];

    public $js = [
        // Bootstrap CDN (bundle includes Popper)
        'https://unpkg.com/petite-vue@0.4.1/dist/petite-vue.iife.js',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
        'main.js',
        'iconify-icon.min.js',
    ];

    public $depends = [
        'yii\web\YiiAsset',
    ];
}
