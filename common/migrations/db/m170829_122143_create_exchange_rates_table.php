<?php

use yii\db\Migration;

class m170829_122143_create_exchange_rates_table extends Migration
{
    public function up()
    {
        $this->createTable('{{%exchange_rates}}', [
            'id' => $this->primaryKey(),
            'code' => $this->char(3)->notNull(),
            'name' => $this->string()->notNull(),
            'value' => $this->decimal(8, 4)->notNull(),
        ]);
        
        $this->batchInsert('{{%exchange_rates}}', ['code', 'name', 'value'], [
            ['BYN', 'Белорусский рубль', 1.9224],
            ['RUB', 'Российский рубль', 58.5320],
            ['UAH', 'Украинская гривна', 25.4330],
            ['KZT', 'Казахстанский тенге', 335.44],
        ]);
    }
    
    public function down()
    {
        $this->dropTable('{{%exchange_rates}}');
    }
}
