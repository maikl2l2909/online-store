<?php

use yii\db\Schema;
use common\rbac\Migration;
use common\models\User;

class m180903_143148_add_wholesaler_role_to_rbac_auth_item_table extends Migration
{
    public function up()
    {
        $wholesaler = $this->auth->createRole(User::ROLE_WHOLESALER);
        $this->auth->add($wholesaler);
        $this->auth->addChild($wholesaler, $this->auth->getRole(User::ROLE_USER));
        $loginToBackend = $this->auth->getPermission('loginToBackend');
        $this->auth->addChild($wholesaler, $loginToBackend);
    }

    public function down()
    {
        $this->auth->remove($this->auth->getRole(User::ROLE_WHOLESALER));
    }
}
