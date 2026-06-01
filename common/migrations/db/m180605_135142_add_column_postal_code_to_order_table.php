<?php

use yii\db\Migration;

class m180605_135142_add_column_postal_code_to_order_table extends Migration
{
    public function up()
    {
        $this->addColumn('{{%order}}', 'postal_code', $this->integer(6));
    }
    
    public function down()
    {
        $this->dropColumn('{{%order}}', 'postal_code');
    }
}
