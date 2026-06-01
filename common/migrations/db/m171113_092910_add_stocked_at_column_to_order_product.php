<?php

use yii\db\Migration;

class m171113_092910_add_stocked_at_column_to_order_product extends Migration
{
    public function up()
    {
        $type = $this
            ->integer()
            ->defaultValue(null)
            ->comment('Дата поступления товара на склад')
        ;
        
        $this->addColumn('{{%order_product}}', 'stocked_at', $type);
    }
    
    public function down()
    {
        $this->dropColumn('{{%order_product}}', 'stocked_at');
    }
}
