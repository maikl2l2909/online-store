<?php

namespace backend\services;

use common\helpers\YaMetrikaInherited;
use DateTime;
use AXP\YaMetrika\YaMetrika;

class YandexMetrikaService
{
    /**
     * @var YaMetrikaInherited
     */
    public $yaMetrika;
    
    /**
     * Внедряем зависимости через конструктор
     * 
     * @param YaMetrikaInherited $yaMetrika
     * 
     * @return void
     */
    //public function __construct(YaMetrika $yaMetrika)
    public function __construct(YaMetrikaInherited $yaMetrika)
    {
        $this->yaMetrika = $yaMetrika;
    }
    
    /**
     * Получает отчёт из Яндекс.Метрики
     * 
     * @param DateTime $startDate Дата начала периода
     * @param DateTime $endDate Дата окончания периода
     * @param string $groupBy Режим группировки отчёта (day, week, month)
     * 
     * @return array
     */
    public function getReportForPeriod(DateTime $startDate, DateTime $endDate, $groupBy)
    {
        $datePeriodGroup = 'ym:s:datePeriod' . $groupBy;
        
        $query = $this->yaMetrika->customQuery([
            'date1' => $startDate->format('Y-m-d'),
            'date2' => $endDate->format('Y-m-d'),
            'metrics' => 'ym:s:visits',
            'dimensions' => $datePeriodGroup,
            'sort' => $datePeriodGroup,
            'group' => $groupBy,
            'limit' => 100000, // max, use offset
        ]);
        
        $data = [];
        
        foreach ($query->data['data'] as $row) {
            $data[] = [
                'from' => $row['dimensions'][0]['from'],
                'to' => $row['dimensions'][0]['to'],
                'visits' => $row['metrics'][0],
            ];
        }
        
        return $data;
    }
}
