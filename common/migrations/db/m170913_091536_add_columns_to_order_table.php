<?php

use yii\db\Migration;

class m170913_091536_add_columns_to_order_table extends Migration
{
    public function up()
    {
        $this->addColumn('{{%order}}', 'price_type',           $this->smallInteger(1)->defaultValue(null)->comment('Тип цены на момент заказа'));
        $this->addColumn('{{%order}}', 'currency_code',        $this->char(3)->defaultValue(null)->comment('Буквенный код валюты на момент заказа'));
        $this->addColumn('{{%order}}', 'currency_rate',        $this->money(8, 4)->defaultValue(null)->comment('Курс валюты на момент заказа'));
        $this->addColumn('{{%order}}', 'delivery_cost',        $this->money(8, 2)->defaultValue(null)->comment('Стоимость доставки'));
        $this->addColumn('{{%order}}', 'track_code',           $this->string()->defaultValue(null)->comment('Трек-номер'));
        $this->addColumn('{{%order}}', 'transport_company_id', $this->integer()->defaultValue(null)->comment('Транспортная компания'));
        $this->addColumn('{{%order}}', 'comment_private',      $this->string()->defaultValue(null)->comment('Приватный комментарий (виден только менеджеру)'));
    }

    public function down()
    {
        $this->dropColumn('{{%order}}', 'price_type');
        $this->dropColumn('{{%order}}', 'currency_code');
        $this->dropColumn('{{%order}}', 'currency_rate');
        $this->dropColumn('{{%order}}', 'delivery_cost');
        $this->dropColumn('{{%order}}', 'track_code');
        $this->dropColumn('{{%order}}', 'transport_company_id');
        $this->dropColumn('{{%order}}', 'comment_private');
    }
}
