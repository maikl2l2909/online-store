<?php

use yii\db\Migration;

class m180105_085736_insert_date_to_date_column_in_adver_statistic_column extends Migration
{
    /**
     * @var string $startDate
     * @var string $endDate
     */
    public $startDate = '2017-09-01',
           $endDate = '2017-12-31';
    
    /**
     * @inheritdoc
     */
    public function safeUp()
    {
        $rows = $this->getRows();
        
        $this->batchInsert('{{%advert_statistic}}', ['date'], $rows);
    }
    
    /**
     * @inheritdoc
     */
    public function safeDown()
    {
        $this->truncateTable('{{%advert_statistic}}');
    }
    
    /**
     * @return array
     */
    public function getRows()
    {
        $startPeriod = new \DateTime($this->startDate);
        $endPeriod = new \DateTime($this->endDate);
        
        // rewind last day to 23:59:59
        $endPeriod->modify('+1 day -1 second');
        
        $dateInterval = new \DateInterval('P1D');
        $datePeriod = new \DatePeriod($startPeriod, $dateInterval, $endPeriod);
        
        $rows = [];
        
        foreach ($datePeriod as $date) {
            $rows[][] = $date->format('Y-m-d');
        }
        
        return $rows;
    }
}
