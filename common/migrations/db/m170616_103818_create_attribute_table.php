<?php

use yii\db\Migration;

/**
 * Handles the creation of table `attribute`.
 */
class m170616_103818_create_attribute_table extends Migration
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
        $this->createTable('{{%attribute}}', [
            'id' => $this->primaryKey(),
            'attribute_type_id' => $this->integer()->notNull(),
            'name' => $this->string()->notNull(),
            'slug' => $this->string(150)->notNull(),
            'unit' => $this->string(30),
            'required' => $this->boolean(),
            'description' => $this->text(),
        ], $tableOptions);

        $this->createIndex('idx-attribute_attribute_type_id', '{{%attribute}}', 'attribute_type_id');
        $this->addForeignKey('fk-attribute_attribute_type', '{{%attribute}}', 'attribute_type_id', '{{%attribute_type}}', 'id', 'cascade', 'cascade');
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropTable('attribute');
    }
}
