<?php

namespace common\components;

use common\models\Brand;

class ProductCsvParser
{
    public $filename;
    
    public $delimiter;
    
    public $category = [
        
        // id     // категория конкурента
        1     => 'Платья и сарафаны',
        2     => 'Брюки',
        3     => ['Блузы и рубашки', 'Топы'],
        7     => 'Кардиганы',
        10    => 'Жакеты',
        4     => 'Костюмы юбочные',
        5     => 'Костюмы брючные',
        11    => 'Комплекты',
        16    => 'Верхняя одежда',
        17    => 'Комбинезоны',
        18    => 'Юбки',
        19    => 'Жилеты',
        21    => 'Туники',
        22    => 'Джемпера',
        23    => 'Шорты',
        24    => 'Спортивная одежда',
    ];
    
    public $extraCharge = [
        
        // поставщик     // $
        'airastyle'    => 7,
        'andreastyle'  => 7,
        'bazalini'     => 7,
        'gizart'       => 7,
        'jerusi'       => 7,
        'ladysecret'   => 7,
        'mirafashion'  => 7,
        'teffistyle'   => 7,
        'аззара'       => 5,
        'алани'        => 6,
        'владини'      => 7,
        'кондра'       => 7,
        'ксениястиль'  => 7,
        'линиял'       => 7,
        'люше'         => 6,
        'мублиз'       => 7,
        'романович'    => 7,
        'solomeya'     => 5,
        'эльза'        => 7,
        'юанта'        => 7,
        'твойимидж'    => 7,
        'beautystyle'  => 7,
        'mirolia'      => 6,
        'асолия'       => 7,
        'goldenvalley' => 7,
        'diliafashion' => 7,
    ];
    
    public function __construct($filename, $delimiter = ',')
    {
        $this->filename = $filename;
        $this->delimiter = $delimiter;
    }
    
    public function getCsv()
    {
        $csv = [];
        
        $fh = fopen($this->filename, 'r');
        
        while (($data = fgetcsv($fh, 0, $this->delimiter)) !== false) {
            $csv[] = array_map(function($row) {
                return iconv('cp1251', 'utf-8', $row);
            }, $data);
        }
        
        fclose($fh);
        
        // В названии колонок уберём лишний мусор после запятой ("Цена, $" -> "Цена").
        $headers = array_map(function ($value) {
            return current(explode(',', $value));
        }, array_shift($csv));
        
        $this->checkRequiredFields($headers);
        
        array_walk($csv, function(&$row) use ($csv, $headers) {
            $row = array_combine($headers, $row);
        });
        
        return $this->deleteRowWithEmptyValues($csv);
    }
    
    protected function deleteRowWithEmptyValues(array $csv, $output = [])
    {
        foreach ($csv as $i => $row) {
            if (
                !empty($row['Наименование'])
                    && !empty($row['Артикул'])
                    && !empty($row['Цена'])
                    && !empty($row['Производитель'])
            ) {
                $output[] = $row;
            }
        }
        
        return $output;
    }
    
    protected function checkRequiredFields(array $headers)
    {
        $fields = array_flip($headers);
        
        if (
            !isset(
                $fields['Наименование'],
                $fields['Артикул'],
                $fields['Цена'],
                $fields['Производитель']
            )
        ) {
            throw new \ParseError('В CSV-файле отсутствуют обязательные поля. ' .
                                  'Проверьте "Наименование", "Артикул", "Цена", "Производитель".');
        }
    }
    
    public function getData()
    {
        $csv = $this->getCsv();
        
        return array_map(function ($value) {
            return [
                'brand_id' => $this->getBrandId($value['Производитель']),
                'category_id' => $this->getCategoryId($value['Наименование'], $value['Производитель']),
                'sku' => $this->getSku($value['Артикул'], $value['Производитель']),
                'price' => $this->getPrice($value['Цена'], $value['Производитель']),
                'image' => $value['Изображение'] ?? null,
                'description' => $value['Описание'] ?? null,
            ];
        }, $csv);
    }
    
    protected function getBrandId($brandName)
    {
        $brand = Brand::findOne(['name' => $brandName]) ?? new Brand(['scenario' => 'parse']);
        
        if ($brand->getIsNewRecord()) {
            $brand->name = trim($brandName);
            $brand->status = STATUS_ACTIVE;
            $brand->save();
        }
        
        return $brand->id;
    }
    
    protected function getCategoryId($categoryName, $brandName)
    {
        $categoryName = str_replace(trim($brandName) . ',', null, $categoryName);
        $categoryName = preg_replace('/[\s]{2,}/', ' ', trim($categoryName));
        
        $categoryId = $this->recursiveArraySearch($categoryName, $this->category);
        
        if (!$categoryId) {
            throw new \RuntimeException("Категория {$categoryName} ещё не добавлена в список доступных.");
        }
        
        return $categoryId;
    }
    
    protected function recursiveArraySearch($needle, $haystack)
    {
        foreach($haystack as $key => $value) {
            $currentKey = $key;
            if($needle === $value
                || (is_array($value)
                    && $this->recursiveArraySearch($needle, $value) !== false)
            ) {
                return $currentKey;
            }
        }
        
        return false;
    }
    
    protected function getSku($vendorCode, $brandName)
    {
        $vendorCode = str_replace(trim($brandName), null, $vendorCode);
        $vendorCode = preg_replace('/[\s]{2,}/', ' ', trim($vendorCode));
        
        return $vendorCode;
    }
    
    protected function getPrice($price, $brandName)
    {
        $brandName = mb_strtolower(preg_replace('/[\s]{1,}/', '', $brandName));
        
        if (isset($this->extraCharge[$brandName])) {
            return $price - $this->extraCharge[$brandName];
        }
        
        return $price;
    }
}
