<?php

use yii\db\Migration;

/**
 * Class m190710_142653_add_country_name_to_region_definition_table
 */
class m190710_142653_add_country_name_to_region_definition_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('region_definition', 'country_name', $this->string());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('region_definition', 'country_name');
    }

}
