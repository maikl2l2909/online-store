<?php


namespace common\helpers;


use Yii;

class SmartDateTimeFormatHelper
{
    public static function go($timestamp)
    {
        if (date("Y", $timestamp) !== date("Y")) { //Если не текущий год
            $smartDateTimeFormat = Yii::$app->formatter->asDate($timestamp, 'short');
        } elseif (date("Ymd", $timestamp) !== date("Ymd")) { //Если не сегодня
            $smartDateTimeFormat = Yii::$app->formatter->asDate($timestamp, 'd MMM');
        } else {
            $smartDateTimeFormat = Yii::$app->formatter->asTime($timestamp, 'short');
        }

        return $smartDateTimeFormat;
    }
}