<?php

use yii\db\Migration;

/**
 * Handles the creation of table `banner`.
 */
class m171017_115404_create_banner_table extends Migration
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

        $this->createTable('{{%banner}}', [
            'id'     => $this->primaryKey(),
            'title'  => $this->string()->comment('Название беннера'),
            'link'   => $this->string()->comment('Куда ведет баннер'),
            'status' => $this->smallInteger()->defaultValue(false)->notNull()->comment('Статус: 0 - не активен, 1 - активен, 2 - удален'),
            'order'  => $this->smallInteger()->comment('Порядок баннера'),
            'show'   => $this->smallInteger()->defaultValue(1)->notNull()->comment('Кол-во баннеров в ряд'),
        ], $tableOptions);
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropTable('banner');
    }
}
