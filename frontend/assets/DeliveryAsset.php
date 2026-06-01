<?php

namespace frontend\assets;

use yii\web\AssetBundle;

class DeliveryAsset extends AssetBundle
{
    public $basePath = '@webroot';
    
    public $baseUrl = '@web';
    
    public $css = [
        'css/Delivery.css',
    ];
    
    public $js = [
        'js/Delivery.js',
    ];
    
    public $depends = [
        \frontend\assets\FrontendAsset::class,
    ];
}
