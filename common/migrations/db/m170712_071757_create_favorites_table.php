<?php

use yii\db\Migration;

class m170712_071757_create_favorites_table extends Migration
{
    public function up()
    {
        $this->createTable('{{%favorites}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'product_id' => $this->integer()->notNull(),
        ]);
        
        $this->createIndex('idx-favorites-user_id', '{{%favorites}}', 'user_id');
        $this->addForeignKey('fk-favorites-user_id', '{{%favorites}}', 'user_id', '{{%user}}', 'id', 'CASCADE', 'CASCADE');
        
        $this->createIndex('idx-favorites-product_id', '{{%favorites}}', 'product_id');
        $this->addForeignKey('fk-favorites-product_id', '{{%favorites}}', 'product_id', '{{%product}}', 'id', 'CASCADE', 'CASCADE');
    }
    
    public function down()
    {
        $this->dropTable('{{%favorites}}');
    }
}
