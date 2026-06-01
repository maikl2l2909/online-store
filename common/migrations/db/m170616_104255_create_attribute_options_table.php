<?php

use yii\db\Migration;

/**
 * Handles the creation of table `attribute_options`.
 */
class m170616_104255_create_attribute_options_table extends Migration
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
        $this->createTable('{{%attribute_options}}', [
            'id' => $this->primaryKey(),
            'attribute_id' => $this->integer()->notNull(),
            'value' => $this->string()->notNull(),
        ], $tableOptions);

        $this->createIndex('idx-attribute_options_attribute_id', '{{%attribute_options}}', 'attribute_id');
        $this->addForeignKey('fk-attribute_options_attribute', '{{%attribute_options}}', 'attribute_id', '{{%attribute}}', 'id', 'cascade', 'cascade');
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropTable('attribute_options');
    }
}
