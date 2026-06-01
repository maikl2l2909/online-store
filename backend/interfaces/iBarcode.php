<?php

/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 07.08.2018
 * Time: 16:42
 */
namespace backend\interfaces;

interface iBarcode
{
    public static function getBarcode();
    public static function getBarcodeType();
}