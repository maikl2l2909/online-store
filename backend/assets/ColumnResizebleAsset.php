<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 24.01.2018
 * Time: 15:36
 */

namespace backend\assets;

use yii\web\AssetBundle;

class ColumnResizebleAsset extends AssetBundle
{
    public $js = [
        'js/colResizable-1.6.js',
    ];

    public $depends = [
        BackendAsset::class,
            ];
}