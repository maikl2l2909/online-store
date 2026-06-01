<?php
/**
 * Created by PhpStorm.
 * User: hammerklavier
 * Date: 06.12.17
 * Time: 17:13
 */

namespace common\models;


class Formatter extends \yii\i18n\Formatter
{
    public function asCommaSeparatedFloat($value)
    {
        if ($value === null) {
            return $this->nullDisplay;
        }
        return $value = number_format($this->normalizeNumericValue($value), 2, ',', ' ');
    }
}