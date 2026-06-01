<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 01.10.2019
 * Time: 9:47
 */

namespace frontend\assets;

use yii\web\AssetBundle;

class LazyLoadAsset extends AssetBundle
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
    public $css = [];

    /**
     * @var array
     */
    public $js = [
        '//cdnjs.cloudflare.com/ajax/libs/jquery.lazy/1.7.9/jquery.lazy.min.js',
        'js/lazyLoad.js'
    ];

    public $depends = [
        FrontendAsset::class,
    ];
}