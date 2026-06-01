<?php
/**
 * @link http://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license http://www.yiiframework.com/license/
 */

namespace frontend\assets;

use common\assets\FontAwesome;
use yii\bootstrap\BootstrapAsset;
use yii\bootstrap\BootstrapPluginAsset;
use yii\web\AssetBundle;
use yii\web\YiiAsset;
use common\assets\Html5shiv;

/**
 * Frontend application asset
 */
class ProductAsset extends AssetBundle
{
    /**
     * @var string
     */
    public $basePath = '@webroot';
    /**
     * @var string
     */
    public $baseUrl = '@web';

    /**
     * @var array
     */
    public $css = [
        'css/xzoom.css',
        'css/slick.css',
        'css/product.css',
    ];

    /**
     * @var array
     */
    public $js = [
        'js/xzoom.js',
        'js/jquery.hammer.min.js',
        'js/setup.js',
        'js/slick.js',
        'js/scroll.js',
        'js/favorite.js',
    ];

    /**
     * @var array
     */
    public $depends = [
        YiiAsset::class,
        BootstrapAsset::class,
        Html5shiv::class,
        FontAwesome::class,
        BootstrapPluginAsset::class,
    ];
}
