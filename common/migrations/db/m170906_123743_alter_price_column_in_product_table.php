<?php

use yii\db\Migration;

class m170906_123743_alter_price_column_in_product_table extends Migration
{
    public function up()
    {
        $this->alterColumn('{{%product}}', 'price', $this->decimal(8, 2));
    }

    public function down()
    {
        $this->alterColumn('{{%product}}', 'price', $this->decimal(19, 3));
    }
}
