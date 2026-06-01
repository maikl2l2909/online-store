<?php

namespace common\components\metrika;

use AXP\YaMetrika\YaMetrika;
use common\helpers\YaMetrikaInherited;

class YandexMetrikaReport
{
    const GOOGLE_ADWORDS_ENGINE_NAME = 'Google Ads';
    const YANDEX_DIRECT_ENGINE_NAME = 'Яндекс: Директ';
    const INSTAGRAM_ENGINE_NAME = 'Instagram';
    
    /**
     * @var YaMetrika
     */
    public $client;
    
    /**
     * Внедряем зависимости через конструктор
     * 
     * @param $client YaMetrikaInherited
     * 
     * @return void
     */
    //public function __construct(YaMetrika $client)
    public function __construct(YaMetrikaInherited $client)
    {
        $this->client = $client;
    }
    
    /**
     * Получает отчёт по достигнутым целям для Яндекс.Директ и Google AdWords
     *  
     * @param int $goalId
     * @param string $advEngineName
     *
     * @return array
     */
    public function getDailyReport($goalId, $advEngineName)
    {
        $params = [
            'date1' => '364daysAgo',
            'date2' => 'today',
            'dimensions' => 'ym:s:date', // ym:s:<attribution>TrafficSource,ym:s:<attribution>SourceEngine
            'metrics' => 'ym:s:goal<goal_id>visits', // ym:s:goal<goal_id>reaches,ym:s:goal<goal_id>users
            'filters' => "ym:s:<attribution>TrafficSourceName=='Переходы по рекламе'",
            'sort' => '-ym:s:date',
            'attribution' => 'first',
            'goal_id' => $goalId,
            'limit' => 365,
        ];
        
        if (self::GOOGLE_ADWORDS_ENGINE_NAME === $advEngineName) {
            $params['filters'] .= " AND ym:s:<attribution>AdvEngineName=='Google Ads'";
        }
        
        if (self::YANDEX_DIRECT_ENGINE_NAME === $advEngineName) {
            $params['filters'] .= " AND (ym:s:<attribution>AdvEngineName=='Яндекс: Директ'";
            $params['filters'] .= " OR ym:s:<attribution>AdvEngineName=='Яндекс: Не определено')";
        }
        
        if (self::INSTAGRAM_ENGINE_NAME === $advEngineName) {
            $params['filters'] .= " AND ym:s:<attribution>AdvEngineName=='Instagram'";
        }
        
        $response = $this->client->customQuery($params)->data;
        
        return $this->asDataTable($response);
    }
    
    /**
     * Преобразует данные отчёта в табличную структуру
     * 
     * @param array $response
     * 
     * @return array
     */
    private function asDataTable(array $response)
    {
        $query = $response['query'];
        $data = $response['data'];
        
        $dataTable = [];
        
        foreach ($data as $i => $item) {
            foreach ($item['dimensions'] as $j => $dimension) {
                // получит название колонки группироки без ym:s:
                $dimensionName = preg_replace('/ym:s:/', null, $query['dimensions'][$j]);
                
                $dataTable[$i][$dimensionName] = $dimension['name'];
            }
            
            foreach ($item['metrics'] as $key => $value) {
                // получит название колонки метрики без ym:s:
                $metricName = preg_replace('/ym:s:/', null, $query['metrics'][$key]);
                
                // изменим название колонки с ym:s:goal<goal_id>visits на goalVisits
                $metricName = preg_replace('/^(goal)(\d+)(visits)$/', 'goalVisits', $metricName);
                
                $dataTable[$i][$metricName] = $value;
            }
        }
        
        return $dataTable;
    }
}
