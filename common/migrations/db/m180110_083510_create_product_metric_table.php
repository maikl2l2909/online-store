<?php

use yii\db\Migration;

class m180110_083510_create_product_metric_table extends Migration
{
    public function up()
    {
        $this->createTable('{{%product_metric}}', [
            'id' => $this->primaryKey(),
            'date' => $this->date()->notNull(),
            'product_id' => $this->integer()->notNull(),
            'impressions' => $this->integer()->unsigned()->defaultValue(0),
            'transitions' => $this->integer()->unsigned()->defaultValue(0),
        ]);
        
        $this->createIndex('idx-product_metric-product_id', '{{%product_metric}}', 'product_id');
        $this->addForeignKey('fk-product_metric-product_id', '{{%product_metric}}', 'product_id', '{{%product}}', 'id');
    }
    
    public function down()
    {
        $this->dropTable('{{%product_metric}}');
    }
}
