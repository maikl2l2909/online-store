<?php

use yii\db\Migration;

class m171122_073348_add_staffed_column_to_order_product_table extends Migration
{
    public function up()
    {
        $this->addColumn('{{%order_product}}', 'staffed', $this->boolean()->defaultValue(false)->comment('Поле, которое указывает на то, что товарная позиция укомплектована (меняется один раз)'));
    }
    
    public function down()
    {
        $this->dropColumn('{{%order_product}}', 'staffed');
    }
}
