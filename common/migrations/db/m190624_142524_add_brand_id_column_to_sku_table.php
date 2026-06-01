<?php

use yii\db\Migration;

/**
 * Handles adding brand_id to table `{{%sku}}`.
 */
class m190624_142524_add_brand_id_column_to_sku_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('sku', 'brand_id', $this->integer());

        $this->createIndex('fk_sku_brand_id', '{{%sku}}', 'brand_id');
        $this->addForeignKey('fk_sku_brand', '{{%sku}}', 'brand_id', '{{%brand}}', 'id');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('sku', 'brand_id');
    }
}
