<?php

use yii\db\Migration;

/**
 * Handles adding order_source_id to table `{{%order}}`.
 */
class m190604_113151_add_order_source_id_column_to_order_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('order', 'order_source_id', $this->integer());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('order', 'order_source_id');
    }
}
