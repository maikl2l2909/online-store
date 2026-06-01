<?php
return [
    'id' => 'backend',
    'basePath' => dirname(__DIR__),
    'bootstrap' => [
        \common\bootstrap\DirectSetup::class,
        \common\bootstrap\AdWordsSetup::class,
        \common\bootstrap\MetrikaSetup::class,
        \common\bootstrap\AnalyticsSetup::class,
    ],
    'components' => [
        'urlManager' => require __DIR__.'/_urlManager.php',
        'frontendCache' => require Yii::getAlias('@frontend/config/_cache.php')
    ],
];
