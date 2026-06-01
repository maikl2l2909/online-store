<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%archived_order}}`.
 */
class m190426_063456_create_archived_order_table extends Migration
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

        $this->createTable('{{%archived_order}}', [
            'id' => $this->primaryKey(),
            'order_id' => $this->integer(),
            'order_archive_reason_id' => $this->integer(),
            'created_at' => $this->integer(),
            'created_by' => $this->integer(),
        ], $tableOptions);

        $this->createIndex('idx-archived_order-order_id', '{{%archived_order}}', 'order_id');
        $this->createIndex('idx-archived_order-order_archive_reason_id', '{{%archived_order}}', 'order_archive_reason_id');

        $this->addForeignKey('fk-archived_order-order_id', '{{%archived_order}}', 'order_id', '{{%order}}', 'id');
        $this->addForeignKey('fk-archived_order-order_archive_reason_id', '{{%archived_order}}', 'order_archive_reason_id', '{{%order_archive_reason}}', 'id');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%archived_order}}');
    }
}
