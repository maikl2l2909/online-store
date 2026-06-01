<?php

use yii\db\Migration;

class m180606_072841_add_renouncement_coefficient_column_to_product_and_vendor_tables extends Migration
{
    public function up()
    {
        $this->addColumn('{{%product}}', 'renouncement_coefficient', $this->float()->defaultValue(0));
        $this->addColumn('{{%vendor}}', 'renouncement_coefficient', $this->float()->defaultValue(0));
    }
    
    public function down()
    {
        $this->dropColumn('{{%vendor}}', 'renouncement_coefficient');
        $this->dropColumn('{{%product}}', 'renouncement_coefficient');
    }
}
