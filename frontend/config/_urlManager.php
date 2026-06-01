<?php
return [
    'class'=>'yii\web\UrlManager',
    'enablePrettyUrl'=> true,
    'showScriptName'=>false,
    'normalizer' => [
        'class' => 'yii\web\UrlNormalizer',
        'action' => \yii\web\UrlNormalizer::ACTION_REDIRECT_PERMANENT,
    ], // убирает лишние слеши в запросе
    'rules'=> [
        // Pages
        ['class' => 'frontend\config\urlRules\FilterLinksUrlRule'],
        //['class' => 'frontend\config\urlRules\DomainUrlRule'], // надо решить проблему зацикленных редиректов
        ['pattern'=>'page/<slug>', 'route'=>'page/view'],
        ['pattern'=>'dostavka', 'route'=>'delivery-page/index'],
        ['pattern'=>'lp', 'route'=>'wholesale/index'],
        ['pattern' => 'otzyvy-sayta', 'route' => 'website-review/index'],

        // Brands
        //['pattern'=>'brand/<slug>', 'route'=>'brand/index'],
        ['class' => 'frontend\config\urlRules\BrandUrlRule'],
        
        ['pattern'=>'currency/<currencyCode:(BYN|RUB|USD|EUR|KZT|UAH)>', 'route'=>'currency/index'],
        ['pattern'=>'price/<priceType:(retail|wholesale)>', 'route'=>'price/index'],
        
        ['class' => 'frontend\config\urlRules\PageUrlRule'],
        ['pattern' => 'big-sizes', 'route' => 'site/index'],

        // Articles
        ['pattern'=>'article/index', 'route'=>'article/index'],
        ['pattern'=>'article/attachment-download', 'route'=>'article/attachment-download'],
        ['pattern'=>'article/<slug>', 'route'=>'article/view'],

        // Ajax работа с позициями заказа через кабинет пользователя
        // чтобы работал один js-скрипт и для админки и для фронтенда
        ['pattern' => 'order-ajax/<action>', 'route' => 'user/order-ajax/<action>'],
        
        // Barcodes
        ['pattern' => 'barcode/<barcode>', 'route' => 'barcode/index'],

        // Api
        ['class' => 'yii\rest\UrlRule', 'controller' => 'api/v1/article', 'only' => ['index', 'view', 'options']],
        ['class' => 'yii\rest\UrlRule', 'controller' => 'api/v1/user', 'only' => ['index', 'view', 'options']]
    ]
];
