<?php

namespace backend\services;

class SentOrdersService
{
    /**
     * @var $startDate Carbon Дата начала периода
     * @var $endDate Carbon Дата окончания периода
     * @var $groupBy string Режим группировки отчёта (day, week, month)
     */
    public $startDate,
           $endDate,
           $groupBy;
    
    /**
     * Внедряем зависимости через конструктов
     * 
     * @param Carbon $startDate
     * @param Carbon $endDate
     * @param string $groupBy
     */
    public function __construct(\Carbon\Carbon $startDate, \Carbon\Carbon $endDate, $groupBy)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->groupBy = $groupBy;
    }
    
    /**
     * Создаёт карту данных из периода и режима группировки с базовыми значениями
     * 
     * @return array
     *     id int Дата начала периода в UNIX timestamp
     *     from string Дата начала периода в формате Y-m-d
     *     to string Дата окончания периода в формате Y-m-d
     *     ordersCount int Количество отправленных заказов
     *     ordersCost float Стоимость отпраленных товаров в заказе	
     *     avgTimeDiff int Среднее время до отправки
     */
    private function createDataMap()
    {
        $intervalSpec = str_replace(
            ['day', 'week', 'month'],
            ['P1D', 'P7D', 'P1M'],
            $this->groupBy
        );
        
        // rewind end date to 23:59:59
        $this->endDate->endOfDay();
        
        // clone start & end date for period range
        $startDatePeriod = clone $this->startDate;
        $endDatePeriod = clone $this->endDate;
        
        // expand period range of start & end date to min & max date for week or month
        if ($intervalSpec === 'P7D') {
            $startDatePeriod->startOfWeek();
            $endDatePeriod->endOfWeek();
        } elseif ($intervalSpec === 'P1M') {
            $startDatePeriod->startOfMonth();
            $endDatePeriod->endOfMonth();
        }
        
        $dateInterval = new \DateInterval($intervalSpec);
        $datePeriod = new \DatePeriod($startDatePeriod, $dateInterval, $endDatePeriod);
        
        $dataMap = [];
        
        foreach ($datePeriod as $date) {
            $periodName = ucfirst($this->groupBy);
            
            $fromDate = clone call_user_func([$date, 'startOf' . $periodName]);
            $toDate = call_user_func([$date, 'endOf' . $periodName]);
            
            $from = ($this->startDate > $fromDate) ? $this->startDate : $fromDate;
            $to = ($this->endDate < $toDate) ? $this->endDate : $toDate;
            
            $fromYmd = $from->format('Y-m-d');
            
            $dataMap[$fromYmd] = [
                'id' => $from->getTimestamp(),
                'from' => $fromYmd,
                'to' => $to->format('Y-m-d'),
                'ordersCount' => 0,
                'ordersCost' => 0,
                'avgTimeDiff' => 0,
            ];
        }
        
        return $dataMap;
    }
    
    /**
     * Получает отчёт по статистике заказов
     * 
     * @return array
     *     from string Дата начала периода в формате Y-m-d
     *     to string Дата окончания периода в формате Y-m-d
     *     ordersCount int Количество отправленных заказов
     *     ordersCost float Стоимость отпраленных товаров в заказе	
     *     avgTimeDiff int Среднее время до отправки
     */
    private function getReportData()
    {
        $sql = new \backend\queries\SentOrdersReportQuery($this->startDate, $this->endDate, $this->groupBy);
        
        return \Yii::$app->db->createCommand($sql)->queryAll();
    }
    
    /**
     * Формирует отчёт из карты данных и значений из БД
     * 
     * @return array
     *     id int Дата начала периода в UNIX timestamp
     *     from string Дата начала периода в формате Y-m-d
     *     to string Дата окончания периода в формате Y-m-d
     *     ordersCount int Количество отправленных заказов
     *     ordersCost float Стоимость отпраленных товаров в заказе	
     *     avgTimeDiff int Среднее время до отправки
     */
    public function getData()
    {
        $dataMap = $this->createDataMap();
        $reportData = $this->getReportData();
        
        foreach ($reportData as $item) {
            if (isset($dataMap[$fromDate = $item['from']])) {
                $dataMap[$fromDate]['ordersCount'] = $item['ordersCount'] ?? 0;
                $dataMap[$fromDate]['ordersCost'] = $item['ordersCost'] ?? 0;
                $dataMap[$fromDate]['avgTimeDiff'] = $item['avgTimeDiff'];
            }
        }
        
        return $dataMap;
    }
}
