<?php

use common\rbac\Migration;
use common\models\User;

/**
 * Class m171116_071109_add_courier_role_to_rbac_auth_item_table
 */
class m171116_071109_add_courier_role_to_rbac_auth_item_table extends Migration
{
    /**
     * @inheritdoc
     */
    public function up()
    {
        $courier = $this->auth->createRole(User::ROLE_COURIER);
        $this->auth->add($courier);
        $this->auth->assign($courier, 15);
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        echo "m171116_071109_add_courier_role_to_rbac_auth_item_table cannot be reverted.\n";

        return false;
    }
}
