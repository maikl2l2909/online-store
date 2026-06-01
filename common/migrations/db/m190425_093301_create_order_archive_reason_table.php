<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%order_archive_reason}}`.
 */
class m190425_093301_create_order_archive_reason_table extends Migration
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

        $this->createTable('{{%order_archive_reason}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(),
            'active' => $this->boolean()->defaultValue(null),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer()
        ], $tableOptions);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%order_archive_reason}}');
    }
}
