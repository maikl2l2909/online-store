<?php

namespace common\components\direct;

use DateTimeInterface;
use GuzzleHttp\Client;
use yii\web\BadRequestHttpException;
use yii\helpers\Json;

class NbrbExchangeRates
{
    const USD = 145;
    
    /**
     * Получит массив с динамикой курса для указанной валюты
     * 
     * @param string $id
     * @param DateTimeInterface $startDate
     * @param DateTimeInterface $endDate
     * 
     * @throws BadRequestHttpException
     * 
     * @return array
     *     Cur_ID int Внутренний код валюты НБРБ
     *     Date string Дата, на которую запрашивается курс
     *     Cur_OfficialRate float Курс
     */
    public function getDynamicsRates(string $id, DateTimeInterface $startDate, DateTimeInterface $endDate)
    {
        $client = new Client([
            'base_uri' => 'http://www.nbrb.by/API/ExRates/Rates/Dynamics/',
            'query' => [
                'startDate' => $startDate->format('Y-m-d'),
                'endDate' => $endDate->format('Y-m-d'),
            ],
        ]);
        
        $response = $client->get($id);
        
        if ($response->getStatusCode() != 200) {
            throw new BadRequestHttpException('Ошибка API НБРБ при получении динамики курсов валют.');
        }
        
        return Json::decode($response->getBody(), true);
    }
    
    /**
     * Получит курс валюты за сегодня
     * 
     * @param string $id

     * @throws BadRequestHttpException
     * 
     * @return array
     *     Cur_ID id Внутренний код валюты НБРБ
     *     Date string Дата, на которую запрашивается курс
     *     Cur_Abbreviation string Буквенный код
     *     Cur_Scale int Количество единиц иностранной валюты
     *     Cur_Name string Наименование валюты на русском языке во множественном, либо в единственном числе, в зависимости от количества единиц
     *     Cur_OfficialRate float Курс
     */
    public function getTodayRate(string $id)
    {
        $client = new Client([
            'base_uri' => 'http://www.nbrb.by/API/ExRates/Rates/',
        ]);
        
        $response = $client->get($id);
        
        if ($response->getStatusCode() != 200) {
            throw new BadRequestHttpException('Ошибка API НБРБ при получении курса за сегодня.');
        }
        
        return Json::decode($response->getBody(), true);
    }
}
