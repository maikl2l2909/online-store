<?php

use yii\db\Migration;

/**
 * Handles adding size to table `order_product`.
 */
class m170823_143849_add_size_column_to_order_product_table extends Migration
{
    /**
     * @inheritdoc
     */
    public function up()
    {
        $this->addColumn('{{%order_product}}', 'size', $this->string()->notNull());
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
    }
}
