<?php

namespace frontend\assets;

use yii\web\AssetBundle;
use yii\web\View;

class AnalyticsTrackingAsset extends AssetBundle
{
    public $basePath = '@webroot';
    
    public $baseUrl = '@web';
    
    public $js = [
        // 'js/analyticstracking.js',
        'js/yandexmetric.js',
        'js/mail-ru-rating.js'
    ];
    
    public $jsOptions = [
        'position' => View::POS_BEGIN,
        'async' => true,
    ];
}
