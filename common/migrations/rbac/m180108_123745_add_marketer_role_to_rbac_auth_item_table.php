<?php

use common\rbac\Migration;
use common\models\User;

class m180108_123745_add_marketer_role_to_rbac_auth_item_table extends Migration
{
    public function up()
    {
        $marketer = $this->auth->createRole(User::ROLE_MARKETER);
        $this->auth->add($marketer);
        $this->auth->addChild($marketer, $this->auth->getRole(User::ROLE_USER));
        $loginToBackend = $this->auth->getPermission('loginToBackend');
        $this->auth->addChild($marketer, $loginToBackend);
    }

    public function down()
    {
        echo "m180108_123745_add_marketer_role_to_rbac_auth_item_table cannot be reverted.\n";
        $this->auth->remove($this->auth->getRole(User::ROLE_MARKETER));
    }
}
