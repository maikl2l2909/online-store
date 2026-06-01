<?php

namespace frontend\config\urlRules;

use common\models\Product;
use yii;
use yii\helpers\Url;
use yii\web\UrlRuleInterface;
use common\models\Category;
use common\helpers\SidebarLinkGenerator;

class PageUrlRule implements UrlRuleInterface
{
    public function parseRequest($manager, $request)
    {
        $pathFull = strtok(substr(Url::to(), 1), '?');

        $pathFull = Yii::$app->urlManager->normalizer->normalizePathInfo($pathFull, '', $normalized);
        if($normalized) { // 301 редирект при наличие слешей
            Yii::$app->response->redirect([$pathFull], 301);
            Yii::$app->end();
        }

        if ($pathFull == '') {
            return false;
        }
        $pathArray = explode('/', $pathFull);
        $path = array_pop($pathArray);
        if($category = Category::find()->where(['slug' => $path])->exists()) {
            return ['category/view', ['slug' => $path]];
        }
        if ($product = Product::find()->where(['slug' => $path])->exists()) {
            $categoryArray = explode('/', $pathFull);
            $categoryPath = '/' . implode('/', array_slice($categoryArray, 0, sizeof($categoryArray)-1, true));
            return ['product/index', ['categoryPath' => $categoryPath, 'slug' => $path]];
        }
        return false;
    }

    public function createUrl($manager, $route, $params)
    {
        // массив для размеров из текущего запроса
        $requestSizeParams = [];

        $queryString = Yii::$app->request->queryParams;

        foreach ($queryString['size'] ?? [] as $size) {
            $requestSizeParams['size[]'][] = $size;
        }

        if ($route == 'site/index'){
            unset($params['slug']);
            $url = '';

           $url = SidebarLinkGenerator::run($url, $queryString, $params, $requestSizeParams);

           return $url;
        }

        if ($route == 'category/view') {
            $url = $params['slug'];
            unset($params['slug']);

            $url = SidebarLinkGenerator::run($url, $queryString, $params, $requestSizeParams);

            return $url;
        }
        if ($route == 'product/index') {

            $url = $params['categoryPath'] . '/' . $params['slug'];
            unset($params['categoryPath']);
            unset($params['slug']);
            if (!empty($params) && ($query = http_build_query($params)) !== '') {
                $url .= '?' . $query;
            }
            return $url;
        }
        return false;
    }
}