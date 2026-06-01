<?php

use yii\db\Schema;
use common\rbac\Migration;
use common\models\User;

class m180615_072834_add_packer_role_to_rbac_auth_item_table extends Migration
{
    public function up()
    {
        $packer = $this->auth->createRole(User::ROLE_PACKER);
        $this->auth->add($packer);
        $this->auth->addChild($packer, $this->auth->getRole(User::ROLE_USER));
        $loginToBackend = $this->auth->getPermission('loginToBackend');
        $this->auth->addChild($packer, $loginToBackend);
    }

    public function down()
    {
        $this->auth->remove($this->auth->getRole(User::ROLE_PACKER));
    }
}
