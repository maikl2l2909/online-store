<?php

use yii\db\Migration;

class m180621_094506_create_not_received_orders_table extends Migration
{
    public function up()
    {
        $this->createTable('{{%not_received_orders_statistic}}', [
            'id' => $this->primaryKey(),
            'date' => $this->date()->notNull()->unique(),
            'coefficient' => $this->float()->defaultValue(0),
        ]);
    }
    
    public function down()
    {
        $this->dropTable('{{%not_received_orders_statistic}}');
    }
}
