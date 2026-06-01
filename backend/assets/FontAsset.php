<?php
/**
 * Created by PhpStorm.
 * User: Григорий Кулич
 * Date: 11.05.18
 * Time: 12:44
 */

namespace backend\assets;


use yii\web\AssetBundle;

class FontAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'https://fonts.googleapis.com/css?family=Roboto:100,300,400,500,700&amp;subset=cyrillic,cyrillic-ext'
    ];
    public $cssOptions = [
        'type' => 'text/css',
    ];
    public $depends = [
        'common\assets\AdminLte',
    ];
}