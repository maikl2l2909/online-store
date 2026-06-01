<?php

use yii\db\Migration;

class m180510_092039_create_events_table extends Migration
{
    public function up()
    {
        $tableOptions = null;
        
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable('{{%events}}', [
            'id' => $this->primaryKey(),
            'element_id' => $this->integer()->notNull(),
            'element_type' => $this->integer()->notNull(),
            'event_type' => $this->integer()->notNull(),
            'message' => $this->string(),
            'details_json' => $this->text(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
        ], $tableOptions);
    }
    
    public function down()
    {
        $this->dropTable('{{%events}}');
    }
}
