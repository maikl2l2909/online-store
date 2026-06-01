<?php
$config = [
    'homeUrl' => Yii::getAlias('@optUrl'),
    'controllerNamespace' => 'opt\controllers',
    'defaultRoute' => 'site/index',
    'modules' => [
        'user' => [
            'class' => 'opt\modules\user\Module',
            'shouldBeActivated' => false
        ],
        'api' => [
            'class' => 'opt\modules\api\Module',
            'modules' => [
                'v1' => 'opt\modules\api\v1\Module'
            ]
        ]
    ],
    'components' => [
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'request' => [
            'cookieValidationKey' => env('OPT_COOKIE_VALIDATION_KEY'),
            'baseUrl' => env('OPT_BASE_URL'),
        ],
        'user' => [
            'class' => yii\web\User::class,
            'identityClass' => common\models\OptUser::class,
            'loginUrl' => ['sign-in/login'],
            'enableAutoLogin' => true,
            'as afterLogin' => common\behaviors\LoginTimestampBehavior::class,
        ],
        'authClientCollection' => [
            'class' => 'yii\authclient\Collection',
            'clients' => [
                'facebook' => [
                    'class' => 'yii\authclient\clients\Facebook',
                    'clientId' => env('FACEBOOK_CLIENT_ID'),
                    'clientSecret' => env('FACEBOOK_CLIENT_SECRET'),
                    'scope' => 'email',
                    'attributeNames' => [
                        'name',
                        'email',
                        'first_name',
                        'last_name',
                    ]
                ],
            ]
        ],
    ],

];

return $config;
