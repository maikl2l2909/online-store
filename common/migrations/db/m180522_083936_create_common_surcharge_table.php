<?php

use yii\db\Migration;

/**
 * Handles the creation of table `common_surcharge`.
 */
class m180522_083936_create_common_surcharge_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('common_surcharge', [
            'id' => $this->primaryKey(),
            // retail
            'retail_absolute_surcharge' => $this->decimal(8, 2)->defaultValue(null)->comment('Абсолютная надбавка для розницы, $'),
            'retail_relative_surcharge' => $this->integer()->defaultValue(null)->comment('Относительная надбавка для розницы, %'),
            'retail_surcharge_status' => $this->smallInteger()->defaultValue(0)->comment('Статус розничной надбавки'),
            // wholesale
            'wholesale_absolute_surcharge' => $this->decimal(8, 2)->defaultValue(null)->comment('Абсолютная надбавка для опта, $'),
            'wholesale_relative_surcharge' =>  $this->integer()->defaultValue(null)->comment('Относительная надбавка для опта, %'),
            'wholesale_surcharge_status' => $this->smallInteger()->defaultValue(0)->comment('Статус оптовой надбавки'),
        ], $tableOptions);

        $this->insert('common_surcharge', [
            'retail_relative_surcharge' => 35,
            'retail_surcharge_status' => \common\enums\SurchargeStatus::RELATIVE,
            'wholesale_absolute_surcharge' => 7,
            'wholesale_surcharge_status' => \common\enums\SurchargeStatus::ABSOLUTE,
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('common_surcharge');
    }
}
