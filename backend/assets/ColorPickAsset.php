<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 24.08.2017
 * Time: 11:57
 */

namespace backend\assets;

use yii\web\AssetBundle;

class ColorPickAsset extends AssetBundle
{
    public $js = [
        'js/add_color.js',
        'js/update_color.js',
    ];
}