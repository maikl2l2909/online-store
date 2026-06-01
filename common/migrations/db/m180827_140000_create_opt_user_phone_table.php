<?php

use yii\db\Migration;

/**
 * Handles the creation of table `opt_user_phone`.
 */
class m180827_140000_create_opt_user_phone_table extends Migration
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

        $this->createTable('opt_user_phone', [
            'id' => $this->primaryKey(),
            'opt_user_id' => $this->integer(),
            'phone' => $this->string(),
        ], $tableOptions);

        $this->createIndex('idx-opt_user_phone_opt_user', '{{%opt_user_phone}}', 'opt_user_id');
        $this->addForeignKey('fk-user_phone_opt_user', '{{%opt_user_phone}}', 'opt_user_id', '{{%opt_user}}', 'id');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('opt_user_phone');
    }
}
