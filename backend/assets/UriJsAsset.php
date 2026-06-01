<?php

namespace backend\assets;

use yii\web\AssetBundle;

class UriJsAsset extends AssetBundle
{
    public $sourcePath = '@bower/uri.js/src';
    
    public $js = [
        'URI.min.js',
    ];
    
    public $depends = [
        BackendAsset::class,
    ];
}
