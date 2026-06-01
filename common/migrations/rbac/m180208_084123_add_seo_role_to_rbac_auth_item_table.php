<?php

use common\rbac\Migration;
use common\models\User;

class m180208_084123_add_seo_role_to_rbac_auth_item_table extends Migration
{
    public function up()
    {
        $seoSpecialist = $this->auth->createRole(User::ROLE_SEO);
        $this->auth->add($seoSpecialist);
        $this->auth->addChild($seoSpecialist, $this->auth->getRole(User::ROLE_USER));
        $loginToBackend = $this->auth->getPermission('loginToBackend');
        $this->auth->addChild($seoSpecialist, $loginToBackend);
    }

    public function down()
    {
        echo "m180108_123745_add_marketer_role_to_rbac_auth_item_table cannot be reverted.\n";
        $this->auth->remove($this->auth->getRole(User::ROLE_SEO));
    }
}
