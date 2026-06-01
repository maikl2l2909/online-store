<?php

use yii\db\Migration;

/**
 * Handles adding vendor_status to table `order_product`.
 */
class m180227_072834_add_vendor_status_column_to_order_product_table extends Migration
{
    /**
     * @inheritdoc
     */
    public function up()
    {
        $this->addColumn('{{%order_product}}', 'vendor_status', $this->integer()->defaultValue(null)->comment('Статус поставщика'));
        $this->addColumn('{{%order_product}}', 'vendor_comment', $this->text()->defaultValue(null)->comment('Комментарий поставщика'));
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropColumn('{{%order_product}}', 'vendor_status');
        $this->dropColumn('{{%order_product}}', 'vendor_comment');
    }
}
