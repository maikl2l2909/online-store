<?php

namespace frontend\config\urlRules;

use common\models\FilterLinks;
use yii;
use yii\web\UrlRuleInterface;

class FilterLinksUrlRule implements UrlRuleInterface
{
    public function parseRequest($manager, $request)
    {
        $pathInfo = $request->pathInfo;

        $filterLinks = Yii::$app->db->cache(function ($db) {
            return FilterLinks::find()->where(['status' => STATUS_ACTIVE])->indexBy('alias')->all();
        });

        if (isset($filterLinks[$pathInfo])) {
            parse_str($filterLinks[$pathInfo]['query_params'], $params);
            $params['alias'] = $filterLinks[$pathInfo]['alias'];
            return ['site/index', $params];
        }

        return false;
    }

    public function createUrl($manager, $route, $params)
    {
        if ($route == 'site/index' && isset($params['alias'])) {
            $alias = $params['alias'];

            $filterLinks = Yii::$app->db->cache(function ($db) {
                return FilterLinks::find()->where(['status' => STATUS_ACTIVE])->indexBy('alias')->all();
            });

            $queryString = urldecode(preg_replace('/(%5B)\d+(%5D=)/i', '$1$2', http_build_query($params)));
            $queryString = str_replace($filterLinks[$alias]['query_params'], '', $queryString);
            parse_str($queryString, $params);
            unset($params['alias']);

            return $alias . '?' . http_build_query($params);
        }

        return false;
    }
}