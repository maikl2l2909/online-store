<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 06.07.2017
 * Time: 13:55
 */

namespace frontend\assets;

use yii\web\AssetBundle;

class ConversionAsset extends AssetBundle
{
    public $js = [
        'js/tracking_conversion.js',
        '//www.googleadservices.com/pagead/conversion_async.js',
    ];
}