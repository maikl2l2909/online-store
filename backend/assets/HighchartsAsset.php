<?php

namespace backend\assets;

use yii\web\AssetBundle;

class HighchartsAsset extends AssetBundle
{
    public $js = [
        '//code.highcharts.com/highcharts.js',
    ];
    
    public $depends = [
        BackendAsset::class,
    ];
}
