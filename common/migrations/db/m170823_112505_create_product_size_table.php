<?php

use yii\db\Migration;

/**
 * Handles the creation of table `product_size`.
 */
class m170823_112505_create_product_size_table extends Migration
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

        $this->createTable('{{%product_size}}', [
            'id' => $this->primaryKey(),
            'product_id' => $this->integer()->notNull(),
            'size_id' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex('idx-product_size_product_id', '{{%product_size}}', 'product_id');
        $this->addForeignKey('fk-product_size_product', '{{%product_size}}', 'product_id', '{{%product}}', 'id', 'cascade', 'cascade');

        $this->createIndex('idx-product_size_size_id', '{{%product_size}}', 'size_id');
        $this->addForeignKey('fk-product_size_size', '{{%product_size}}', 'size_id', '{{%size}}', 'id', 'cascade', 'cascade');
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropTable('product_size');
    }
}
