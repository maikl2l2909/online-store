<?php

namespace console\controllers;

use yii\console\Controller;
use yii\helpers\Console;
use common\models\Payment;
use common\enums\Country;

class PaymentController extends Controller
{
    public function actionRename()
    {
        $start = microtime(true);
        
        $paymenties = Payment::find()->all();
        
        foreach ($paymenties as $payment) {
            $name = $payment->name;
            $country = $payment->country;
            
            $name .= ($country == Country::BELARUS)
                ? ' (РБ)'
                : (($country == Country::RUSSIA)
                    ? ' (РФ)'
                    : null);
            
            $payment->updateAttributes([
                'name' => $name,
            ]);
        }
        
        Console::output('Время переименования полей {{%payment}}.name: ' . round(microtime(true) - $start, 2) . ' сек');
    }
}
