<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%transport_company}}`.
 */
class m191017_124109_add_tracking_url_column_to_transport_company_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('transport_company', 'tracking_url', $this->string());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('transport_company', 'tracking_url');
    }
}
