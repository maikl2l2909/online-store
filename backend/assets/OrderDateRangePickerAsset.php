<?php

namespace backend\assets;

use yii\web\AssetBundle;

class OrderDateRangePickerAsset extends AssetBundle
{
    public $js = [
        '//cdn.jsdelivr.net/momentjs/latest/moment.min.js',
        '//cdnjs.cloudflare.com/ajax/libs/moment.js/2.20.0/locale/ru.js',
        '//cdn.jsdelivr.net/bootstrap.daterangepicker/2/daterangepicker.js',
        'js/OrderDateRangePicker.js',
    ];
    
    public $css = [
        '//cdn.jsdelivr.net/bootstrap.daterangepicker/2/daterangepicker.css',
    ];
    
    public $depends = [
        BackendAsset::class,
    ];
}
