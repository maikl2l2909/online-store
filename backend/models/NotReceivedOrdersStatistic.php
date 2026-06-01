<?php

namespace backend\models;

class NotReceivedOrdersStatistic extends \yii\db\ActiveRecord
{
    /**
     * @var string Дата начала жизни отчёта в формате Y-m-d (должна быть
     *             на один день меньше, так как будет перемотка modify('+1 day') из-за
     *             заполненности таблицы)
     */
    public static $beginDate = '2018-04-30';
    
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%not_received_orders_statistic}}';
    }
    
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['date'], 'required'],
            [['date'], 'date', 'format' => 'php:Y-m-d'],
            [['coefficient'], 'number'],
            [['date'], 'unique'],
        ];
    }
    
    /**
     * Получит дату 14 дней назад
     * 
     * @return \DateTime
     */
    private static function getDateOf14DaysAgo()
    {
        return (new \DateTime)->modify('-14 days 00:00:00.000000');
    }
    
    /**
     * Получит последнюю дату из таблицы {{%not_received_orders_statistic}}
     * или дату начала жизни отчёта, если последней даты нет в таблице
     * 
     * @return \DateTime
     */
    private static function getLastDate()
    {
        $lastDate = (new \yii\db\Query)
            ->from('{{%not_received_orders_statistic}}')
            ->select('date')
            ->orderBy(['id' => SORT_DESC])
            ->limit(1)
            ->scalar()
        ;
        
        return new \DateTime($lastDate ?: self::$beginDate);
    }
    
    /**
     * Вставляет следующие даты в таблицу {{%not_received_orders_statistic}}
     * или заполняет с начала периода жизни отчёта
     * 
     * @return void
     */
    public static function insertNextRows()
    {
        $dateOf30DaysAgo = self::getDateOf14DaysAgo();
        $lastDate = self::getLastDate();
        
        if ($dateOf30DaysAgo > $lastDate) {
            // rewind to next day for start date
            $lastDate->modify('+1 day');
            
            // add 7 days and rewind last day to 23:59:59 for end date
            $dateOf30DaysAgo->modify('+8 day -1 second');
            
            $dateInterval = new \DateInterval('P1D');
            $datePeriod = new \DatePeriod($lastDate, $dateInterval, $dateOf30DaysAgo);
            
            $rows = [];
            
            foreach ($datePeriod as $date) {
                $rows[][] = $date->format('Y-m-d');
            }
            
            \Yii::$app->db
                ->createCommand()
                ->batchInsert('{{%not_received_orders_statistic}}', ['date'], $rows)
                ->execute()
            ;
        }
    }
    
    public static function updateCurrentDate()
    {
        $sql = <<<SQL
SET
    @startDate = UNIX_TIMESTAMP(DATE_FORMAT(SUBDATE(NOW(), 14 + 30), '%Y-%m-%d 00:00:00')),
    @endDate = UNIX_TIMESTAMP(DATE_FORMAT(SUBDATE(NOW(), 14), '%Y-%m-%d 23:59:59'))
;

SELECT @dividend := COUNT(DISTINCT `order_id`)
FROM `order_status_change_log`
WHERE `current_order_status_id` IN (13, 14)
    AND (`changed_at` BETWEEN @startDate AND @endDate)
;

SELECT @divider := COUNT(DISTINCT `order_id`)
FROM `order_status_change_log`
WHERE `current_order_status_id` IN (12, 13, 14)
    AND (`changed_at` BETWEEN @startDate AND @endDate)
;

UPDATE `not_received_orders_statistic`
SET `coefficient` = IFNULL(@dividend / @divider, 0)
WHERE `date` = SUBDATE(CURDATE(), 14);
SQL;
        
        \Yii::$app->db
            ->createCommand($sql)
            ->execute()
        ;
    }
    
    /**
     * @return array {
     *     @var string $date
     *     @var float $coefficient
     * }
     */
    public static function getCoefficientOf14DaysAgo()
    {
        return (new \yii\db\Query)
            ->from('{{%not_received_orders_statistic}}')
            ->select(['date', 'coefficient'])
            ->andWhere(['<=', 'date', (new \DateTime)->modify('-14 days')->format('Y-m-d')])
            ->orderBy(['date' => SORT_DESC])
            ->limit(1)
            ->one()
        ;
    }
}
