<?php

use yii\swiftmailer\Mailer;

$config = [
    'name' => 'Модная мода',
    'language'=>'ru-RU',
    'sourceLanguage'=>'en-US',
    'vendorPath'=>dirname(dirname(__DIR__)).'/vendor',
    'extensions' => require(__DIR__ . '/../../vendor/yiisoft/extensions.php'),
    'bootstrap' => [
        'mobileDetect',
        'log',
        'queue',
    ],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'components' => [
        'authManager' => [
            'class' => 'yii\rbac\DbManager',
            'itemTable' => '{{%rbac_auth_item}}',
            'itemChildTable' => '{{%rbac_auth_item_child}}',
            'assignmentTable' => '{{%rbac_auth_assignment}}',
            'ruleTable' => '{{%rbac_auth_rule}}'
        ],

        'cache' => [
            'class' => 'yii\caching\FileCache',
            'cachePath' => '@common/runtime/cache'
        ],

        'commandBus' => [
            'class' => 'trntv\bus\CommandBus',
            'middlewares' => [
                [
                    'class' => '\trntv\bus\middlewares\BackgroundCommandMiddleware',
                    'backgroundHandlerPath' => '@console/yii',
                    'backgroundHandlerRoute' => 'command-bus/handle',
                ]
            ]
        ],

        'phoneFormatter' => [
            'class' => 'uniqby\phoneFormatter\i18n\Formatter',
        ],
        
        'glide' => [
            'class' => 'trntv\glide\components\Glide',
            'sourcePath' => '@storage/web/source',
            'cachePath' => '@storage/cache',
            'urlManager' => 'urlManagerStorage',
            'maxImageSize' => env('GLIDE_MAX_IMAGE_SIZE'),
            'signKey' => env('GLIDE_SIGN_KEY')
        ],

//        'mailer' => [
//            'class' => 'yii\swiftmailer\Mailer',
//            'useFileTransport' => (YII_ENV_DEV) ? true : false,
//            'messageConfig' => [
//                'charset' => 'UTF-8',
//                'from' => env('ADMIN_EMAIL')
//            ]
//        ],
        
        /**
         * Для окружения YII_ENV_DEV конфиг mailer'а переопределён
         */
        'mailer' => [
            'class' => Mailer::class,
            'messageConfig' => [
                'charset' => 'utf-8',
                'from' => [
                    env('YANDEX_CONNECT_ADMIN_EMAIL') => env('YANDEX_CONNECT_ADMIN_NAME'),
                ],
            ],
            'transport' => [
                'class' => \Swift_SmtpTransport::class,
                'host' => 'smtp.yandex.ru',
                'username' => env('YANDEX_CONNECT_ADMIN_EMAIL'),
                'password' => env('YANDEX_CONNECT_ADMIN_PASSWORD'),
                'port' => '465',
                'encryption' => 'ssl',
            ],
        ],

        'db'=>[
            'class'=>'yii\db\Connection',
            'dsn' => env('DB_DSN'),
            'username' => env('DB_USERNAME'),
            'password' => env('DB_PASSWORD'),
            'tablePrefix' => env('DB_TABLE_PREFIX'),
            'charset' => 'utf8',
            'enableSchemaCache' => YII_ENV_PROD,
            'queryCacheDuration' => 300
        ],

        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                'db'=>[
                    'class' => 'yii\log\DbTarget',
                    'levels' => ['error', 'warning'],
                    'except'=>['yii\web\HttpException:*', 'yii\i18n\I18N\*'],
                    'prefix'=>function () {
                        $url = !Yii::$app->request->isConsoleRequest ? Yii::$app->request->getUrl() : null;
                        return sprintf('[%s][%s]', Yii::$app->id, $url);
                    },
                    'logVars'=>[],
                    'logTable'=>'{{%system_log}}'
                ]
            ],
        ],

        'i18n' => [
            'translations' => [
                'app'=>[
                    'class' => 'yii\i18n\PhpMessageSource',
                    'basePath'=>'@common/messages',
                ],
                '*'=> [
                    'class' => 'yii\i18n\PhpMessageSource',
                    'basePath'=>'@common/messages',
                    'fileMap'=>[
                        'common'=>'common.php',
                        'backend'=>'backend.php',
                        'frontend'=>'frontend.php',
                    ],
                    'on missingTranslation' => ['\backend\modules\i18n\Module', 'missingTranslation']
                ],
                /* Uncomment this code to use DbMessageSource
                 '*'=> [
                    'class' => 'yii\i18n\DbMessageSource',
                    'sourceMessageTable'=>'{{%i18n_source_message}}',
                    'messageTable'=>'{{%i18n_message}}',
                    'enableCaching' => YII_ENV_DEV,
                    'cachingDuration' => 3600,
                    'on missingTranslation' => ['\backend\modules\i18n\Module', 'missingTranslation']
                ],
                */
            ],
        ],

        'fileStorage' => [
            'class' => '\trntv\filekit\Storage',
            'baseUrl' => '@storageUrl/source',
            'filesystem' => [
                'class' => 'common\components\filesystem\LocalFlysystemBuilder',
                'path' => '@storage/web/source'
            ],
            'as log' => [
                'class' => 'common\behaviors\FileStorageLogBehavior',
                'component' => 'fileStorage'
            ]
        ],

        'keyStorage' => [
            'class' => 'common\components\keyStorage\KeyStorage'
        ],

        'urlManagerBackend' => \yii\helpers\ArrayHelper::merge(
            [
                'hostInfo' => env('BACKEND_HOST_INFO'),
                'baseUrl' => env('BACKEND_BASE_URL'),
            ],
            require(Yii::getAlias('@backend/config/_urlManager.php'))
        ),
        'urlManagerFrontend' => \yii\helpers\ArrayHelper::merge(
            [
                'hostInfo' => env('FRONTEND_HOST_INFO'),
                'baseUrl' => env('FRONTEND_BASE_URL'),
            ],
            require(Yii::getAlias('@frontend/config/_urlManager.php'))
        ),
        'urlManagerStorage' => \yii\helpers\ArrayHelper::merge(
            [
                'hostInfo' => env('STORAGE_HOST_INFO'),
                'baseUrl' => env('STORAGE_BASE_URL'),
            ],
            require(Yii::getAlias('@storage/config/_urlManager.php'))
        ),

        'seotools' => [
            'class' => 'ryhor123\seotools\Component',
        ],

        'cart' => [
            'class' => 'frontend\controllers\PageCart',
            'cartId' => 'yz\shoppingcart\ShoppingCart',
        ],

        'config' => [
            'class' => 'common\components\config\Config',
        ],

        'mobileDetect' => [
            'class' => Mobile_Detect::class,
        ],

        'reCaptcha' => [
            'name' => 'reCaptcha',
            'class' => \himiklab\yii2\recaptcha\ReCaptcha::class,
            'siteKey' => env('RECAPTCHA_SITE_KEY'),
            'secret' => env('RECAPTCHA_SECRET_KEY'),
        ],

        'yaMetrika' => function () {
            return new \common\helpers\YaMetrikaInherited(
                env('YANDEX_METRIKA_TOKEN'),
                env('YANDEX_METRIKA_COUNTER_ID')
            );
        },
        'dadata' => function () {
            return new \Dadata\Client(new \GuzzleHttp\Client(), [
                'token' => env('DADATA_TOKEN'),
                'secret' => env('DADATA_SECRET'),
            ]);
        },
        'sms' => function () {
            return (new \ByZer0\SmsAssistantBy\Client(new \ByZer0\SmsAssistantBy\Http\GuzzleClient))
                ->setUsername(env('SMS_ASSISTENT_USERNAME'))
                ->setPassword(env('SMS_ASSISTENT_PASSWORD'))
                ->setSender(env('SMS_ASSISTENT_SENDER'))
            ;
        },
        'queue' => [
            'class' => \yii\queue\file\Queue::class,
            'as log' => \yii\queue\LogBehavior::class,
            'path' => '@common/runtime/queue',
        ],
        'cdek' => function () {
            return new common\components\cdek\CalculatePriceDeliveryCdek(
                env('CDEK_API_ACCOUNT'),
                env('CDEK_API_SECURE_PASSWORD')
            );
        },
        'allSizes' => function () {
            $allSizes = \common\models\Size::getAll();
            return $allSizes ?? null;
        },
    ],
    'modules' => [
        'gridview' =>  [
            'class' => '\kartik\grid\Module'
        ]
    ],
    'params' => [
        'adminEmail' => env('ADMIN_EMAIL'),
        'robotEmail' => env('ROBOT_EMAIL'),
        'yandexDirect' => [
            [
                'accessToken' => env('YANDEX_DIRECT_TOKEN'),
                'login' => env('YANDEX_DIRECT_LOGIN'),
                'includeVat' => false,
                'includeDiscount' => false,
                'customVat' => 1.2,
                'accountCurrency' => 'BYN',
            ],
            [
                'accessToken' => env('YANDEX_DIRECT_TOKEN_ADDITIONAL_2'),
                'login' => env('YANDEX_DIRECT_LOGIN_ADDITIONAL_2'),
                'includeVat' => false,
                'includeDiscount' => false,
                'customVat' => null,
                'accountCurrency' => 'USD',
            ],
            [
                'accessToken' => env('YANDEX_DIRECT_TOKEN_ADDITIONAL_3'),
                'login' => env('YANDEX_DIRECT_LOGIN_ADDITIONAL_3'),
                'includeVat' => false,
                'includeDiscount' => false,
                'customVat' => null,
                'accountCurrency' => 'USD',
            ],
        ],
        'googleAdWords' => [
            'ADWORDS' => [
                'developerToken' => env('GOOGLE_ADWORDS_DEVELOPER_TOKEN'),
                'clientCustomerId' => env('GOOGLE_ADWORDS_CLIENT_CUSTOMER_ID'),
            ],
            'OAUTH2' => [
                'clientId' => env('GOOGLE_ADWORDS_CLIENT_ID'),
                'clientSecret' => env('GOOGLE_ADWORDS_CLIENT_SECRET'),
                'refreshToken' => env('GOOGLE_ADWORDS_REFRESH_TOKEN'),
            ],
        ],
        'yandexMetrika' => [
            'token' => env('YANDEX_METRIKA_TOKEN'),
            'counterId' => env('YANDEX_METRIKA_COUNTER_ID'),
            'deliveryButtonGoalId' => 34624434,
        ],
        'googleAnalytics' => [
            'jsonCredentials' => Yii::getAlias('@base/service-account-credentials.json'),
            'viewId' => env('GOOGLE_ANALYTICS_VIEW_ID'),
            'deliveryButtonGoalId' => 2,
        ],
        'availableLocales'=>[
            'en-US'=>'English (US)',
            'ru-RU'=>'Русский (РФ)',
            //'uk-UA'=>'Українська (Україна)',
            //'es' => 'Español',
            //'vi' => 'Tiếng Việt',
            //'zh-CN' => '简体中文',
            //'pl-PL' => 'Polski (PL)',
        ],
    ],
];

//if (YII_ENV_PROD) {
//    $config['components']['log']['targets']['email'] = [
//        'class' => 'yii\log\EmailTarget',
//        'except' => ['yii\web\HttpException:*'],
//        'levels' => ['error', 'warning'],
//        'message' => ['from' => env('ROBOT_EMAIL'), 'to' => env('ADMIN_EMAIL')]
//    ];
//}

if (YII_ENV_DEV) {
    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class'=>'yii\gii\Module'
    ];

    $config['components']['cache'] = [
        'class' => 'yii\caching\DummyCache'
    ];
    $config['components']['mailer'] = [
        'class' => Mailer::class,
        'useFileTransport' => true,
        'transport' => [
            'class' => \Swift_SmtpTransport::class,
            'host' => env('SMTP_HOST'),
            'port' => env('SMTP_PORT'),
        ],
        'messageConfig' => [
            'charset' => 'utf-8',
            'from' => env('ADMIN_EMAIL')
        ]
    ];
}

return $config;
