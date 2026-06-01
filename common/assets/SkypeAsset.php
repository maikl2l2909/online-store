<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 15.05.2018
 * Time: 10:02
 */

namespace common\assets;

use yii\web\AssetBundle;

class SkypeAsset extends AssetBundle
{
    //public $basePath = '@webroot';
    //public $baseUrl = '@web';

    public $js = [
        'https://secure.skypeassets.com/i/scom/js/skype-uri.js',
    ];

    public $jsOptions = [
        'type' => 'text/javascript',
        'position' => \yii\web\View::POS_HEAD
    ];
}