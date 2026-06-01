<?php

namespace frontend\assets;

use yii\web\AssetBundle;

class SlickAsset extends AssetBundle
{
    public $sourcePath = '@bower/slick-carousel';
    public $css = [
        'slick/slick-theme.css'
    ];
    
    public $depends = [
        'drmabuse\slick\assets\SlickAssets',
    ];
}