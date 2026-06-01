<?php

use yii\db\Migration;

/**
 * Handles adding time_of_order_rate to table `order`.
 */
class m181015_112601_add_time_of_order_rate_column_to_order_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('order', 'time_of_order_code', $this->char(3));
        $this->addColumn('order', 'time_of_order_rate', $this->decimal(8, 4));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('order','time_of_order_code');
        $this->dropColumn('order','time_of_order_rate');
    }
}
