<?php

namespace console\controllers;

class SitemapController extends \yii\console\Controller
{
    public function actionGenerate()
    {
        $filename = \Yii::getAlias('@frontend/web/sitemap.xml');
        $sitemap = new \samdark\sitemap\Sitemap($filename);
        
        $categoriesSlugs = $this->getCategoriesSlugs();
        
        foreach ($this->getProducts() as $product) {
            /**
             * @see https://github.com/samdark/sitemap
             * @see https://www.sitemaps.org/protocol.html
             */
            $location = sprintf('https://modnayamoda.by/%s/%s', $categoriesSlugs[$product['category_id']], $product['slug']);
            $sitemap->addItem($location/*loc*/, $product['updated_at']/*lastmod*/, \samdark\sitemap\Sitemap::DAILY/*changefreq*/, 0.3/*priority*/);
        }
        
        // add other urls
        
        $sitemap->write();
        
        \yii\helpers\Console::output("Затрачено времени на генерацию sitemap.xml: "
            . round(microtime(true) - $_SERVER['REQUEST_TIME_FLOAT'], 2)
            . ' сек');
    }
    
    private function getCategoriesSlugs()
    {
        $categories = \common\models\Category::find()->all();
        
        $categoriesSlugs = [];
        
        foreach ($categories as $category) {
            $categoriesSlugs[$category->id] = $category->getPath();
        }
        
        return $categoriesSlugs;
    }
    
    private function getProducts()
    {
        return (new \yii\db\Query)
            ->from('product')
            ->select(['category_id', 'slug', 'updated_at'])
            ->where(['status' => [0, 1]])
            ->andWhere(['regexp', 'slug', '[a-zA-Z0-9]+']) // see how it looks valid URL http://www.faqs.org/rfcs/rfc2396.html
            ->each()
        ;
    }
}
