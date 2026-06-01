<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%filter_group}}`.
 */
class m200305_142703_create_filter_group_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%filter_group}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(255),
            'status' => $this->boolean(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%filter_group}}');
    }
}
