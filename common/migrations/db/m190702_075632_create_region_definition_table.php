<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%region_definition}}`.
 */
class m190702_075632_create_region_definition_table extends Migration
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

        $this->createTable('{{%region_definition}}', [
            'postal_code' => $this->string(),
            'city_name' => $this->string(),
        ], $tableOptions);

        $this->addPrimaryKey('postal_code-pk', 'region_definition', ['postal_code']);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%region_definition}}');
    }
}
