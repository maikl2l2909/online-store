<?php

class m181018_064042_create_website_review_table extends \yii\db\Migration
{
    public function up()
    {
        $this->createTable('website_review', [
            'id' => $this->primaryKey(),
            'name' => $this->string(30)->notNull(),
            'phone' => $this->string(20)->notNull(),
            'content' => $this->text()->notNull(),
            'active' => $this->boolean(),
            'ip' => 'varbinary(16)',
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);
    }
    
    public function down()
    {
        $this->dropTable('website_review');
    }
}
