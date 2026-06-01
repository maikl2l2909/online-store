<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 07.08.2018
 * Time: 16:45
 */

namespace backend\models;

use common\models\BarcodeBelpostConfig;
use backend\interfaces\iBarcode;
use Picqer\Barcode\BarcodeGeneratorHTML;

class BarcodeBelpost implements iBarcode
{
    private static $multipliers = "86423597";

    public static function getBarcode()
    {
        $currentBarcode = BarcodeBelpostConfig::getCurrentBarcode();

        $mass = [];

        for ($i = 1; $i < strlen(self::$multipliers); $i++) {
            $mass [] = self::$multipliers[$i] * $currentBarcode[$i];
        }

        $sumArray = array_sum($mass);

        $o7 = $sumArray%11;

        $p7 = (11 - $o7);

        $l7 = ($p7 > 10 ? 5 : $p7);

        $extraSymbol = ($l7 == 10 ? 0 : $l7);

        $barcodeResult = "pc" . $currentBarcode . $extraSymbol . "by";

        BarcodeBelpostConfig::updateCurrentBarcode();

        return $barcodeResult;
    }

    public static function getBarcodeType()
    {
        $typeBarcode = BarcodeGeneratorHTML::TYPE_CODE_39;
        return $typeBarcode;
    }
}