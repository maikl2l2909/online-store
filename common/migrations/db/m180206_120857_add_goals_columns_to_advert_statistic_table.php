<?php

use yii\db\Migration;

class m180206_120857_add_goals_columns_to_advert_statistic_table extends Migration
{
    public function up()
    {
        $this->addColumn('{{%advert_statistic}}', 'google_adwords_goals_ga', $this->integer()->unsigned()->defaultValue(0));
        $this->addColumn('{{%advert_statistic}}', 'google_adwords_goals_ym', $this->integer()->unsigned()->defaultValue(0));
        $this->addColumn('{{%advert_statistic}}', 'yandex_direct_goals_ga', $this->integer()->unsigned()->defaultValue(0));
        $this->addColumn('{{%advert_statistic}}', 'yandex_direct_goals_ym', $this->integer()->unsigned()->defaultValue(0));
        $this->renameColumn('{{%advert_statistic}}', 'yandex_direct_rate', 'yandex_direct_rates');
    }
    
    public function down()
    {
        $this->dropColumn('{{%advert_statistic}}', 'google_adwords_goals_ga');
        $this->dropColumn('{{%advert_statistic}}', 'google_adwords_goals_ym');
        $this->dropColumn('{{%advert_statistic}}', 'yandex_direct_goals_ga');
        $this->dropColumn('{{%advert_statistic}}', 'yandex_direct_goals_ym');
        $this->renameColumn('{{%advert_statistic}}', 'yandex_direct_rates', 'yandex_direct_rate');
    }
}
