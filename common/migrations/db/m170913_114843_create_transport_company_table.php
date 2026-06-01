<?php

use yii\db\Migration;

class m170913_114843_create_transport_company_table extends Migration
{
    public function up()
    {
        $tableOptions = null;
        
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }
        
        $this->createTable('{{%transport_company}}', [
            'id'   => $this->primaryKey(),
            'name' => $this->string()->notNull(),
        ], $tableOptions);
        
        $this->batchInsert('{{%transport_company}}', ['name'], [
            ['ДПД'],
            ['СДЭК'],
            ['Белпочта'],
            ['Почта России'],
        ]);
    }
    
    public function down()
    {
        $this->dropTable('{{%transport_company}}');
    }
}
