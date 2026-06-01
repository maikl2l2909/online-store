<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 18.05.2018
 * Time: 17:49
 */

namespace backend\assets;

use yii\web\AssetBundle;

class OrderProductAsset extends AssetBundle
{
    public $basePath = '@webroot';

    public $baseUrl = '@web';

    public $js = [
        'js/orderProduct.js',
    ];

    public $depends = [
        BackendAsset::class,
    ];
}