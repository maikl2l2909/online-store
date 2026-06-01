<?php

namespace backend\assets;

use yii\web\AssetBundle;

class GridProductTableAsset extends AssetBundle
{
    public $basePath = '@webroot';
    
    public $baseUrl  = '@web';
    
    public $css = [
        'css/gridProductTable.css',
        '//cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.0/jquery-confirm.min.css',
    ];
    
    public $js = [
        'js/jquery.checkboxes.js',
        'js/gridProductTable.js',
        '//cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.0/jquery-confirm.min.js',
    ];
    
    public $depends  = [
        BackendAsset::class,
    ];
}
