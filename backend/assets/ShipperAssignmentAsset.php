<?php

namespace backend\assets;

use yii\web\AssetBundle;

class ShipperAssignmentAsset extends AssetBundle
{
    public $basePath = '@webroot';
    
    public $baseUrl = '@web';
    
    public $js = [
        'js/ShipperAssignment.js',
    ];
    
    public $depends = [
        BackendAsset::class,
    ];
}
