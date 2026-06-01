<?php

use yii\db\Migration;

class m180130_094234_create_google_adwords_update_history_table extends Migration
{
    public function up()
    {
        $this->createTable('{{%google_adwords_update_history}}', [
            'id' => $this->primaryKey(),
            'time' => $this->integer()->notNull(),
        ]);
    }
    
    public function down()
    {
        $this->dropTable('{{%google_adwords_update_history}}');
    }
}
