<?php

namespace common\components\trackers;

use SoapClient;
use SoapParam;

class RussianPostTracking
{
    /**
     * @var string Логин
     */
    public $login;
    
    /**
     * @var string Пароль
     */
    public $password;
    
    /**
     * Внедряем логин и пароль
     * 
     * @param string $login
     * @param string $password
     */
    public function __construct($login, $password)
    {
        $this->login = $login;
        $this->password = $password;
    }
    
    /**
     * Получит историю по трек-номеру
     * 
     * @param int|string $barcode
     * @return array
     * @throws SoapFault
     */
    public function getOperationHistory($barcode)
    {
        $client = new SoapClient('https://tracking.russianpost.ru/rtm34?wsdl', [
            'trace' => 1,
            'soap_version' => SOAP_1_2,
        ]);
        
        $response = $client->getOperationHistory(new SoapParam([
            'OperationHistoryRequest' => [
                'Barcode' => $barcode,
                'MessageType' => 0,
                'Language' => 'RUS'
            ],
            'AuthorizationHeader' => [
                'login' => $this->login,
                'password' => $this->password,
            ],
        ], 'OperationHistoryRequest'));
        
        return json_decode(
            json_encode($response),
            true
        );
    }
}
