<?php
/**
 * @link http://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license http://www.yiiframework.com/license/
 */

namespace frontend\assets;

use common\assets\FontAwesome;
use yii\bootstrap\BootstrapAsset;
use yii\web\AssetBundle;
use yii\web\YiiAsset;
use common\assets\Html5shiv;

/**
 * Frontend application asset
 */
class FrontendAsset extends AssetBundle
{
    public function __construct(array $config = [])
    {
        /**
         * Проверяем среду, чтобы не выводить Jivosite во время разработки
         */
        if (!YII_ENV_DEV && (\Yii::$app->controller->id != 'courier')) {
            $this->js[] = 'js/jivosite.js';
        }
        parent::__construct($config);
    }

    /**
     * @var string
     */
    public $basePath = '@webroot';
    /**
     * @var string
     */
    public $baseUrl = '@web';

    /**
     * @var array
     */
    public $css = [
        'https://fonts.googleapis.com/css?family=Roboto:300,400,500&subset=cyrillic',
        'css/style.css',
        'https://cdn.jsdelivr.net/npm/suggestions-jquery@19.4.2/dist/css/suggestions.min.css',
    ];

    /**
     * @var array
     */
    public $js = [
        '//cdnjs.cloudflare.com/ajax/libs/list.js/1.5.0/list.min.js',
        'https://cdn.jsdelivr.net/npm/suggestions-jquery@19.4.2/dist/js/jquery.suggestions.min.js',
        'js/app.js',
        // 'https://sliza.ru/widget.php?id=3801&h=d5eeca7bdb2446121ab2ea7ffdceb449&t=s',
        'js/store.js',
        // 'https://grably-parser.ru/js/parser_widget.js',
    ];

    /**
     * @var array
     */
    public $depends = [
        AnalyticsTrackingAsset::class,
        YiiAsset::class,
        BootstrapAsset::class,
        Html5shiv::class,
        FontAwesome::class,
        'frontend\assets\CookieAsset',
    ];
}
