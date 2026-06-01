<?php

use yii\db\Migration;

class m180321_084455_add_changed_wholesale_price_type_column_to_order_table extends Migration
{
    public function up()
    {
        $this->addColumn('{{%order}}', 'changed_wholesale_price_type', $this->boolean()->defaultValue(false));
    }
    
    public function down()
    {
        $this->dropColumn('{{%order}}', 'changed_wholesale_price_type');
    }
}
