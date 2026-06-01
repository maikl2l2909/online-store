<?php

use yii\db\Migration;

/**
 * Handles the creation of table `banner_brand`.
 */
class m171019_065105_create_banner_brand_table extends Migration
{
    /**
     * @inheritdoc
     */
    public function up()
    {
        $tableOptions = null;

        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%banner_brand}}', [
            'id'        => $this->primaryKey(),
            'brandJson' => $this->text(),
            'status'    => $this->boolean()->defaultValue(false)->notNull(),
        ], $tableOptions);
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropTable('banner_brand');
    }
}
