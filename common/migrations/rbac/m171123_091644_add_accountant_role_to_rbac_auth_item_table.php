<?php

use yii\db\Schema;
use common\rbac\Migration;
use common\models\User;

class m171123_091644_add_accountant_role_to_rbac_auth_item_table extends Migration
{
    public function up()
    {
        $accountant = $this->auth->createRole(User::ROLE_ACCOUNTANT);
        $this->auth->add($accountant);
        $this->auth->addChild($accountant, $this->auth->getRole(User::ROLE_USER));
        $loginToBackend = $this->auth->getPermission('loginToBackend');
        $this->auth->addChild($accountant, $loginToBackend);
    }

    public function down()
    {
        echo "m171123_091644_add_account_role_to_rbac_auth_item_table cannot be reverted.\n";

        $this->auth->remove($this->auth->getRole(User::ROLE_ACCOUNTANT));
    }
}