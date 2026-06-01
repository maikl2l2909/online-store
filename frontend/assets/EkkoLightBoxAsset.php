<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 25.01.2018
 * Time: 12:51
 */

namespace frontend\assets;

use yii\web\AssetBundle;

class EkkoLightBoxAsset extends AssetBundle
{
    /**
     * @var array
     */
    public $css = [
        'css/ekko-lightbox.css',
    ];

    /**
     * @var array
     */
    public $js = [
        'js/ekko-lightbox.js'
    ];
}