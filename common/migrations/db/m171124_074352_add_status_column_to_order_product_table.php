<?php

use yii\db\Migration;

use common\enums\OrderProductStatus;

class m171124_074352_add_status_column_to_order_product_table extends Migration
{
    public function up()
    {
        $this->addColumn('{{%order_product}}', 'status', $this->integer()->defaultValue(OrderProductStatus::ACTIVE)->comment('Статус товарной позиции (могут дополняться): 1 — активна, 2 — отменена'));
    }
    
    public function down()
    {
        $this->dropColumn('{{%order_product}}', 'status');
    }
}
