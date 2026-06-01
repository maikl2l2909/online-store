<?php

use yii\db\Migration;

class m180122_063855_create_yandex_direct_update_history_table extends Migration
{
    public function up()
    {
        $this->createTable('{{%yandex_direct_update_history}}', [
            'id' => $this->primaryKey(),
            'time' => $this->integer()->notNull(),
        ]);
    }
    
    public function down()
    {
        $this->dropTable('{{%yandex_direct_update_history}}');
    }
}
