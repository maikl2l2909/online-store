<?php

class m181017_122634_add_phone_and_ip_columns extends \yii\db\Migration
{
    public function up()
    {
        $this->addColumn('review', 'phone', 'varchar(20)');
        $this->addColumn('review', 'ip', 'varbinary(16)');
    }
    
    public function down()
    {
        $this->dropColumn('review', 'phone');
        $this->dropColumn('review', 'ip');
    }
}
