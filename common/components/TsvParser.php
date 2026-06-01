<?php

namespace common\components;

use SimpleExcel\SimpleExcel;

class TsvParser
{
    /**
     * Преобразует сырые TSV-данные в массив, где названия колонок
     * будут выступать в качестве ключей
     * 
     * @param string $raw
     * 
     * @return array
     */
    public static function rawToArray($raw)
    {
        $excel = new SimpleExcel('TSV');
        $excel->parser->loadString($raw);
        
        $array = $excel->parser->getField();
        
        $headers = array_shift($array);
        
        array_walk($array, function(&$row) use ($headers) {
            $row = array_combine($headers, $row);
        });
        
        return $array;
    }
}
