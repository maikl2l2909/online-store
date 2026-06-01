<?php

namespace opt\assets;

use yii\web\AssetBundle;
use yii\bootstrap\BootstrapAsset;

class OptAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    
    public $css = [
        'css/style.css',
        'https://fonts.googleapis.com/css?family=Roboto:100,100i,300,300i,400,400i,500,500i,700,700i,900,900i&amp;subset=cyrillic',
    ];
    public $js = [
        'js/app.js',
    ];

    public $depends = [
        \yii\web\YiiAsset::class,
        BootstrapAsset::class,
    ];
}
