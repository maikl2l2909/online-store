<?php

class m180918_115815_add_columns_to_user_profile_table extends \yii\db\Migration
{
    public function up()
    {
        $this->addColumn('user_profile', 'discounts_and_promotions', $this->boolean()->defaultValue(false));
        $this->addColumn('user_profile', 'waiting_list', $this->boolean()->defaultValue(false));
    }
    
    public function down()
    {
        $this->dropColumn('user_profile', 'discounts_and_promotions');
        $this->dropColumn('user_profile', 'waiting_list');
    }
}
