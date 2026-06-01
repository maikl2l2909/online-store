<?php

namespace console\controllers;

class PageController extends \yii\console\Controller
{
    public function actionCreateDeliveryPages()
    {
        $start = microtime(true);
        
        $items = [
            ['title' => '#доставка Россия',        'slug' => 'delivery-RU',    'body' => '<p>Здравствуй, Россия!</p>'],
            ['title' => '#доставка Беларусь',      'slug' => 'delivery-BY',    'body' => '<p>Вітаю, Беларусь!</p>'],
            ['title' => '#доставка Украина',       'slug' => 'delivery-UA',    'body' => '<p>Привіт, Україно!</p>'],
            ['title' => '#доставка Казакстан',     'slug' => 'delivery-KZ',    'body' => '<p>Сәлем, Қазақстан!</p>'],
            ['title' => '#доставка Другие страны', 'slug' => 'delivery-OTHER', 'body' => '<p>Hello, World!</p>'],
        ];
        
        foreach ($items as $item) {
            $page = new \common\models\Page;
            $page->title = $item['title'];
            $page->slug = $item['slug'];
            $page->body = $item['body'];
            $page->status = \common\models\Page::STATUS_DRAFT;
            $page->save();
        }
        
        \yii\helpers\Console::output('Время добавления страниц: ' . round(microtime(true) - $start, 2) . ' сек');
    }
    
    public function actionCreateDeliveryHeadPage()
    {
        $start = microtime(true);
        
        $page = new \common\models\Page;
        $page->title = '#доставка Общее';
        $page->slug = 'delivery-HEAD';
        $page->body = '<p>Общие условия доставки.</p>';
        $page->status = \common\models\Page::STATUS_DRAFT;
        $page->save();
        
        \yii\helpers\Console::output('Время добавления страницы: ' . round(microtime(true) - $start, 2) . ' сек');
    }
}
