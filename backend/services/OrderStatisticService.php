<?php

namespace backend\services;

use Yii;
use DateInterval;
use DatePeriod;
use Carbon\Carbon;
use backend\queries\OrderStatisticReportQuery;

class OrderStatisticService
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
     * @var array Результат объединения отчётов
     */
    public $dataMap;
    
    /**
     * Внедряем зависимости через конструктов
     * 
     * @param Carbon $startDate
     * @param Carbon $endDate
     * @param string $groupBy
     * 
     * @return void
     */
    public function __construct(Carbon $startDate, Carbon $endDate, $groupBy)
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
     *     visits int Количество визитов
     *     orders_count int Заказов всего
     *     orders_sent_count int Отправлено заказов
     *     cost_price_products float Себестоимость отправленных товаров
     *     cost_orders float Стоимость отправленных заказов
     *     cost_difference float Маржа
     *     margin_from_order float Маржа с заказа
     *     margin_from_sent_order float Маржа с отправленного заказа
     *     visits_to_orders int Визиты в заказы
     *     orders_to_sent_orders int Заказы в отправленные заказы
     *     visits_to_sent_orders int Визиты в отправленные заказы
     */
    public function createDataMap()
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
        
        $dateInterval = new DateInterval($intervalSpec);
        $datePeriod = new DatePeriod($startDatePeriod, $dateInterval, $endDatePeriod);
        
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
                'visits' => 0,
                'orders_count' => 0,
                'orders_sent_count' => 0,
                'cost_price_products' => 0.00,
                'cost_orders' => 0.00,
                'cost_difference' => 0.00,
                'margin_from_order' => 0.00,
                'margin_from_sent_order' => 0.00,
                'visits_to_orders' => 0,
                'orders_to_sent_orders' => 0,
                'visits_to_sent_orders' => 0,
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
     *     visits int Количество визитов
     *     orders_count int Заказов всего
     *     orders_sent_count int Отправлено заказов
     *     cost_price_products float Себестоимость отправленных товаров
     *     cost_orders float Стоимость отправленных заказов
     *     cost_difference float Маржа
     */
    public function getReport()
    {
        $sql = new OrderStatisticReportQuery($this->startDate, $this->endDate, $this->groupBy);
        
        return Yii::$app->db->createCommand($sql)->queryAll();
    }
    
    /**
     * Склеивает отчёт из Яндекс.Метрики и статистики заказов
     * 
     * @param array $yandexMetrikaReport
     * @param array $orderStatisticReport
     * 
     * @return array
     */
    public function bindReports($yandexMetrikaReport, $orderStatisticReport)
    {
        $this->dataMap = $this->createDataMap();
        
        foreach ($yandexMetrikaReport as $report) {
            $fromYmd = $report['from'];
            
            if (isset($this->dataMap[$fromYmd])) {
                $this->dataMap[$fromYmd]['visits'] = $report['visits'];
            }
        }
        
        foreach ($orderStatisticReport as $report) {
            $fromYmd = $report['from'];
            
            if (isset($this->dataMap[$fromYmd])) {
                $this->dataMap[$fromYmd]['orders_count'] = $report['orders_count'];
                $this->dataMap[$fromYmd]['orders_sent_count'] = $report['orders_sent_count'];
                $this->dataMap[$fromYmd]['cost_price_products'] = $report['cost_price_products'];
                $this->dataMap[$fromYmd]['cost_orders'] = $report['cost_orders'];
                $this->dataMap[$fromYmd]['cost_difference'] = $report['cost_difference'];
                
                // Маржа с заказа = Маржа / Заказов всего
                $this->dataMap[$fromYmd]['margin_from_order'] = $this->safeDivide($report['cost_difference'], $report['orders_count']);

                // Маржа с отправленного заказа = Маржа / Отправлено заказов
                $this->dataMap[$fromYmd]['margin_from_sent_order'] = $this->safeDivide($report['cost_difference'], $report['orders_sent_count']);

                // Визиты в заказы = Заказов всего / Визиты
                $this->dataMap[$fromYmd]['visits_to_orders'] = round($this->safeDivide($report['orders_count'], $this->dataMap[$fromYmd]['visits'])*100, 2);

                // Заказы в отправленные заказы = Отправлено заказов / Заказов всего
                $this->dataMap[$fromYmd]['orders_to_sent_orders'] = $this->safeDivide($report['orders_sent_count'], $report['orders_count']);

                // Визиты в отправленные заказы = Отправлено заказов / Визиты
                $this->dataMap[$fromYmd]['visits_to_sent_orders'] = $this->safeDivide($report['orders_sent_count'], $this->dataMap[$fromYmd]['visits']);
            }
        }
        
        return $this->dataMap;
    }
    
    /**
     * Вернёт результат объединения отчётов
     * 
     * @throws \RuntimeException
     * 
     * @return array|null
     */
    public function getDataMap()
    {
        if (!$this->dataMap) {
            throw new \RuntimeException('Вы пытаесь получить данные отчёта, '
                . 'которые ещё не были созданы.');
        }
        
        return $this->dataMap;
    }
    
    public function getTotalMap()
    {
        $dataMap = $this->getDataMap();
        
        $totalsWithSubkeys = array_map(function ($key) use ($dataMap) {
            $dataColumn = \yii\helpers\ArrayHelper::getColumn($dataMap, $key);
            return [$key => array_sum($dataColumn)];
        }, [
            'visits',
            'orders_count',
            'orders_sent_count',
            'cost_price_products',
            'cost_orders',
            'cost_difference',
        ]);
        
        $totals = array_merge(...$totalsWithSubkeys);
        
        // Маржа с заказа = Маржа / Заказов всего
        $totals['margin_from_order'] = $this->safeDivide($totals['cost_difference'], $totals['orders_count']);

        // Маржа с отправленного заказа = Маржа / Отправлено заказов
        $totals['margin_from_sent_order'] = $this->safeDivide($totals['cost_difference'], $totals['orders_sent_count']);

        // Визиты в заказы = Заказов всего / Визиты
        $totals['visits_to_orders'] = $this->safeDivide($totals['orders_count'], $totals['visits']);
        
        // Заказы в отправленные заказы = Отправлено заказов / Заказов всего
        $totals['orders_to_sent_orders'] = $this->safeDivide($totals['orders_sent_count'], $totals['orders_count']);
        
        // Визиты в отправленные заказы = Отправлено заказов / Визиты
        $totals['visits_to_sent_orders'] = $this->safeDivide($totals['orders_sent_count'], $totals['visits']);
        
        return $totals;
    }
    
    /**
     * Делит значения с проверкой на нуль
     * 
     * @param int|float $dividend
     * @param int|float $divider
     * 
     * @return int|float
     */
    private function safeDivide($dividend, $divider)
    {
        return ($divider > 0)
            ? $dividend / $divider
            : 0;
    }
}
