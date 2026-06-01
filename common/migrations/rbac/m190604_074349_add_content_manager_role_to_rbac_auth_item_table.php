<?php

use yii\db\Schema;
use common\rbac\Migration;
use common\models\User;

class m190604_074349_add_content_manager_role_to_rbac_auth_item_table extends Migration
{
    public function up()
    {
        $contentManager = $this->auth->createRole(User::ROLE_CONTENT_MANAGER);
        $this->auth->add($contentManager);
        $this->auth->addChild($contentManager, $this->auth->getRole(User::ROLE_USER));
        $loginToBackend = $this->auth->getPermission('loginToBackend');
        $this->auth->addChild($contentManager, $loginToBackend);
    }

    public function down()
    {
        $this->auth->remove($this->auth->getRole(User::ROLE_CONTENT_MANAGER));
    }
}
