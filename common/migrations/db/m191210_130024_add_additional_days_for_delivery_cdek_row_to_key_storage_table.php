<?php

use yii\db\Migration;

/**
 * Class m191210_130024_add_additional_days_for_delivery_cdek_row_to_key_storage_table
 */
class m191210_130024_add_additional_days_for_delivery_cdek_row_to_key_storage_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->insert('key_storage_item', [
            'key' => 'additional_days_min_for_delivery_cdek',
            'value' => 0,
            'comment' => '+ дней к минимальному сроку доставки cdek'
        ]);

        $this->insert('key_storage_item', [
            'key' => 'additional_days_max_for_delivery_cdek',
            'value' => 0,
            'comment' => '+ дней к максимальному сроку доставки cdek'
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->delete('key_storage_item', "key_storage_item.key = 'additional_days_min_for_delivery_cdek'");
        $this->delete('key_storage_item', "key_storage_item.key = 'additional_days_max_for_delivery_cdek'");
    }
}
