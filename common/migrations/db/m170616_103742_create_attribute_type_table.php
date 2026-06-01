<?php

use yii\db\Migration;

/**
 * Handles the creation of table `attribute_type`.
 */
class m170616_103742_create_attribute_type_table extends Migration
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
        $this->createTable('{{%attribute_type}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull(),
        ], $tableOptions);

        $this->insert('{{%attribute_type}}', [
            'name' => 'input'
        ]);
        $this->insert('{{%attribute_type}}', [
            'name' => 'textarea'
        ]);
        $this->insert('{{%attribute_type}}', [
            'name' => 'checkbox'
        ]);
        $this->insert('{{%attribute_type}}', [
            'name' => 'radio'
        ]);
        $this->insert('{{%attribute_type}}', [
            'name' => 'select'
        ]);
        $this->insert('{{%attribute_type}}', [
            'name' => 'multiselect'
        ]);
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropTable('attribute_type');
    }
}
