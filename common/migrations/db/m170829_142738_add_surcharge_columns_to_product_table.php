<?php

use yii\db\Migration;

class m170829_142738_add_surcharge_columns_to_product_table extends Migration
{
    public function up()
    {
        // retail
        $this->addColumn('{{%product}}', 'retail_absolute_surcharge', $this->decimal(8, 2)->defaultValue(null)->comment('Абсолютная надбавка для розницы, $'));
        $this->addColumn('{{%product}}', 'retail_relative_surcharge', $this->integer()->defaultValue(null)->comment('Относительная надбавка для розницы, %'));
        $this->addColumn('{{%product}}', 'retail_surcharge_status', $this->smallInteger()->defaultValue(0)->comment('Статус розничной надбавки'));
        
        // wholesale
        $this->addColumn('{{%product}}', 'wholesale_absolute_surcharge', $this->decimal(8, 2)->defaultValue(null)->comment('Абсолютная надбавка для опта, $'));
        $this->addColumn('{{%product}}', 'wholesale_relative_surcharge', $this->integer()->defaultValue(null)->comment('Относительная надбавка для опта, %'));
        $this->addColumn('{{%product}}', 'wholesale_surcharge_status', $this->smallInteger()->defaultValue(0)->comment('Статус оптовой надбавки'));
    }

    public function down()
    {
        $this->dropColumn('{{%product}}', 'retail_relative_surcharge');
        $this->dropColumn('{{%product}}', 'retail_absolute_surcharge');
        $this->dropColumn('{{%product}}', 'retail_surcharge_status');
        $this->dropColumn('{{%product}}', 'wholesale_relative_surcharge');
        $this->dropColumn('{{%product}}', 'wholesale_absolute_surcharge');
        $this->dropColumn('{{%product}}', 'wholesale_surcharge_status');
    }
}
