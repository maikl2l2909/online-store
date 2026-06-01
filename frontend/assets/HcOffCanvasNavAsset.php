<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 30.08.2018
 * Time: 17:39
 */

namespace frontend\assets;

use yii\web\AssetBundle;

class HcOffCanvasNavAsset extends AssetBundle
{
    public $sourcePath = '@web';

    public $css = [
        'css/hc-offcanvas-nav.css',
    ];

    public $js = [
        'js/hc-offcanvas-nav.js',
    ];
}