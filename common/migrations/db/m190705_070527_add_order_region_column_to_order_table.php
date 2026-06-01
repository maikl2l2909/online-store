<?php

use yii\db\Migration;

/**
 * Handles adding order_region to table `{{%order}}`.
 */
class m190705_070527_add_order_region_column_to_order_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('order','order_region', $this->string());

        $this->createIndex('fk_order_order_region', '{{%order}}', 'order_region');
        $this->addForeignKey('fk_order_size', '{{%order}}', 'order_region', '{{%region_definition}}', 'postal_code');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('order', 'order_region');
    }
}
