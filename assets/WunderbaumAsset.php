<?php

namespace app\assets;

use yii\web\AssetBundle;

class WunderbaumAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';

    public $css = [
        'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css',
        'https://cdn.jsdelivr.net/npm/wunderbaum@0/dist/wunderbaum.min.css',
    ];

    public $js = [
        'https://cdn.jsdelivr.net/npm/wunderbaum@0/dist/wunderbaum.umd.min.js',
        'js/wunderbaum.utils.js',
    ];

    public $depends = [
        'yii\bootstrap5\BootstrapPluginAsset',
    ];
}
