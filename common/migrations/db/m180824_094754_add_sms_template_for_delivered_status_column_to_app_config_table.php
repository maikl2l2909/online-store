<?php

use yii\db\Migration;

class m180824_094754_add_sms_template_for_delivered_status_column_to_app_config_table extends Migration
{
    public function up()
    {
        $this->addColumn('{{%app_config}}', 'sms_template_for_delivered_status', $this->string()->notNull());
        
        // insert
        $config = \common\models\AppConfig::findOne(1);
        $config->sms_template_for_delivered_status = 'Ваш заказ №{%ORDER_ID%} в '
            . 'интернет-магазине Модная мода поступил в {%POSTAL_ADDRESS%}. '
            . 'Пожалуйста, заберите его до {%EXPIRED_DATE%} включительно.';
        $config->save();
    }
    
    public function down()
    {
        $this->dropColumn('{{%app_config}}', 'sms_template_for_delivered_status');
    }
}
