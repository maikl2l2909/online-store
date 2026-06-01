<?php

use yii\db\Migration;

class m180122_134828_add_orders_count_column_to_product_table extends Migration
{
    public function up()
    {
        $this->addColumn('{{%product}}', 'orders_count', $this->integer()->unsigned()->defaultValue(0)->comment('Количество заказов за последние 2 недели'));
    }
    
    public function down()
    {
        $this->dropColumn('{{%product}}', 'orders_count');
    }
}
