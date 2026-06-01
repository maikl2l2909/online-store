<?php

namespace frontend\assets;

use yii\web\AssetBundle;
use yii\web\View;

/**
 * Frontend application asset
 */
class ReviewsSliderAsset extends AssetBundle
{
    public $basePath = '@webroot';

    public $baseUrl = '@web';

    public $css = [
        'css/reviewSlider.css',
        'position' => View::POS_BEGIN,
    ];

    public $js = [
        'js/reviewSlider.js',
        'position' => View::POS_END,
    ];

    public $depends = [
        MainAsset::class,
    ];
}
