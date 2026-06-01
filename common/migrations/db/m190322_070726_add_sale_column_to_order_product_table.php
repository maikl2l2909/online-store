<?php

use yii\db\Migration;

/**
 * Handles adding sale to table `{{%order_product}}`.
 */
class m190322_070726_add_sale_column_to_order_product_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('order_product', 'sale', $this->integer()->after('price_wholesale_final'));
        $this->addColumn('order_product', 'safe_price_retail_final', $this->decimal(8, 2)->after('sale'));
        $this->addColumn('order_product', 'safe_price_wholesale_final', $this->decimal(8, 2)->after('safe_price_retail_final'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('order_product','sale');
        $this->dropColumn('order_product','safe_price_retail_final');
        $this->dropColumn('order_product','safe_price_wholesale_final');
    }
}