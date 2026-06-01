<?php

use yii\db\Migration;

class m171110_064024_add_impressions_and_transitions_columns_to_product_table extends Migration
{
    public function up()
    {
        $this->addColumn('{{%product}}', 'impressions', $this->integer()->unsigned()->defaultValue(0)->comment('Счётчик показов превью товара'));
        $this->addColumn('{{%product}}', 'transitions', $this->integer()->unsigned()->defaultValue(0)->comment('Счётчик переходов по превью товара'));
        $this->addColumn('{{%product}}', 'ctr', $this->float()->defaultValue(0)->comment('CTR товара'));
    }
    
    public function down()
    {
        $this->dropColumn('{{%product}}', 'impressions');
        $this->dropColumn('{{%product}}', 'transitions');
        $this->dropColumn('{{%product}}', 'ctr');
    }
}
