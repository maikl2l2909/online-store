<?php

use yii\db\Migration;

/**
 * Class m191021_064352_add_shipping_compensation_cdek_row_to_key_storage_table
 */
class m191021_064352_add_shipping_compensation_cdek_row_to_key_storage_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->insert('key_storage_item', [
            'key' => 'shipping_compensation_cdek',
            'value' => 130,
            'comment' => 'Компенсация доставки cdek 130 RUB'
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->delete('key_storage_item', "key_storage_item.key = 'shipping_compensation_cdek'");
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m191021_064352_add_shipping_compensation_cdek_row_to_key_storage_table cannot be reverted.\n";

        return false;
    }
    */
}
