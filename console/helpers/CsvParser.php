<?php

namespace console\helpers;

class CsvParser
{
    public static function parseWithHeaders($filename)
    {
        $csv = [];
        
        $fh = fopen($filename, 'r');
        
        while (($data = fgetcsv($fh)) !== false) {
            $csv[] = array_map(function($row) {
                return iconv('cp1251', 'utf-8', $row);
            }, $data);
        }
        
        fclose($fh);
        
        $headers = array_shift($csv);
        
        array_walk($csv, function(&$row) use ($headers) {
            $row = array_combine($headers, $row);
        });
        
        return $csv;
    }
}
