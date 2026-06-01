<?php

use yii\db\Migration;

/**
 * Handles adding delivery_cost_ru to table `order`.
 */
class m171207_122551_add_delivery_cost_ru_column_to_order_table extends Migration
{
    /**
     * @inheritdoc
     */
    public function up()
    {
        $this->addColumn('{{%order}}', 'delivery_cost_ru', $this->decimal(8,2)->defaultValue(null)->after('delivery_cost')->comment('Стоимость доставки (РФ)'));
        $this->addColumn('{{%order}}', 'delivery_cost_by', $this->decimal(8,2)->defaultValue(null)->after('delivery_cost_ru')->comment('Стоимость доставки (РБ)'));
        $this->addColumn('{{%order}}', 'delivery_cost_us', $this->decimal(8,2)->defaultValue(null)->after('delivery_cost_by')->comment('Стоимость доставки (USD)'));
        $this->addColumn('{{%order}}', 'delivery_cost_total', $this->decimal(8,2)->defaultValue(null)->after('delivery_cost_us')->comment('Реальная стоимость доставки (USD)'));
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropColumn('{{%order}}', 'delivery_cost_ru');
        $this->dropColumn('{{%order}}', 'delivery_cost_by');
        $this->dropColumn('{{%order}}', 'delivery_cost_us');
        $this->dropColumn('{{%order}}', 'delivery_cost_total');
    }
}
