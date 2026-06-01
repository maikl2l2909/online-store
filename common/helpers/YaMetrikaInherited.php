<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 18.02.2019
 * Time: 11:21
 */

namespace common\helpers;

use AXP\YaMetrika\YaMetrika;
use AXP\YaMetrika\Exceptions\YaMetrikaException;
use Carbon\Carbon;
use DateTime;
use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\RequestOptions;

class YaMetrikaInherited extends YaMetrika
{
    /**
     * URL API Yandex Metrika
     *
     * @var string
     */
    private $endPoint = 'https://api-metrika.yandex.ru/stat/v1/data';

    /**
     * Token API
     *
     * @var string
     */
    private $token;

    /**
     * Id счётчика
     *
     * @var int
     */
    private $counterId;

    /**
     * Proxy
     *
     * @var string
     */
    private $proxy;

    /**
     * Данные из метрики
     *
     * @var array
     */
    public $data;

    /**
     * Форматированные данные
     *
     * @var array
     */
    public $formatData;

    function __construct($token, $counterId, $proxy = null)
    {
        $this->token = $token;
        $this->counterId = $counterId;
        $this->proxy = $proxy;
        parent::__construct($token, $counterId, $proxy);
    }

    /**
     * Отправляем кастомный запрос
     *
     * @param array $params
     *
     * @return $this
     */
    public function customQuery($params)
    {
        $this->data = $this->query($params);

        return $this;
    }

    /**
     * Объединяем массивы для формирования ключей
     *
     * @param string $column
     * @param array $array
     *
     * @return array
     */
    private function combineData($column, $array)
    {
        $queryColumn = array_map(function($key) {
            return str_replace(['ym:s:', 'ym:pv:', 'ym:ad:', 'ym:sp:'], '', $key);
        }, $this->data['query'][$column]);

        return array_combine($queryColumn, $array);
    }

    /**
     * Отправляем запорос
     *
     * @param array $params
     *
     * @return array
     * @throws YaMetrikaException
     */
    private function query($params)
    {
        $url = $this->endPoint . '?' . http_build_query(array_merge($params, ['ids' => $this->counterId]), null, '&');

        try {
            $client = new GuzzleClient($this->getHttpClientParams());
            $response = $client->request('GET', $url);
            $result = json_decode($response->getBody(), true);

            return $result;
        } catch (ClientException $e) {
            throw new YaMetrikaException($e->getMessage());
        }
    }

    /**
     * Вычислям конечную и начальную дату
     *
     * @param $amountOfDays
     *
     * @return array
     */
    private function differenceDate($amountOfDays)
    {
        $endDate = Carbon::today();
        $startDate = Carbon::today()->subDays($amountOfDays);

        return [$startDate, $endDate];
    }

    /**
     * Получаем массив параметров запроса для HTTP клиента
     *
     * @return array
     */
    private function getHttpClientParams()
    {
        $params = [
            RequestOptions::HEADERS => [
                "Authorization" => "OAuth " . $this->token
            ]
        ];
        if ($this->proxy) {
            $params[RequestOptions::PROXY] = $this->proxy;
        }

        return $params;
    }
}