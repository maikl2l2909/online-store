<?php

use yii\db\Migration;

class m170919_083100_change_order_product_table extends Migration
{
    public function safeUp()
    {
        $this->dropColumn('{{%order_product}}', 'price');
        $this->addColumn('{{%order_product}}', 'price_retail_final', $this->money(8, 2)->notNull());
        $this->addColumn('{{%order_product}}', 'price_wholesale_final', $this->money(8, 2)->notNull());
    }

    public function safeDown()
    {
        $this->addColumn('{{%order_product}}', 'price', $this->decimal(10,2)->notNull());
        $this->dropColumn('{{%order_product}}', 'price_retail_final');
        $this->dropColumn('{{%order_product}}', 'price_wholesale_final');
    }
}
