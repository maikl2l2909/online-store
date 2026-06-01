<?php

namespace backend\assets;

use yii\web\AssetBundle;

class KeymasterAsset extends AssetBundle
{
    public $js = [
        '//cdnjs.cloudflare.com/ajax/libs/keymaster/1.6.1/keymaster.min.js',
    ];
    
    public $depends = [
        BackendAsset::class,
    ];
}
