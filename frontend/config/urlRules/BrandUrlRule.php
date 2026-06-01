<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 18.09.2017
 * Time: 9:11
 */

namespace frontend\config\urlRules;

use yii\helpers\Url;
use yii\web\UrlRuleInterface;
use common\models\Brand;
use common\helpers\SidebarLinkGenerator;

class BrandUrlRule implements UrlRuleInterface
{
    public function parseRequest($manager, $request)
    {
        $pathInfo = $request->getPathInfo();

        $pathInfo = \Yii::$app->urlManager->normalizer->normalizePathInfo($pathInfo, '', $normalized);
        if($normalized) { // 301 редирект при наличие слешей
            \Yii::$app->response->redirect([$pathInfo], 301);
            \Yii::$app->end();
        }

        // brand/<slug>
        if (preg_match('~^brand\/(?<slug>[\w-]+)$~', trim($pathInfo, '/'), $matches)) {
            return ['brand/index', ['slug' => $matches['slug']]];
        }
        
        return false;
    }
    
    public function createUrl($manager, $route, $params)
    {
        // массив для размеров из текущего запроса
        $requestSizeParams = [];
        
        $queryString = \Yii::$app->request->queryParams;
        
        foreach ($queryString['size'] ?? [] as $size) {
            $requestSizeParams['size[]'][] = $size;
        }
        
        if ($route == 'brand/index') {
            
            $url = $params['slug'];
            unset($params['slug']);
            
            $url = SidebarLinkGenerator::run($url, $queryString, $params, $requestSizeParams);
            
            return '/brand/' . $url;
        }
        
    return false;
    }
}