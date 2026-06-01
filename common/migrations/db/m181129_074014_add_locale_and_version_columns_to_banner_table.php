<?php

use yii\db\Migration;

/**
 * Handles adding locale_and_version to table `banner`.
 */
class m181129_074014_add_locale_and_version_columns_to_banner_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('banner','locale', $this->string());
        $this->addColumn('banner','version', $this->integer());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('banner', 'locale');
        $this->dropColumn('banner', 'version');
    }
}
