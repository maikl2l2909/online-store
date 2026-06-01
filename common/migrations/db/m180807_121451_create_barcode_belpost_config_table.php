<?php

use yii\db\Migration;

/**
 * Handles the creation of table `barcode_belpost_config`.
 */
class m180807_121451_create_barcode_belpost_config_table extends Migration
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

        $this->createTable('barcode_belpost_config', [
            'id' => $this->primaryKey(),
            'barcode_current' => $this->string(),
            'barcode_last' => $this->string(),
        ], $tableOptions);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('barcode_belpost_config');
    }
}
