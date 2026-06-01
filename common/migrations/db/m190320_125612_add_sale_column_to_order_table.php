<?php

use yii\db\Migration;

/**
 * Handles adding sale to table `{{%order}}`.
 */
class m190320_125612_add_sale_column_to_order_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('order', 'sale', $this->integer());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('order', 'sale');
    }
}
