<?php

namespace common\bootstrap;

use Google\AdsApi\Common\Configuration;
use Google\AdsApi\Common\OAuth2TokenBuilder;
use Google\AdsApi\AdWords\AdWordsSession;
use Google\AdsApi\AdWords\AdWordsSessionBuilder;

class AdWordsSetup implements \yii\base\BootstrapInterface
{
    public function bootstrap($app)
    {
        $container = \Yii::$container;
        
        $container->set(AdWordsSession::class, function () use ($app) {
            $config = new Configuration($app->params['googleAdWords']);
            
            $oAuth2Credential = (new OAuth2TokenBuilder)
                ->from($config)
                ->build()
            ;
            
            return (new AdWordsSessionBuilder)
                ->from($config)
                ->withOAuth2Credential($oAuth2Credential)
                ->build()
            ;
        });
    }
}
