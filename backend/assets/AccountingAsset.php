<?php

namespace backend\assets;

use yii\web\AssetBundle;

class AccountingAsset extends AssetBundle
{
    public $basePath = '@webroot';
    
    public $baseUrl = '@web';
    
    public $js = ['js/accounting.js'];
    
    public $css = ['css/accounting.css'];
    
    public $depends = [BackendAsset::class];
}
