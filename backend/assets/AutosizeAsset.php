<?php

namespace backend\assets;

use yii\web\AssetBundle;

class AutosizeAsset extends AssetBundle
{
    public $basePath = '@webroot';
    
    public $baseUrl  = '@web';
    
    public $js = [
        '//cdnjs.cloudflare.com/ajax/libs/autosize.js/4.0.2/autosize.min.js',
    ];
    
    public $depends  = [
        BackendAsset::class,
    ];
}
