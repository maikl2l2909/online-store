<?php

namespace shipper\assets;

use yii\web\AssetBundle;

class ShipperAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    
    public $css = [
        'css/style.css',
        'https://fonts.googleapis.com/css?family=Roboto:300,400,500,700'
    ];
    public $js = [
        'js/app.js',
    ];

    public $depends = [
        \yii\web\YiiAsset::class,
        \common\assets\AdminLte::class,
        \common\assets\Html5shiv::class,
    ];
}
