<?php

use yii\db\Migration;

class m180420_092244_replace_additional_columns_for_vendor_table extends Migration
{
    public function up()
    {
        $this->dropColumn('{{%vendor}}', 'country');
        $this->dropColumn('{{%vendor}}', 'city');
        $this->dropColumn('{{%vendor}}', 'neighbourhood');
        
        $this->addColumn('{{%vendor}}', 'country_id', $this->integer()->defaultValue(null));
        $this->addColumn('{{%vendor}}', 'city_id', $this->integer()->defaultValue(null));
        $this->addColumn('{{%vendor}}', 'neighbourhood_id', $this->integer()->defaultValue(null));
        
        $this->createIndex('idx-vendor-country_id', '{{%vendor}}', 'country_id');
        $this->addForeignKey('fk-vendor-country_id', '{{%vendor}}', 'country_id', '{{%country}}', 'id');
        
        $this->createIndex('idx-vendor-city_id', '{{%vendor}}', 'city_id');
        $this->addForeignKey('fk-vendor-city_id', '{{%vendor}}', 'city_id', '{{%city}}', 'id');
        
        $this->createIndex('idx-vendor-neighbourhood_id', '{{%vendor}}', 'neighbourhood_id');
        $this->addForeignKey('fk-vendor-neighbourhood_id', '{{%vendor}}', 'neighbourhood_id', '{{%neighbourhood}}', 'id');
    }
    
    public function down()
    {
        $this->addColumn('{{%vendor}}', 'country', $this->string()->defaultValue(null));
        $this->addColumn('{{%vendor}}', 'city', $this->string()->defaultValue(null));
        $this->addColumn('{{%vendor}}', 'neighbourhood', $this->string()->defaultValue(null));
    }
}
