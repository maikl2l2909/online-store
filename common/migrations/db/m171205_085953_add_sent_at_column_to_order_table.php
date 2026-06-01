<?php

use yii\db\Migration;

class m171205_085953_add_sent_at_column_to_order_table extends Migration
{
    public function up()
    {
        $this->addColumn('{{%order}}', 'sent_at', $this->integer()->defaultValue(null)->comment('Дата отправки заказа клиенту (заполняется при установке статуса "Товар отправлен клиенту")'));
    }
    
    public function down()
    {
        $this->dropColumn('{{%order}}', 'sent_at');
    }
}
