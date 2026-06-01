<?php

use yii\db\Migration;

class m170918_062954_add_score_column_to_product_table extends Migration
{
    public function up()
    {
        $this->addColumn('{{%product}}', 'score', $this->integer()->defaultValue(null)->comment('Релевантность товара (участвует в сортировке)'));
    }

    public function down()
    {
        $this->dropColumn('{{%product}}', 'score');
    }
}
