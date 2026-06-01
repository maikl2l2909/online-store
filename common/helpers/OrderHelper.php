<?php

namespace common\helpers;

class OrderHelper
{
    public static function getFinalPrice(\common\models\Order $order)
    {
        $finalPriceInUsDollars = array_sum(
            \yii\helpers\ArrayHelper::getColumn(
                $order->orderProducts,
                $order->price_type === \common\enums\PriceType::RETAIL
                    ? 'price_retail_final'
                    : 'price_wholesale_final'
            )
        );
        
        return \Yii::$app->formatter->asCurrency($finalPriceInUsDollars * $order->currency_rate, $order->currency_code);
    }
}
