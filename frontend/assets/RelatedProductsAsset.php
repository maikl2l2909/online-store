<?php

namespace frontend\assets;

use yii\web\AssetBundle;
use yii\web\View;

/**
 * Frontend application asset
 */
class RelatedProductsAsset extends AssetBundle
{
    public $basePath = '@webroot';

    public $baseUrl = '@web';

    public $css = [
        'css/related-products.css',
        '/css/bootstrap4-slider-item.css',
        '/css/bootstrap4-modal.css',
        'position' => View::POS_BEGIN,
    ];

    public $js = [
        'js/related-products.js',
        'position' => View::POS_END,
    ];

    public $depends = [
        MainAsset::class,
    ];
}
