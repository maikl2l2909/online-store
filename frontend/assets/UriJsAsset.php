<?php

namespace frontend\assets;

use yii\web\AssetBundle;
use frontend\assets\FrontendAsset;

class UriJsAsset extends AssetBundle
{
    public $sourcePath = '@bower/uri.js/src';
    
    public $js = [
        'URI.min.js',
    ];
    
    public $depends = [
        FrontendAsset::class,
    ];
}
