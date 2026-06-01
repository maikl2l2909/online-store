<?php

use yii\db\Migration;

/**
 * Handles the creation of table `user_phone`.
 */
class m180903_140531_create_user_phone_table extends Migration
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

        $this->createTable('user_phone', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer(),
            'phone' => $this->string(),
        ], $tableOptions);

        $this->createIndex('idx-user_phone_user', '{{%user_phone}}', 'user_id');
        $this->addForeignKey('fk-user_phone_user', '{{%user_phone}}', 'user_id', '{{%user}}', 'id');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('user_phone');
    }
}
