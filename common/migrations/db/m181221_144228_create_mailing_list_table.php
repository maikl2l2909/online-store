<?php

use yii\db\Migration;

/**
 * Handles the creation of table `mailing_list`.
 */
class m181221_144228_create_mailing_list_table extends Migration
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

        $this->createTable('mailing_list', [
            'id' => $this->primaryKey(),
            'email' => $this->string(),
        ], $tableOptions);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('mailing_list');
    }
}
