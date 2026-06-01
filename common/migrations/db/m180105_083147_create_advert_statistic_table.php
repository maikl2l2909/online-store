<?php

use yii\db\Migration;

class m180105_083147_create_advert_statistic_table extends Migration
{
    public function up()
    {
        $tableOptions = null;
        
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable('{{%advert_statistic}}', [
            'id' => $this->primaryKey(),
            'date' => $this->date()->unique()->notNull(),
            'google_adwords_clicks' => $this->integer()->unsigned()->defaultValue(0),
            'google_adwords_cost' => $this->decimal(8, 2)->defaultValue(0.00),
            'yandex_direct_clicks' => $this->integer()->unsigned()->defaultValue(0),
            'yandex_direct_cost' => $this->decimal(8, 2)->defaultValue(0.00),
        ], $tableOptions);
    }
    
    public function down()
    {
        $this->dropTable('{{%advert_statistic}}');
    }
}
