<?php

namespace frontend\assets;

use yii\web\AssetBundle;

class OrderProductCourierAsset extends AssetBundle
{
    public $basePath = '@webroot';
    
    public $baseUrl = '@web';
    
    public $js = ['js/orderProductCourier.js'];
    
    public $depends = [FrontendAsset::class];
}
