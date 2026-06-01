<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 06.10.2017
 * Time: 12:56
 */

namespace shipper\assets;

use yii\web\AssetBundle;


class NotificationAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';

    public $js = [
        'js/notification.js'
    ];
}