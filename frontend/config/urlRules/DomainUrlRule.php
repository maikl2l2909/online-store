<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 24.07.2019
 * Time: 9:56
 */

namespace frontend\config\urlRules;

use yii\helpers\Url;
use yii\web\UrlRuleInterface;

class DomainUrlRule implements UrlRuleInterface
{
    public function parseRequest($manager, $request)
    {
        $array = explode('.',\Yii::$app->homeUrl);
        $suffix = array_pop($array);

        // если регион РУ, суфикс домена by и в запросе нет никаого поддомена (прим. opt, shipper), то редиректим на modnaya-moda.ru
        if(\Yii::$app->isoCode == 'RU' && $suffix == 'by' && count(explode('.', $request->hostName)) < 3) {
            \Yii::$app->response->redirect('https://modnaya-moda.ru', 300);
            \Yii::$app->end();
        }

        return false;
    }

    public function createUrl($manager, $route, $params)
    {
        return false;
    }
}