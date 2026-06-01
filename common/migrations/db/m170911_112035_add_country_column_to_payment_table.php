<?php

use yii\db\Migration;

class m170911_112035_add_country_column_to_payment_table extends Migration
{
    public function up()
    {
        $this->addColumn('{{%payment}}', 'country', $this->integer()->defaultValue(null));
    }
    
    public function down()
    {
        $this->dropColumn('{{%payment}}', 'country');
    }
}
