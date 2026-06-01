<?php

use yii\db\Migration;

/**
 * Handles the creation of table `print_condition`.
 */
class m180525_091027_create_print_condition_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('print_condition', [
            'id' => $this->primaryKey(),
            'shipment_id' => $this->integer(),
            'order_id' => $this->integer(),
            'print_status' => $this->boolean()->defaultValue(false),
        ], $tableOptions);

        $this->createIndex('idx-print_condition_shipment_id', '{{%print_condition}}', 'shipment_id');
        $this->addForeignKey('fk-print_condition_shipment', '{{%print_condition}}', 'shipment_id', '{{%shipment}}', 'id');

        $this->createIndex('idx-print_condition_order_id', '{{%print_condition}}', 'order_id');
        $this->addForeignKey('fk-print_condition_order', '{{%print_condition}}', 'order_id', '{{%order}}', 'id');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('print_condition');
    }
}
