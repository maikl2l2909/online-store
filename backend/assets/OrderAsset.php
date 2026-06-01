<?php

namespace backend\assets;

use yii\web\AssetBundle;

class OrderAsset extends AssetBundle
{
    public $basePath = '@webroot';
    
    public $baseUrl = '@web';
    
    public $css = [
        'css/InputTypeNumberArrowClear.css',
    ];
    
    public $js = [
        'js/order.js',
    ];
    
    public $depends = [
        BackendAsset::class,
    ];
}
