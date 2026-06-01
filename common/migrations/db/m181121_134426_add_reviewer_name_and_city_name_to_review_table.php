<?php

use yii\db\Migration;

/**
 * Class m181121_134426_add_reviewer_name_and_city_name_to_review_table
 */
class m181121_134426_add_reviewer_name_and_city_name_to_review_table extends Migration
{

    public function up()
    {
        $this->addColumn('review', 'reviewer_name', $this->string());
        $this->addColumn('review', 'city_name', $this->string());
    }

    public function down()
    {
        $this->dropColumn('review', 'reviewer_name');
        $this->dropColumn('review', 'city_name');
    }

}
