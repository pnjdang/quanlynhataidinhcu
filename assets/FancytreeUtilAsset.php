<?php



namespace app\assets;

use yii\web\AssetBundle;

class FancytreeUtilAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';

    public $js = [
        'js/fancytree.utils.js',
    ];
}
