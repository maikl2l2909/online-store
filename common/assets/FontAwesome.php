<?php
/**
 * Created by PhpStorm.
 * User: zein
 * Date: 7/3/14
 * Time: 3:24 PM
 */

namespace common\assets;

use yii\web\AssetBundle;

class FontAwesome extends AssetBundle
{
    public $sourcePath = '@bower/font-awesome';
    public $css = [
        //'https://use.fontawesome.com/releases/v5.0.12/css/all.css',
        //'css/font-awesome.min.css'
    ];
    public $js = [
        //'https://use.fontawesome.com/84b534f384.js'
        'https://kit.fontawesome.com/e50eccd4eb.js'
    ];
}
