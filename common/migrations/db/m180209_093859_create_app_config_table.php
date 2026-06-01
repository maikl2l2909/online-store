<?php

use yii\db\Migration;

/**
 * Handles the creation of table `app_config`.
 */
class m180209_093859_create_app_config_table extends Migration
{
    /**
     * @inheritdoc
     */
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%app_config}}', [
            'id' => $this->primaryKey(),
            'number_last_check' => $this->Integer()->notNull()->comment('Номер последнего товарного чека'),
        ], $tableOptions);

        $this->insert('{{%app_config}}', [
            'number_last_check' => 325,
        ]);
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropTable('app_config');
    }
}
