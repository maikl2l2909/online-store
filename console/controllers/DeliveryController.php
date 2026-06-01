<?php

namespace console\controllers;

use yii\console\Controller;
use yii\helpers\Console;
use common\models\Delivery;
use common\enums\Country;

class DeliveryController extends Controller
{
    public function actionRename()
    {
        $start = microtime(true);
        
        $deliveries = Delivery::find()->all();
        
        foreach ($deliveries as $delivery) {
            $name = $delivery->name;
            $country = $delivery->country;
            
            $name .= ($country == Country::BELARUS)
                ? ' (РБ)'
                : (($country == Country::RUSSIA)
                    ? ' (РФ)'
                    : null);
            
            $delivery->updateAttributes([
                'name' => $name,
            ]);
        }
        
        Console::output('Время переименования полей {{%delivery}}.name: ' . round(microtime(true) - $start, 2) . ' сек');
    }
}
