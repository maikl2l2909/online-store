<?php

use yii\db\Migration;

/**
 * Handles the creation of table `shipment`.
 */
class m180521_093156_create_shipment_table extends Migration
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

        $this->createTable('shipment', [
            'id' => $this->primaryKey(),
            'transporter_id' => $this->integer()->notNull(),
            'created_at' => $this->integer(),
        ], $tableOptions);

        $this->createIndex('idx-shipment_transporter_id', '{{%shipment}}', 'transporter_id');
        $this->addForeignKey('fk-shipment_transporter', '{{%shipment}}', 'transporter_id', '{{%transporter}}', 'id', 'cascade', 'cascade');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('shipment');
    }
}
