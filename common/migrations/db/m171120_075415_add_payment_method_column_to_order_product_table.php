<?php

use yii\db\Migration;

use common\enums\PaymentMethod;

/**
 * Handles adding payment_method to table `order_product`.
 */
class m171120_075415_add_payment_method_column_to_order_product_table extends Migration
{
    /**
     * @inheritdoc
     */
    public function up()
    {
        $this->addColumn('{{%order_product}}', 'payment_method', $this->integer()->defaultValue(PaymentMethod::CASHLESS_PAYMENT)->comment('Тип платежа: 1 — безналичный, 2 — наличный'));
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropColumn('{{%order_product}}', 'payment_method');
    }
}
