<?php

use yii\db\Migration;

use common\enums\CourierStatus;

/**
 * Handles adding courier_status_and_courier_comment to table `order_product`.
 */
class m171116_132021_add_courier_status_and_courier_comment_columns_to_order_product_table extends Migration
{
    /**
     * @inheritdoc
     */
    public function up()
    {
        $this->addColumn('{{%order_product}}', 'courier_status', $this->integer()->defaultValue(CourierStatus::IN_PROCESSING));
        $this->addColumn('{{%order_product}}', 'courier_comment', $this->text()->defaultValue(null));
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropColumn('{{%order_product}}', 'courier_status');
        $this->dropColumn('{{%order_product}}', 'courier_comment');
    }
}
