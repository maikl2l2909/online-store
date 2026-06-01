<?php

use yii\db\Migration;

/**
 * Class m200302_072315_add_index_orders_count_conversion_ctr_to_product_table
 */
class m200302_072315_add_index_orders_count_conversion_ctr_to_product_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createIndex('idxOrdersCountConversionCtr', 'product', ['orders_count', 'conversion', 'ctr']);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex('idxOrdersCountConversionCtr', 'product');
    }
}
