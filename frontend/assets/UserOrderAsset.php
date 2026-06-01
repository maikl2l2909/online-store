<?php
/**
 * @link http://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license http://www.yiiframework.com/license/
 */

namespace frontend\assets;

use yii\web\AssetBundle;
use yii\web\JqueryAsset;

/**
 * Frontend application asset
 */
class UserOrderAsset extends AssetBundle
{

    public $sourcePath = '@backend/web';

    /**
     * @var array
     */
    public $css = [

    ];

    /**
     * @var array
     */
    public $js = [
        'js/order.js',
        'js/showInputSizeValue.js'
    ];

    /**
     * @var array
     */
    public $depends = [
        JqueryAsset::class
    ];

}
