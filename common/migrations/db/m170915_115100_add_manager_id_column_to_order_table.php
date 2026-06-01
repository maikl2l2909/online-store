<?php

use yii\db\Migration;

class m170915_115100_add_manager_id_column_to_order_table extends Migration
{
    public function up()
    {
        $this->addColumn('{{%order}}', 'manager_id', $this->integer()->defaultValue(null));
        // $this->createIndex('idx-order_manager_id', '{{%order}}', 'manager_id');
        // $this->addForeignKey('fk-order_manager_id', '{{%order}}', 'manager_id', '{{%user}}', 'id', 'cascade', 'cascade');
    }
    
    public function down()
    {
        $this->dropColumn('{{%order}}', 'manager_id');
    }
}
