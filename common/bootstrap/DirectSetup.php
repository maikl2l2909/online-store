<?php

namespace common\bootstrap;

use Biplane\YandexDirect\User;
use common\components\direct\Report;
use common\components\direct\ReportsCollection;

class DirectSetup implements \yii\base\BootstrapInterface
{
    public function bootstrap($app)
    {
        $container = \Yii::$container;
        
        $container->set(ReportsCollection::class, function () use ($app) {
            $reports = [];
            
            foreach ($app->params['yandexDirect'] as $userConfig) {
                $reports[] = new Report(
                    new User([
                        'access_token' => $userConfig['accessToken'],
                        'login' => $userConfig['login'],
                    ]),
                    $userConfig['includeVat'],
                    $userConfig['includeDiscount'],
                    $userConfig['customVat'],
                    $userConfig['accountCurrency']
                );
            }
            
            return new ReportsCollection($reports);
        });
    }
}
