<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 08.08.2018
 * Time: 10:30
 */

namespace backend\models;

use backend\interfaces\iBarcode;
use Picqer\Barcode\BarcodeGeneratorJPG;

/**
 * @property string $value
 * @property string $type
*/

class Barcode
{
    public $barcode;
    public $value;
    public $type;

    function __construct(iBarcode $barcode)
    {
        $this->barcode = $barcode;
        $this->value = $barcode::getBarcode();
        $this->type = $barcode::getBarcodeType();
    }

    public function getBarcodeJPG($widthFactor = 2, $totalHeight = 30)
    {
        $generator = new BarcodeGeneratorJPG();
        $result = $generator->getBarcode($this->value, $this->type, $widthFactor, $totalHeight);
        $source =  base64_encode($result);

        $img = '<img src="data:image/jpeg;base64,' .  $source . '" alt="">';

        return $img;
    }
}