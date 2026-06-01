<?php

use yii\db\Schema;
use common\rbac\Migration;
use common\models\User;

class m180924_095101_add_chief_role_to_rbac_auth_item_table extends Migration
{
    public function up()
    {
        $chief = $this->auth->createRole(User::ROLE_CHIEF);
        $this->auth->add($chief);
        $this->auth->addChild($chief, $this->auth->getRole(User::ROLE_USER));
        $loginToBackend = $this->auth->getPermission('loginToBackend');
        $this->auth->addChild($chief, $loginToBackend);
    }

    public function down()
    {
        $this->auth->remove($this->auth->getRole(User::ROLE_CHIEF));
    }
}
