<?php

use yii\db\Migration;

/**
 * Class m180420_090549_add_additional_tables_for_vendor_table
 */
class m180420_090549_add_additional_tables_for_vendor_table extends Migration
{
    public function up()
    {
        $tableOptions = null;
        
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable('country', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull(),
            'created_at' => $this->integer()->defaultValue(null),
            'updated_at' => $this->integer()->defaultValue(null),
            'created_by' => $this->integer()->defaultValue(null),
            'updated_by' => $this->integer()->defaultValue(null),
        ], $tableOptions);
        
        $this->createTable('city', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull(),
            'country_id' => $this->integer()->notNull(),
            'created_at' => $this->integer()->defaultValue(null),
            'updated_at' => $this->integer()->defaultValue(null),
            'created_by' => $this->integer()->defaultValue(null),
            'updated_by' => $this->integer()->defaultValue(null),
        ], $tableOptions);
        
        $this->createIndex('idx-city-country_id', '{{%city}}', 'country_id');
        $this->addForeignKey('fk-city-country_id', '{{%city}}', 'country_id', '{{%country}}', 'id', 'CASCADE', 'CASCADE');
        
        $this->createTable('neighbourhood', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull(),
            'city_id' => $this->integer()->notNull(),
            'created_at' => $this->integer()->defaultValue(null),
            'updated_at' => $this->integer()->defaultValue(null),
            'created_by' => $this->integer()->defaultValue(null),
            'updated_by' => $this->integer()->defaultValue(null),
        ], $tableOptions);
        
        $this->createIndex('idx-neighbourhood-city_id', '{{%neighbourhood}}', 'city_id');
        $this->addForeignKey('fk-neighbourhood-city_id', '{{%neighbourhood}}', 'city_id', '{{%city}}', 'id', 'CASCADE', 'CASCADE');
    }
    
    public function down()
    {
        $this->dropTable('neighbourhood');
        $this->dropTable('city');
        $this->dropTable('country');
    }
}
