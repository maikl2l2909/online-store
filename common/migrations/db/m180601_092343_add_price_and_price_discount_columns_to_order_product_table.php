<?php

use yii\db\Migration;

class m180601_092343_add_price_and_price_discount_columns_to_order_product_table extends Migration
{
    public function up()
    {
        $this->addColumn('{{%order_product}}', 'price', $this->decimal(8, 2));
        $this->addColumn('{{%order_product}}', 'price_discount', $this->decimal(8, 2));
        $this->addColumn('{{%order_product}}', 'price_discount_active', $this->boolean()->defaultValue(false));
    }
    
    public function down()
    {
        $this->dropColumn('{{%order_product}}', 'price');
        $this->dropColumn('{{%order_product}}', 'price_discount');
        $this->dropColumn('{{%order_product}}', 'price_discount_active');
    }
}
