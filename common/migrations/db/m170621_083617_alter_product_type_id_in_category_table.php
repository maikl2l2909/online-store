<?php

use yii\db\Migration;

class m170621_083617_alter_product_type_id_in_category_table extends Migration
{
    public function safeUp()
    {
        $this->alterColumn('{{%category}}', 'product_type_id', $this->integer()->defaultValue(0));
    }
}
