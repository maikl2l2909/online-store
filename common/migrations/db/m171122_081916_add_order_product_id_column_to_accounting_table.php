<?php

use yii\db\Migration;

class m171122_081916_add_order_product_id_column_to_accounting_table extends Migration
{
    public function up()
    {
        $this->addColumn('{{%accounting}}', 'order_product_id', $this->integer()->notNull()->after('product_id'));
    }
    
    public function down()
    {
        $this->dropColumn('{{%accounting}}', 'order_product_id');
    }
}
