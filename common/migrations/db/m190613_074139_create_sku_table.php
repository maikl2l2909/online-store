<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%sku}}`.
 */
class m190613_074139_create_sku_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%sku}}', [
            'barcode' => $this->string(),
            'product_id' => $this->integer(),
            'vendor_code' => $this->string(),
            'manufacturer_color' => $this->string(),
            'size_id' => $this->integer(),
            'quantity_in_stock' => $this->integer(),
            'quantity_manufacturer' => $this->integer(),
        ], $tableOptions);

        $this->addPrimaryKey('barcode-pk', 'sku', ['barcode']);

        $this->createIndex('fk_sku_size_id', '{{%sku}}', 'size_id');
        $this->addForeignKey('fk_sku_size', '{{%sku}}', 'size_id', '{{%size}}', 'id');

        $this->createIndex('fk_sku_product_id', '{{%sku}}', 'product_id');
        $this->addForeignKey('fk_sku_product', '{{%sku}}', 'product_id', '{{%product}}', 'id');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%sku}}');
    }
}
