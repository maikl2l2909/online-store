<?php

use yii\db\Migration;

/**
 * Handles adding conversion to table `product`.
 */
class m171207_062140_add_conversion_column_to_product_table extends Migration
{
    /**
     * @inheritdoc
     */
    public function up()
    {
        $this->addColumn('{{%product}}', 'conversion', $this->float()->defaultValue(0)->comment('Отношение переходов в карточку к кол-ву заказов с этой моделью, %'));
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropColumn('{{%product}}', 'conversion');
    }
}
