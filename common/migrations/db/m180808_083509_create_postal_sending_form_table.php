<?php

use yii\db\Migration;

/**
 * Handles the creation of table `sending_form`.
 */
class m180808_083509_create_postal_sending_form_table extends Migration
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

        $this->createTable('postal_sending_form', [
            'id' => $this->primaryKey(),
            'order_id' => $this->integer()->notNull(),
            'barcode' => $this->string(),
            'created_at' => $this->integer(),
        ], $tableOptions);

        $this->createIndex('idx-postal_sending_form_order_id', '{{%postal_sending_form}}', 'order_id');
        $this->addForeignKey('fk-postal_sending_form_order', '{{%postal_sending_form}}', 'order_id', '{{%order}}', 'id');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('postal_sending_form');
    }
}
