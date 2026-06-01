<?php

use yii\db\Migration;

class m170829_134245_add_surcharge_columns_to_brand_table extends Migration
{
    public function up()
    {
        // retail
        $this->addColumn('{{%brand}}', 'retail_absolute_surcharge', $this->decimal(8, 2)->defaultValue(null)->comment('Абсолютная надбавка для розницы, $'));
        $this->addColumn('{{%brand}}', 'retail_relative_surcharge', $this->integer()->defaultValue(null)->comment('Относительная надбавка для розницы, %'));
        $this->addColumn('{{%brand}}', 'retail_surcharge_status', $this->smallInteger()->defaultValue(0)->comment('Статус розничной надбавки'));
        
        // wholesale
        $this->addColumn('{{%brand}}', 'wholesale_absolute_surcharge', $this->decimal(8, 2)->defaultValue(null)->comment('Абсолютная надбавка для опта, $'));
        $this->addColumn('{{%brand}}', 'wholesale_relative_surcharge', $this->integer()->defaultValue(null)->comment('Относительная надбавка для опта, %'));
        $this->addColumn('{{%brand}}', 'wholesale_surcharge_status', $this->smallInteger()->defaultValue(0)->comment('Статус оптовой надбавки'));
    }

    public function down()
    {
        $this->dropColumn('{{%brand}}', 'retail_relative_surcharge');
        $this->dropColumn('{{%brand}}', 'retail_absolute_surcharge');
        $this->dropColumn('{{%brand}}', 'retail_surcharge_status');
        $this->dropColumn('{{%brand}}', 'wholesale_relative_surcharge');
        $this->dropColumn('{{%brand}}', 'wholesale_absolute_surcharge');
        $this->dropColumn('{{%brand}}', 'wholesale_surcharge_status');
    }
}
