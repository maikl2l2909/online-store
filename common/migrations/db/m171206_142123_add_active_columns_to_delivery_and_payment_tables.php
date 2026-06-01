<?php

use yii\db\Migration;

class m171206_142123_add_active_columns_to_delivery_and_payment_tables extends Migration
{
    public function up()
    {
        $this->addColumn('{{%delivery}}', 'active', $this->boolean()->defaultValue(true));
        $this->addColumn('{{%payment}}', 'active', $this->boolean()->defaultValue(true));
    }
    
    public function down()
    {
        $this->dropColumn('{{%delivery}}', 'active');
        $this->dropColumn('{{%payment}}', 'active');
    }
}
