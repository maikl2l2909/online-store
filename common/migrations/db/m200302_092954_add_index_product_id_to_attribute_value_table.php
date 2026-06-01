<?php

use yii\db\Migration;

/**
 * Class m200302_092954_add_index_product_id_to_attribute_value_table
 */
class m200302_092954_add_index_product_id_to_attribute_value_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createIndex('product_id', 'attribute_value', ['product_id']);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex('product_id', 'attribute_value');
    }

}
