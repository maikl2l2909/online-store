<?php

use yii\db\Schema;
use common\rbac\Migration;
use common\models\User;

class m171205_092929_add_top_manager_role_to_rbac_auth_item_table extends Migration
{
    public function up()
    {
        $admin   = $this->auth->getRole(User::ROLE_ADMINISTRATOR);
        $manager = $this->auth->getRole(User::ROLE_MANAGER);

        // удаляем связь admin-manager
        $this->auth->removeChild($admin, $manager);

        // добавляем промежуточную роль
        $topManager = $this->auth->createRole(User::ROLE_TOP_MANAGER);
        $this->auth->add($topManager);
        $this->auth->addChild($admin, $topManager);
        $this->auth->addChild($topManager, $manager);
        $loginToBackend = $this->auth->getPermission('loginToBackend');
        $this->auth->addChild($topManager, $loginToBackend);
    }

    public function down()
    {
        echo "m171205_092929_add_top_manager_role_to_rbac_auth_item_table cannot be reverted.\n";
        $this->auth->remove($this->auth->getRole(User::ROLE_TOP_MANAGER));
    }
}
