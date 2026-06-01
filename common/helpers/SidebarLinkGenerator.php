<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 18.09.2017
 * Time: 11:26
 */

namespace common\helpers;

use yii\helpers\Html;
use yii\helpers\Url;

class SidebarLinkGenerator
{
    public static function run($url, $queryString, $params, $requestSizeParams) {

        if (!empty($params) && ($query = http_build_query($params)) !== '') {
            unset($queryString['slug']);
            if((isset($params['size[]']) || isset($params['price_retail_from']) || isset($params['price_retail_to']) || isset($params['height'])) && !isset($params['page'])) {
                // для создания ссылок фильтра размеров
                if (isset($params['size[]'])) {
                    if (!empty($requestSizeParams)) {
                        // если размер уже есть в запросе, то на кнопку с этим размером вешаем его отключение
                        if (in_array($params['size[]'], $requestSizeParams['size[]'])) {
                            unset($requestSizeParams['size[]'][array_search($params['size[]'], $requestSizeParams['size[]'])]);
                            $firstSize = array_shift($requestSizeParams['size[]']);
                            if ($firstSize) {
                                $url .= '?' . http_build_query(['size[]' => $firstSize]);
                            }
                        } else {
                            $url .= '?' . $query;
                        }

                        unset($queryString['slug'], $queryString['size']);

                        if (!empty($queryString)) {
                            if (!empty($requestSizeParams['size[]']) || $firstSize) {
                                $url .= '&' . http_build_query($queryString);
                            } else {
                                $url .= '?' . http_build_query($queryString);
                            }
                        }

                    } else {
                        $url .= '?' . $query;
                        unset($queryString['slug']);
                        if (!empty($queryString)) {
                            $url .= '&' . http_build_query($queryString);

                        }
                    }
                }

                // для создания ссылок фильтра цен
                if (isset($params['price_retail_from']) || isset($params['price_retail_to'])) {
                    if (isset($queryString['price_retail_from']) || isset($queryString['price_retail_to'])) {
                        // если цена уже есть в запросе, то на кнопку с этой ценой вешаем её отключение
                        if (strpos(http_build_query($queryString), $query) !== false) {
                            if(isset($queryString['price_retail_from'])) {
                                unset($queryString['price_retail_from']);
                            }
                            if(isset($queryString['price_retail_to'])) {
                                unset($queryString['price_retail_to']);
                            }

                            unset($queryString['size']);

                            if ($queryString != null) {
                              $url .= '?' . http_build_query($queryString);
                            }

                        } else {
                            if(isset($queryString['price_retail_from'])) {
                                unset($queryString['price_retail_from']);
                            }
                            if(isset($queryString['price_retail_to'])) {
                                unset($queryString['price_retail_to']);
                            }

                            unset($queryString['size']);

                            $url .= '?' . $query;
                            if ($queryString != null) {
                               $url .= '&' . http_build_query($queryString);
                            }
                        }
                    } else {
                        unset($queryString['size']);

                        $url .= '?' . $query;
                        if ($queryString != null) {
                            $url .= '&' . http_build_query($queryString);
                        }
                    }
                }

                //для создания фильтров по росту
                if (isset($params['height'])) {
                    if (isset($queryString['height'])) {
                        // если цена уже есть в запросе, то на кнопку с этой ценой вешаем её отключение (isset($params['page']) - для правильной пагинации при фильтрации по росту)
                        if ($params['height'] == $queryString['height']) {

                            unset($queryString['height']);
                            unset($queryString['size']);

                            if ($queryString != null) {
                                $url .= '?' . http_build_query($queryString);
                            }
                        }
                        else {
                            unset($queryString['height']);
                            unset($queryString['size']);

                            $url .= '?' . $query;
                            if ($queryString != null) {
                                $url .= '&' . http_build_query($queryString);
                            }
                        }
                    } else {
                        unset($queryString['size']);

                        $url .= '?' . $query;
                        if ($queryString != null) {
                            $url .= '&' . http_build_query($queryString);
                        }
                    }
                }

                // если были параметры для фильрта по размерам, то добавляем их к ссылке
                if (!empty($requestSizeParams) && !isset($params['page'])) {
                    foreach ($requestSizeParams['size[]'] as $size) {
                        if ($url == '') {
                            $url .= '?' . http_build_query(['size[]' => $size]);
                        } else {
                            $url .= '&' . http_build_query(['size[]' => $size]);
                        }
                    }
                }
            } else {
                if (!empty($params) && ($query = http_build_query($params)) !== '') {
                    $url .= '?' . $query;
                }
            }
        }

        return $url;
    }

    public static function createFilterPrice ($currencySymbol, $currentRoute, $priceUrlPrefix, $priceTo, $priceFrom, $priceRetailTo, $priceRetailFrom) {

        $priceFilterLinks = [];

        if ($currencySymbol == 'BYN') {

            if($priceRetailTo == '50') {
                $priceFilterLinks [] = Html::a('До 50 ' . $currencySymbol, [$currentRoute, 'slug' => $priceUrlPrefix, $priceTo => '50'], ['class' => 'price-filter-active']);
            } else {
                $priceFilterLinks [] = Html::a('До 50 ' . $currencySymbol, [$currentRoute, 'slug' => $priceUrlPrefix, $priceTo => '50']);
            }

            if($priceRetailFrom == '50' && $priceRetailTo == '100') {
                $priceFilterLinks [] = Html::a('50-100 ' . $currencySymbol, [$currentRoute, 'slug' => $priceUrlPrefix, $priceFrom => '50', $priceTo => '100'], ['class' => 'price-filter-active']);
            } else {
                $priceFilterLinks [] = Html::a('50-100 ' . $currencySymbol, [$currentRoute, 'slug' => $priceUrlPrefix, $priceFrom => '50', $priceTo => '100']);
            }

            if($priceRetailFrom == '100' && $priceRetailTo == '200') {
                $priceFilterLinks [] = Html::a('100-200 ' . $currencySymbol, [$currentRoute, 'slug' => $priceUrlPrefix, $priceFrom => '100', $priceTo => '200'], ['class' => 'price-filter-active']);
            } else {
                $priceFilterLinks [] = Html::a('100-200 ' . $currencySymbol, [$currentRoute, 'slug' => $priceUrlPrefix, $priceFrom => '100', $priceTo => '200']);
            }

            if($priceRetailFrom == '200' && $priceRetailTo == '400') {
                $priceFilterLinks [] = Html::a('200-400 ' . $currencySymbol, [$currentRoute, 'slug' => $priceUrlPrefix, $priceFrom => '200', $priceTo => '400'], ['class' => 'price-filter-active']);
            } else {
                $priceFilterLinks [] = Html::a('200-400 ' . $currencySymbol, [$currentRoute, 'slug' => $priceUrlPrefix, $priceFrom => '200', $priceTo => '400']);
            }

            if($priceRetailFrom == '400') {
                $priceFilterLinks [] = Html::a('400 ' . $currencySymbol . ' и выше', [$currentRoute, 'slug' => $priceUrlPrefix, $priceFrom => '400'], ['class' => 'price-filter-active']);
            } else {
                $priceFilterLinks [] = Html::a('400 ' . $currencySymbol . ' и выше', [$currentRoute, 'slug' => $priceUrlPrefix, $priceFrom => '400']);
            }

        }

        if ($currencySymbol == '₽') {

            if($priceRetailTo == '1500') {
                $priceFilterLinks [] = Html::a('До 1500 ' . $currencySymbol, [$currentRoute, 'slug' => $priceUrlPrefix, $priceTo => '1500'], ['class' => 'price-filter-active']);
            } else {
                $priceFilterLinks [] = Html::a('До 1500 ' . $currencySymbol, [$currentRoute, 'slug' => $priceUrlPrefix, $priceTo => '1500']);
            }

            if($priceRetailFrom == '1500' && $priceRetailTo == '3000') {
                $priceFilterLinks [] = Html::a('1500-3000 ' . $currencySymbol, [$currentRoute, 'slug' => $priceUrlPrefix, $priceFrom => '1500', $priceTo => '3000'], ['class' => 'price-filter-active']);
            } else {
                $priceFilterLinks [] = Html::a('1500-3000 ' . $currencySymbol, [$currentRoute, 'slug' => $priceUrlPrefix, $priceFrom => '1500', $priceTo => '3000']);
            }

            if($priceRetailFrom == '3000' && $priceRetailTo == '6000') {
                $priceFilterLinks [] = Html::a('3000-6000 ' . $currencySymbol, [$currentRoute, 'slug' => $priceUrlPrefix, $priceFrom => '3000', $priceTo => '6000'], ['class' => 'price-filter-active']);
            } else {
                $priceFilterLinks [] = Html::a('3000-6000 ' . $currencySymbol, [$currentRoute, 'slug' => $priceUrlPrefix, $priceFrom => '3000', $priceTo => '6000']);
            }

            if($priceRetailFrom == '6000' && $priceRetailTo == '12000') {
                $priceFilterLinks [] = Html::a('6000-12000 ' . $currencySymbol, [$currentRoute, 'slug' => $priceUrlPrefix, $priceFrom => '6000', $priceTo => '12000'], ['class' => 'price-filter-active']);
            } else {
                $priceFilterLinks [] = Html::a('6000-12000 ' . $currencySymbol, [$currentRoute, 'slug' => $priceUrlPrefix, $priceFrom => '6000', $priceTo => '12000']);
            }

            if($priceRetailFrom == '12000') {
                $priceFilterLinks [] = Html::a('12000 ' . $currencySymbol . ' и выше', [$currentRoute, 'slug' => $priceUrlPrefix, $priceFrom => '12000'], ['class' => 'price-filter-active']);
            } else {
                $priceFilterLinks [] = Html::a('12000 ' . $currencySymbol . ' и выше', [$currentRoute, 'slug' => $priceUrlPrefix, $priceFrom => '12000']);
            }

        }

        return $priceFilterLinks;
    }

    public static function createFilterHeight ($heightList, $currentRoute, $currentFilterHeight, $priceUrlPrefix)
    {
        $heightFilterLinks = [];
        foreach ($heightList as $key => $height) {
            if($currentFilterHeight == $height) {
                $heightFilterLinks [] = Html::a($height, [$currentRoute, 'slug' => $priceUrlPrefix, 'height' => $height], ['class' => 'height-filter-active']);
            } else {
                $heightFilterLinks [] = Html::a($height, [$currentRoute,  'slug' => $priceUrlPrefix, 'height' => $height]);
            }
        }

        return $heightFilterLinks;
    }
}