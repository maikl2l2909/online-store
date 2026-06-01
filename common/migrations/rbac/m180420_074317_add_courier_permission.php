<?php

use common\rbac\Migration;
use common\models\User;

class m180420_074317_add_courier_permission extends Migration
{
    public function up()
    {
        $user = $this->auth->getRole(User::ROLE_USER);
        $courier = $this->auth->getRole(User::ROLE_COURIER);
        $admin = $this->auth->getRole(User::ROLE_ADMINISTRATOR);
        
        $this->auth->addChild($courier, $user);
        $this->auth->addChild($admin, $courier);
    }

    public function down()
    {
        echo "m180420_074317_add_courier_permission cannot be reverted.\n";

        return false;
    }
}
