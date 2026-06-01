<?php

namespace common\bootstrap;

use Google_Client;
use Google_Service_Analytics;
use Google_Service_AnalyticsReporting;
use Google_Service_AnalyticsReporting_ReportRequest;

class AnalyticsSetup implements \yii\base\BootstrapInterface
{
    public function bootstrap($app)
    {
        $container = \Yii::$container;
        
        $container->set(Google_Client::class, function () use ($app) {
            $client = new Google_Client;
            $client->setAuthConfig($app->params['googleAnalytics']['jsonCredentials']);
            $client->setScopes([Google_Service_Analytics::ANALYTICS_READONLY]);
            
            return $client;
        });
        
        $container->set(Google_Service_AnalyticsReporting::class, [], [
            \yii\di\Instance::of(Google_Client::class),
        ]);
        
        $container->set(Google_Service_AnalyticsReporting_ReportRequest::class, function () use ($app) {
            $request = new Google_Service_AnalyticsReporting_ReportRequest;
            $request->setViewId($app->params['googleAnalytics']['viewId']);
            
            return $request;
        });
    }
}
