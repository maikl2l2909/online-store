<?php

namespace backend\assets;

use yii\web\AssetBundle;

class OrderBarcodeTrackingAsset extends AssetBundle
{
    public $basePath = '@webroot';
    
    public $baseUrl = '@web';
    
    public $css = [
        'css/InputTypeNumberArrowClear.css',
        'css/OrderBarcodeTracking.css',
    ];
    
    public $js = [
        'js/OrderBarcodeTracking.js',
    ];
    
    public $depends = [
        BackendAsset::class,
    ];
}
