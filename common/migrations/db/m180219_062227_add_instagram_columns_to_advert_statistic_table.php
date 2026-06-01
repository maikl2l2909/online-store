<?php

use yii\db\Migration;

class m180219_062227_add_instagram_columns_to_advert_statistic_table extends Migration
{
    public function up()
    {
        $this->addColumn('{{%advert_statistic}}', 'instagram_clicks', $this->integer()->unsigned()->defaultValue(0));
        $this->addColumn('{{%advert_statistic}}', 'instagram_cost', $this->decimal(8, 2)->defaultValue(0.00));
        $this->addColumn('{{%advert_statistic}}', 'instagram_goals_ga', $this->integer()->unsigned()->defaultValue(0));
        $this->addColumn('{{%advert_statistic}}', 'instagram_goals_ym', $this->integer()->unsigned()->defaultValue(0));
    }
    
    public function down()
    {
        $this->dropColumn('{{%advert_statistic}}', 'instagram_clicks');
        $this->dropColumn('{{%advert_statistic}}', 'instagram_cost');
        $this->dropColumn('{{%advert_statistic}}', 'instagram_goals_ga');
        $this->dropColumn('{{%advert_statistic}}', 'instagram_goals_ym');
    }
}
