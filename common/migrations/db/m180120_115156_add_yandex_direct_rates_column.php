<?php

use yii\db\Migration;

/**
 * Class m180120_115156_add_yandex_direct_rates_column
 */
class m180120_115156_add_yandex_direct_rates_column extends Migration
{
    public function up()
    {
        $this->addColumn('{{%advert_statistic}}', 'yandex_direct_rate', $this->decimal(8, 4)->defaultValue(0.0000));
    }
    
    public function down()
    {
        $this->dropColumn('{{%advert_statistic}}', 'yandex_direct_rate');
    }
}
