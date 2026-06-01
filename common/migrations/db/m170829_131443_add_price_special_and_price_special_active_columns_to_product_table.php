<?php

use yii\db\Migration;

class m170829_131443_add_price_special_and_price_special_active_columns_to_product_table extends Migration
{
    public function up()
    {
        $this->addColumn('{{%product}}', 'price_discount', $this->decimal(8, 2)->defaultValue(null)->comment('Цена со скидкой'));
        $this->addColumn('{{%product}}', 'price_discount_active', $this->boolean()->defaultValue(false)->comment('Показывать цену со скидкой'));
    }

    public function down()
    {
        $this->dropColumn('{{%product}}', 'price_discount');
        $this->dropColumn('{{%product}}', 'price_discount_active');
    }
}
