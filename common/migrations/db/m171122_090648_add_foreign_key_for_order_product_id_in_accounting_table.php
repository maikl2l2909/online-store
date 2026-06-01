<?php

use yii\db\Migration;

class m171122_090648_add_foreign_key_for_order_product_id_in_accounting_table extends Migration
{
    public function safeUp()
    {
        $this->createIndex('idx-accounting-order_product_id', '{{%accounting}}', 'order_product_id');
        $this->addForeignKey('fk-accounting-order_product_id', '{{%accounting}}', 'order_product_id', '{{%order_product}}', 'id');
    }
    
    public function safeDown()
    {
        $this->dropIndex('idx-accounting-order_product_id', '{{%accounting}}');
        $this->dropForeignKey('fk-accounting-order_product_id', '{{%accounting}}');
    }
}
