<?php

namespace common\helpers;

use common\models\Category;

class CategoryHelper
{
    public static function getExpandCategoryIds(int $currentCategoryId, array $activeCategoriesTree)
    {
        $childrenCategoryIds = isset($activeCategoriesTree[$currentCategoryId]['children'])
            ? array_keys($activeCategoriesTree[$currentCategoryId]['children'])
            : [];
        
        return array_merge([$currentCategoryId], $childrenCategoryIds);
    }

    /**
     * Возвращает полный путь к категории товара
     * @return string
     * @param $category_id integer
     * @param $categories Category[]
     */
    public static function getCategoryPath($category_id, $categories)
    {
        $categorySlugs[] = $categories[$category_id]['slug'];

        $id = $category_id;
        while ($categories[$id]['parent_id']) {
            $id = $categories[$id]['parent_id'];
            $categorySlugs[] = $categories[$id]['slug'];
        }

        $path = implode('/', array_reverse($categorySlugs));

        return $path;
    }
}
