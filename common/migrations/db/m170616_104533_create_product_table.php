<?php

use yii\db\Migration;

/**
 * Handles the creation of table `product`.
 */
class m170616_104533_create_product_table extends Migration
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
        $this->createTable('{{%product}}', [
            'id' => $this->primaryKey(),
            'category_id' => $this->integer()->notNull(),
            'brand_id' => $this->integer()->notNull(),
            'vendor_id' => $this->integer(),
            'sku' => $this->string(100),
            'name' => $this->string()->notNull(),
            'slug' => $this->string()->notNull(),
            'price' => $this->decimal(19,3),
            'description' => $this->text(),
            'status' => $this->boolean(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
        ], $tableOptions);

        $this->createIndex('idx-product_category_id', '{{%product}}', 'category_id');
        $this->createIndex('idx-product_brand_id', '{{%product}}', 'brand_id');

        $this->addForeignKey('fk-product_category', '{{%product}}', 'category_id', '{{%category}}', 'id', 'cascade', 'cascade');
        $this->addForeignKey('fk-product_brand', '{{%product}}', 'brand_id', '{{%brand}}', 'id', 'cascade', 'cascade');
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropTable('product');
    }
}
