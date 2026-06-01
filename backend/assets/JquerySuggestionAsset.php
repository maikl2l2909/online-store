<?php

namespace backend\assets;

use yii\web\AssetBundle;

class JquerySuggestionAsset extends AssetBundle
{
    public $css = [
        '//cdn.jsdelivr.net/npm/suggestions-jquery@latest/dist/css/suggestions.min.css',
    ];
    
    public $js = [
        '//cdn.jsdelivr.net/npm/suggestions-jquery@latest/dist/js/jquery.suggestions.min.js',
        'js/JquerySuggestion.js',
    ];
    
    public $depends = [
        BackendAsset::class,
    ];
}
