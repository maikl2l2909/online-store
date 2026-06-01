<?php

use yii\db\Migration;

/**
 * Handles the dropping of table `{{%barcode_pk_primary_key_from_sku}}`.
 */
class m190711_091219_drop_barcode_pk_primary_key_from_sku_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropForeignKey('{{%fk_sku_brand}}', 'sku');
        $this->dropForeignKey('{{%fk_sku_size}}', 'sku');
        $this->addPrimaryKey('brand-vendor_code-manufacturer_color-size_id-pk', 'sku', ['brand_id', 'vendor_code', 'manufacturer_color', 'size_id']);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropPrimaryKey('{{%brand-vendor_code-manufacturer_color-size_id-pk}}', 'sku');
    }
}
