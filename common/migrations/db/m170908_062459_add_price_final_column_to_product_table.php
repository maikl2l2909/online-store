<?php

use yii\db\Migration;

class m170908_062459_add_price_final_column_to_product_table extends Migration
{
    public function up()
    {
        $this->addColumn(
            '{{%product}}',
            'price_retail_final',
            $this
                ->decimal(8, 2)
                ->defaultValue(null)
                ->comment('Финальная цена для розницы')
        );
        
        $this->addColumn(
            '{{%product}}',
            'price_wholesale_final',
            $this
                ->decimal(8, 2)
                ->defaultValue(null)
                ->comment('Финальная цена для опта')
        );
    }

    public function down()
    {
        $this->dropColumn('{{%product}}', 'price_retail_final');
        $this->dropColumn('{{%product}}', 'price_wholesale_final');
    }
}
