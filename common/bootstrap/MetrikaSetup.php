<?php

namespace common\bootstrap;

use AXP\YaMetrika\YaMetrika;
use common\helpers\YaMetrikaInherited;

class MetrikaSetup implements \yii\base\BootstrapInterface
{
    public function bootstrap($app)
    {
        $container = \Yii::$container;
        
        $container->set(YaMetrikaInherited::class, [], [
            $app->params['yandexMetrika']['token'],
            $app->params['yandexMetrika']['counterId'],
        ]);
    }
}
