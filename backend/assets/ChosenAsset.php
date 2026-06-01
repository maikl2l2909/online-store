<?php

namespace backend\assets;

use yii\web\AssetBundle;

class ChosenAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl  = '@web';
    public $css      = ['chosen/bootstrap-chosen.css'];
    public $js       = ['chosen/chosen.jquery.js', 'js/app-chosen.js'];
    public $depends  = [BackendAsset::class];
}
