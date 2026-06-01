<?php

use yii\db\Migration;

class m180221_112102_create_instagram_update_history_table extends Migration
{
    public function up()
    {
        $this->createTable('{{%instagram_update_history}}', [
            'id' => $this->primaryKey(),
            'time' => $this->integer()->notNull(),
        ]);
    }
    
    public function down()
    {
        $this->dropTable('{{%instagram_update_history}}');
    }
}
