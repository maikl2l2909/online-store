<?php

namespace backend\assets;

use yii\web\AssetBundle;

class JqueryConfirmAsset extends AssetBundle
{
    public $css = [
        '//cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.0/jquery-confirm.min.css',
    ];
    
    public $js = [
        '//cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.0/jquery-confirm.min.js',
    ];
    
    public $depends  = [
        BackendAsset::class,
    ];
}
