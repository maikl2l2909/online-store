<?php

namespace backend\queries;

class SentOrdersReportQuery
{
    /**
     * @var $startDate DateTime Дата начала периода
     * @var $endDate DateTime Дата окончания периода
     * @var $groupBy string Режим группировки отчёта (day, week, month)
     */
    public $startDate,
           $endDate,
           $groupBy;
    
    /**
     * Внедряем зависимости через конструктов
     * 
     * @param DateTime $startDate
     * @param DateTime $endDate
     * @param string $groupBy
     * 
     * @return void
     */
    public function __construct(\DateTime $startDate, \DateTime $endDate, $groupBy)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->groupBy = $groupBy;
    }
    
    /**
     * Запросы в SQL для начала и окончания периода по группам
     * 
     * @param string $startDate Начало даты в формате Y-m-d
     * @param string $endDate Конец даты в формате Y-m-d
     * 
     * @return array
     */
    public function getPeriodColumns($startDate, $endDate)
    {
        return [
            'day' => [
                'from' => "@fromDate := FROM_UNIXTIME(`main`.`changed_at`, '%Y-%m-%d')",
                'to' => "@fromDate",
            ],
            'week' => [
                'from' => "IF('{$startDate}' > @fromDate := TIMESTAMPADD(DAY, -WEEKDAY(FROM_UNIXTIME(`main`.`changed_at`)), FROM_UNIXTIME(`main`.`changed_at`, '%Y-%m-%d')), '{$startDate}', @fromDate)",
                'to' => "IF('{$endDate}' < @toDate := TIMESTAMPADD(DAY, 6 -WEEKDAY(FROM_UNIXTIME(`main`.`changed_at`)), FROM_UNIXTIME(`main`.`changed_at`, '%Y-%m-%d')), '{$endDate}', @toDate)",
            ],
            'month' => [
                'from' => "IF('{$startDate}' > @fromDate := CAST(DATE_FORMAT(FROM_UNIXTIME(`main`.`changed_at`), '%Y-%m-01') as DATE), '{$startDate}', @fromDate)",
                'to' => "IF('{$endDate}' < @toDate := LAST_DAY(FROM_UNIXTIME(`main`.`changed_at`)), '{$endDate}', @toDate)",
            ],
        ];
    }
    
    /**
     * Формирует SQL-запрос для построения отчёта
     * 
     * @return string
     */
    public function __toString()
    {
        $startDate = $this->startDate->format('Y-m-d');
        $endDate = $this->endDate->format('Y-m-d');
        
        $periodColumn = $this->getPeriodColumns($startDate, $endDate);
        
        $fromDate = $periodColumn[$this->groupBy]['from'];
        $toDate = $periodColumn[$this->groupBy]['to'];
        
        return <<<SQL
SELECT
    /* Дата начала периода */
    {$fromDate} as `from`,
    
    /* Дата окончания периода */
    {$toDate} as `to`,
    
    /* Количество отправленных заказов */
    COUNT(`main`.`order_id`) as `ordersCount`,
    
    /* Стоимость отпраленных товаров в заказе */
    SUM(
        (
            SELECT
                SUM(
                    IF(
                        `order`.`price_type` = 1,
                        `order_product`.`price_retail_final`,   /* "1" — розничные цены */
                        `order_product`.`price_wholesale_final` /* "2" — оптовые цены   */
                    )
                )
            FROM `order_product`
            WHERE `order_product`.`order_id` = `main`.`order_id`
                AND `order_product`.`courier_status` NOT IN (1, 11) -- Статусы курьера, Отсутствует у поставщика и Снят с резерва
                AND `order_product`.`status` = 1 -- Статус товара, Активен
        )
    ) as `ordersCost`,
    
    /* Время до отправки */
    FLOOR(
        (AVG(`main`.`changed_at`) - AVG((
            SELECT `changed_at`
            FROM `order_status_change_log`
            WHERE `current_order_status_id` = 1        /* Текущий статус "1" и предыдущий NULL говорит */
                AND `previous_order_status_id` IS NULL /* о том, что это лог, когда был создан заказ   */
                AND `order_id` = `main`.`order_id`
        ))
    )) as `avgTimeDiff`
    
FROM `order_status_change_log` as `main`

LEFT JOIN `order` ON `main`.`order_id` = `order`.`id`

WHERE (
    `main`.`changed_at` BETWEEN UNIX_TIMESTAMP('{$startDate}')
        AND UNIX_TIMESTAMP('{$endDate}' + INTERVAL '23:59:59' HOUR_SECOND)
) AND (
    `main`.`current_order_status_id` = 5 -- Статус заказа, Отправлен клиенту
)

GROUP BY `from`

;
SQL;
    }
}
