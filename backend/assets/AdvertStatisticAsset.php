<?php

namespace backend\assets;

use yii\web\AssetBundle;

class AdvertStatisticAsset extends AssetBundle
{
    public $basePath = '@webroot';
    
    public $baseUrl = '@web';
    
    public $css = [
        'css/AdvertStatistic.css',
        'css/InputTypeNumberArrowClear.css',
    ];
    
    public $js = [
        'js/AdvertStatistic.js',
    ];
    
    public $depends = [
        BackendAsset::class,
    ];
}
