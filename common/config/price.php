<?php

use common\models\Formatter;
use common\models\ExchangeRate;
use common\enums\PriceType;

return [
    'components' => [
        'currencyCode' => function () {
            $currencyCodeFromCookie = Yii::$app->request->cookies->getValue('currencyCode');
            
            if ($currencyCodeFromCookie) {
                return $currencyCodeFromCookie;
            }
            
            if (YII_ENV_DEV) {
                return 'BYN';
            }

            if (Yii::$app->request->hostName == 'modnaya-moda.ru') {
                return 'RUB';
            }
            
            $isoCode = Yii::$app->isoCode;
            
            return ('RU' === $isoCode)
                ? 'RUB'
                : (('BY' === $isoCode)
                    ? 'BYN'
                    : 'RUB');
        },
        
        'currencySymbol' => function () {
            return str_replace(['RUB', 'USD', 'EUR', 'UAH'], ['₽', '$', '€', '₴'], Yii::$app->currencyCode);
        },
        
        'currencyRate' => function () {
            $currencyCode = Yii::$app->currencyCode;
            
            if ('USD' === $currencyCode) {
                return null;
            }
            
            $exchangeRate = ExchangeRate::findOne([
                'code' => $currencyCode,
            ]);
            
            return $exchangeRate->value ?? null;
        },
        
        'commonSurcharge' => function () {

            $commonSurcharge = \common\models\CommonSurcharge::findOne(1);

            return $commonSurcharge ?? null;
        },
                
        'formatter' => function () {
            return new Formatter([
                'currencyCode' => Yii::$app->currencyCode,
            ]);
        },
                
        'geoip' => [
            'class' => 'lysenkobv\GeoIP\GeoIP',
        ],
                
        'isoCode' => function () {
            if (YII_ENV_DEV) {
                return 'BY';
            }
            
            $userIP = Yii::$app->request->userIP;
            $geoIP = Yii::$app->geoip->ip($userIP);
            
            return $geoIP->isoCode;
        },
                
        'priceType' => function () {
            return APP_IS_RETAIL ? PriceType::RETAIL : PriceType::WHOLESALE;
            
//            $priceTypes = PriceType::getAll();
//            $priceTypeFromCookie = Yii::$app->request->cookies->getValue('priceType');
//            
//            if ($priceTypeFromCookie && isset($priceTypes[$priceTypeFromCookie])) {
//                return $priceTypeFromCookie;
//            }
//            
//            return PriceType::RETAIL;
        },
    ],
];
