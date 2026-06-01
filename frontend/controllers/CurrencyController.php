<?php

namespace frontend\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Cookie;

class CurrencyController extends Controller
{
    // функция обратная parse_url (для создания url)
    function unparse_url($parsed_url) {
        $scheme   = isset($parsed_url['scheme']) ? $parsed_url['scheme'] . '://' : '';
        $host     = isset($parsed_url['host']) ? $parsed_url['host'] : '';
        $port     = isset($parsed_url['port']) ? ':' . $parsed_url['port'] : '';
        $user     = isset($parsed_url['user']) ? $parsed_url['user'] : '';
        $pass     = isset($parsed_url['pass']) ? ':' . $parsed_url['pass']  : '';
        $pass     = ($user || $pass) ? "$pass@" : '';
        $path     = isset($parsed_url['path']) ? $parsed_url['path'] : '';
        $query    = isset($parsed_url['query']) ? '?' . $parsed_url['query'] : '';
        $fragment = isset($parsed_url['fragment']) ? '#' . $parsed_url['fragment'] : '';
        return "$scheme$user$pass$host$port$path$query$fragment";
    }

    public function actionIndex($currencyCode)
    {
        $redirectUrl = Yii::$app->request->referrer ?? Yii::$app->request->hostInfo;

        /*** Удаляем параметры запроса для фильтра по цене ***/
        $parseUrl = parse_url($redirectUrl);
        if (isset($parseUrl['query'])) {
            parse_str($parseUrl['query'], $query);

            if (isset($query['price_retail_from'])) {
                unset($query['price_retail_from']);
            }
            if (isset($query['price_retail_to'])) {
                unset($query['price_retail_to']);
            }
            if (!empty(http_build_query($query))) {
                $parseUrl['query'] = http_build_query($query);
            } else {
                unset($parseUrl['query']);
            }

            $redirectUrl = $this->unparse_url($parseUrl);
        }
        /******************************************************/

        Yii::$app->response->cookies->add(new Cookie([
            'name' => 'currencyCode',
            'value' => $currencyCode,
            'expire' => time() + 60 * 60 * 24 * 31, // на месяц
        ]));
        
        $this->redirect($redirectUrl);
    }
}
