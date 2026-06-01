<?php

use common\rbac\Migration;
use common\models\User;

class m180226_135500_add_shipper_role_to_rbac_auth_item_table extends Migration
{
    public function up()
    {
        $shipper = $this->auth->createRole(User::ROLE_SHIPPER);
        
        $this->auth->add($shipper);
        $this->auth->addChild($shipper, $this->auth->getRole(User::ROLE_USER));
        
        $loginToBackend = $this->auth->getPermission('loginToBackend');
        
        $this->auth->addChild($shipper, $loginToBackend);
    }

    public function down()
    {
        $this->auth->remove($this->auth->getRole(User::ROLE_SHIPPER));
    }
}
