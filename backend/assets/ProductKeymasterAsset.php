<?php

namespace backend\assets;

use yii\web\AssetBundle;

class ProductKeymasterAsset extends AssetBundle
{
    public $basePath = '@webroot';
    
    public $baseUrl = '@web';
    
    public $js = [
        'js/ProductKeymaster.js',
    ];
    
    public $depends = [
        KeymasterAsset::class,
        GridProductTableAsset::class,
        CookieAsset::class,
    ];
}
