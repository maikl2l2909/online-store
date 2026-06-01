<?php

namespace frontend\assets;

use yii\web\AssetBundle;
use frontend\assets\FrontendAsset;

class SortModeAsset extends AssetBundle
{
    public $basePath = '@webroot';
    
    public $baseUrl = '@web';
    
    public $js = [
        'js/sort-mode.js',
    ];
    
    public $depends = [
        FrontendAsset::class,
    ];
}
