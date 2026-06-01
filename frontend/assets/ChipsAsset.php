<?php
/**
 * @link http://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license http://www.yiiframework.com/license/
 */

namespace frontend\assets;

use yii\web\AssetBundle;
use yii\web\View;

/**
 * Frontend application asset
 */
class ChipsAsset extends AssetBundle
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
        'css/chips.css',
        'position' => View::POS_BEGIN,
    ];

    /**
     * @var array
     */
    public $js = [
        'js/chips.js',
        'position' => View::POS_END,
    ];

    /**
     * @var array
     */
    public $depends = [
        ProductAsset::class,
    ];
}
