<?php

use yii\db\Migration;

/**
 * Handles the creation of table `category`.
 */
class m170616_104352_create_category_table extends Migration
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
        $this->createTable('{{%category}}', [
            'id' => $this->primaryKey(),
            'product_type_id' => $this->integer()->notNull(),
            'parent_id' => $this->integer()->defaultValue(0),
            'slug' => $this->string(150)->notNull(),
            'name' => $this->string()->notNull(),
            'short_description' => $this->text(),
            'description' => $this->text(),
            'status' => $this->boolean(),
        ], $tableOptions);
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropTable('category');
    }
}
