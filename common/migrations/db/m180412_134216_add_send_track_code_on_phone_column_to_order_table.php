<?php

use yii\db\Migration;

class m180412_134216_add_send_track_code_on_phone_column_to_order_table extends Migration
{
    public function up()
    {
        $this->addColumn('{{%order}}', 'send_track_code_by_sms', $this->boolean()->defaultValue(false));
    }
    
    public function down()
    {
        $this->dropColumn('{{%order}}', 'send_track_code_by_sms');
    }
}
