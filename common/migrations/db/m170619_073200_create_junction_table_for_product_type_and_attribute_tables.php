<?php

use yii\db\Migration;

class m170619_073200_create_junction_table_for_product_type_and_attribute_tables extends Migration
{
    public function up()
    {
        $this->createTable('{{%product_type_attribute}}', [
            'product_type_id' => $this->integer(),
            'attribute_id'    => $this->integer(),
            'PRIMARY KEY(product_type_id, attribute_id)',
        ]);
        
        $this->createIndex('idx-product_type_attribute-product_type_id', 'product_type_attribute', 'product_type_id');
        $this->addForeignKey('fk-product_type_attribute-product_type_id', 'product_type_attribute', 'product_type_id', 'product_type', 'id', 'CASCADE');
        
        $this->createIndex('idx-product_type_attribute-attribute_id', 'product_type_attribute', 'attribute_id');        
        $this->addForeignKey('fk-product_type_attribute-attribute_id', 'product_type_attribute', 'attribute_id', 'attribute', 'id', 'CASCADE');
    }
}
