<?php

use yii\db\Migration;

class m180611_095456_add_address_normalized_column_to_order_table extends Migration
{
    public function up()
    {
        $this->addColumn('{{%order}}', 'address_normalized', $this->boolean()->defaultValue(false));
    }
    
    public function down()
    {
        $this->dropColumn('{{%order}}', 'address_normalized');
    }
}
