<?php

class m180829_121033_create_junction_table_for_product_and_category_tables extends \yii\db\Migration
{
    public function up()
    {
        $this->createTable('{{%product_category}}', [
            'product_id' => $this->integer(),
            'category_id' => $this->integer(),
            'PRIMARY KEY(product_id, category_id)',
        ]);
        
        $this->createIndex('idx-product_category-product_id', '{{%product_category}}', 'product_id');
        $this->createIndex('idx-product_category-category_id', '{{%product_category}}', 'category_id');
        
        $this->addForeignKey('fk-product_category-product_id', '{{%product_category}}', 'product_id', '{{%product}}', 'id');
        $this->addForeignKey('fk-product_category-category_id', '{{%product_category}}', 'category_id', '{{%category}}', 'id');
    }
    
    public function down()
    {
        $this->dropTable('{{%product_category}}');
    }
}
