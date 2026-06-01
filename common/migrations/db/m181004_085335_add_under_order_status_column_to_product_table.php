<?php

use yii\db\Migration;

/**
 * Handles adding under_order_status to table `product`.
 */
class m181004_085335_add_under_order_status_column_to_product_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('product', 'under_order_status', $this->boolean()->defaultValue(false)->comment('Статус Под заказ'));
        $this->addColumn('product', 'under_order_description', $this->string()->comment('описание условий Под заказ'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('product', 'under_order_status');
        $this->dropColumn('product', 'under_order_description');
    }
}
