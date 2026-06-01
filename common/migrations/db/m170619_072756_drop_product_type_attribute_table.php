<?php

use yii\db\Migration;

class m170619_072756_drop_product_type_attribute_table extends Migration
{
    public function up()
    {
        $this->dropTable('product_type_attribute');
    }
}
