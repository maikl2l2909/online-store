<?php

use yii\db\Migration;

class m170911_112207_add_country_column_to_delivery_table extends Migration
{
    public function up()
    {
        $this->addColumn('{{%delivery}}', 'country', $this->integer()->defaultValue(null));
    }
    
    public function down()
    {
        $this->dropColumn('{{%delivery}}', 'country');
    }
}
