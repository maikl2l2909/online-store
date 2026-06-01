<?php

use yii\db\Migration;

/**
 * Class m200211_121247_alter_size_column_to_order_product_table
 */
class m200211_121247_alter_size_column_to_order_product_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('order_product', 'size', $this->string(255)->defaultValue(null));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->alterColumn('order_product', 'size', $this->string(255));
    }
}
