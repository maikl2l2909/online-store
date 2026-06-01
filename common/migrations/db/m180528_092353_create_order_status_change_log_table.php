<?php

use yii\db\Migration;

class m180528_092353_create_order_status_change_log_table extends Migration
{
    public function up()
    {
        $this->createTable('{{%order_status_change_log}}', [
            'id' => $this->primaryKey(),
            'order_id' => $this->integer()->notNull(),
            'current_order_status_id' => $this->integer()->notNull(),
            'previous_order_status_id' => $this->integer()->defaultValue(null),
            'changed_at' => $this->integer()->notNull(),
        ]);
        
        $this->createIndex('idx-order_status_change_log-order_id', '{{%order_status_change_log}}', 'order_id');
        $this->createIndex('idx-order_status_change_log-current_order_status_id', '{{%order_status_change_log}}', 'current_order_status_id');
        $this->createIndex('idx-order_status_change_log-previous_order_status_id', '{{%order_status_change_log}}', 'previous_order_status_id');
        
        $this->addForeignKey('fk-order_status_change_log-order_id', '{{%order_status_change_log}}', 'order_id', '{{%order}}', 'id');
        $this->addForeignKey('fk-order_status_change_log-current_order_status_id', '{{%order_status_change_log}}', 'current_order_status_id', '{{%order_status}}', 'id');
        $this->addForeignKey('fk-order_status_change_log-previous_order_status_id', '{{%order_status_change_log}}', 'previous_order_status_id', '{{%order_status}}', 'id');
    }
    
    public function down()
    {
        $this->dropTable('{{%order_status_change_log}}');
    }
}
