<?php

use yii\db\Migration;

/**
 * Handles the creation of table `product_color`.
 */
class m180613_140838_create_product_color_table extends Migration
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

        $this->createTable('product_color', [
            'id' => $this->primaryKey(),
            'product_id' => $this->integer(),
            'color_id' => $this->integer(),
        ], $tableOptions);

        $this->createIndex('idx-product_color-product_id', '{{%product_color}}', 'product_id');
        $this->createIndex('idx-product_color-color_id', '{{%product_color}}', 'color_id');

        $this->addForeignKey('fk-product_color-product_id', '{{%product_color}}', 'product_id', '{{%product}}', 'id');
        $this->addForeignKey('fk-product_color-color_id', '{{%product_color}}', 'color_id', '{{%color}}', 'id');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('product_color');
    }
}
