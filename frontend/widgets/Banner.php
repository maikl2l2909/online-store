<?php

namespace frontend\widgets;

use evgeniyrru\yii2slick\Slick;
use Yii;
use yii\base\InvalidConfigException;
use yii\helpers\Html;
use yii\web\JsExpression;

class Banner
{
    public $col;
    public $width;
    public $height;
    public $photoPath;

    /**
     * Выводит список всех баннеров,
     * разбивая на группы по полю show(кол-во изображений в ряду)
     * @param $banners array список баннеров, должны быть отсортированы по полю show
     * @throws \yii\base\InvalidConfigException
     */
    public function viewBanner($banners)
    {
        if (!isset($banners[0])) {
            return;
        }

        $items = [];
        foreach ($banners as $banner) {
            $imageURL = Yii::$app->glide->createSignedUrl([
                'glide/index',
                'path' => $banner->photos[0]['path'] ?? '',
                'w' => 1220,
                // 'h' => $this->height,
                // 'fit' => 'crop',
                'q' => 85
            ], true);
            $items[] = Html::a(
                //'<div style="height: 370px; background: white center/cover no-repeat; background-image: url(' . $imageURL . ');"></div>',
                '<img data-lazy="' . $imageURL . '" style="height: 370px; width:100%;">',
                $banner->link ? : '#'
            );
        }

        try {
            echo Slick::widget([

                // HTML tag for container. Div is default.
                'itemContainer' => 'div',

                // HTML attributes for widget container
                // 'containerOptions' => ['class' => 'container'],
                'containerOptions' => ['class' => 'ref-slider'],

                // Position for inclusion js-code
                // see more here: http://www.yiiframework.com/doc-2.0/yii-web-view.html#registerJs()-detail
                'jsPosition' => yii\web\View::POS_READY,

                // It possible to use Slick.js events
                // see more: http://kenwheeler.github.io/slick/#events
                'events' => [
                    'edge' => 'function(event, slick, direction) {
                        console.log(direction);
                        // left
                    }'
                ],

                // Items for carousel. Empty array not allowed, exception will be throw, if empty
                'items' => $items,

                // HTML attribute for every carousel item
                'itemOptions' => ['class' => 'cat-image'],

                // settings for js plugin
                // @see http://kenwheeler.github.io/slick/#settings
                'clientOptions' => [
                    'autoplay' => true,
                    'dots' => true,
                    // note, that for params passing function you should use JsExpression object
                    // but pay atention, In slick 1.4, callback methods have been deprecated and replaced with events.
                    'onAfterChange' => new JsExpression('function() {console.log("The cat has shown")}'),
                    'lazyLoad' => 'ondemand',
                ],
            ]);
        } catch (\Exception $e) {
        }

        // 'СТАРЫЕ БАННЕРЫ'
        /*// Показатель текущей группы баннеров
        $currentBannerCategory = $banners[0]->show;
        $lastIndex = count($banners) - 1;
        foreach ($banners as $key => $banner) {

            // Открываем обёртку первой группы баннеров
            if ($key === 0) {
                echo '<div class="banner-category-wrap">';
            }

            // При смене группы баннеров закрываем предыдущую и открываем новую обёртку
            if ($banner->show != $currentBannerCategory) {
                echo '</div><div class="banner-category-wrap">';
                $currentBannerCategory = $banner->show;
            }

            $this->col = 12/$banner->show;
            switch ($this->col) {
                case 12:
                    $this->width  = 1024;
                    $this->height = 455;
                    break;
                case 6:
                    $this->width  = 500;
                    $this->height = 500;
                    break;
                case 4:
                    $this->width  = 325;
                    $this->height = 455;
                    break;
                case 3:
                    $this->width  = 225;
                    $this->height = 455;
                    break;
            } */?><!--
            <div class="banner-wrap inner-col-<?/*= $this->col */?>">
                <?php /*for ($i = 0; $i < $banner->show; $i++) { */?>
                    <div class="banner-pattern col-lg-<?/*= $this->col */?> col-md-<?/*= $this->col */?> col-sm-<?/*= $this->col */?> col-xs-<?/*= $this->col */?>">
                        <a href="<?/*= $banner->link ? : '#' */?>">
                            <img src="<?/*= Yii::$app->glide->createSignedUrl([
                                'glide/index',
                                'path' => $banner->bannerPhotos[$i]['path'] ?? '',
                                'w'    => $this->width,
                                'h'    => $this->height,
                                'fit'  => 'crop'
                            ], true) */?>">
                        </a>
                    </div>
                <?php /*} */?>
            </div>
            --><?php /*// Не забываем закрыть последнюю группу баннеров
             if ($key === $lastIndex) {
                echo '</div>';
            }
        }*/
    }

    /**
     * @param $banners
     * @throws InvalidConfigException
     * @throws \Exception
     */
    public function viewBannerMobile($banners)
    {
        $items = [];
        foreach ($banners as $banner) {
            $imageURL = Yii::$app->glide->createSignedUrl([
                'glide/index',
                'path' => $banner->photos[0]['path'] ?? '',
                // 'w' => $this->width,
                // 'h' => $this->height,
                // 'fit' => 'crop'
            ], true);
            $items[] = Html::a(
                '<div style="height: 183px; background: white url(' . $imageURL . ') center/cover no-repeat"></div>',
                $banner->link ? : '#'
            );
        }

        echo Slick::widget([

            // HTML tag for container. Div is default.
            'itemContainer' => 'div',

            // HTML attributes for widget container
            // 'containerOptions' => ['class' => 'container'],
            'containerOptions' => ['style' => 'margin-bottom: 8px'],

            // Position for inclusion js-code
            // see more here: http://www.yiiframework.com/doc-2.0/yii-web-view.html#registerJs()-detail
            'jsPosition' => yii\web\View::POS_READY,

            // It possible to use Slick.js events
            // see more: http://kenwheeler.github.io/slick/#events
            'events' => [
                'edge' => 'function(event, slick, direction) {
                        console.log(direction);
                        // left
                    }'
            ],

            // Items for carousel. Empty array not allowed, exception will be throw, if empty
            'items' => $items,

            // HTML attribute for every carousel item
            'itemOptions' => ['class' => 'cat-image'],

            // settings for js plugin
            // @see http://kenwheeler.github.io/slick/#settings
            'clientOptions' => [
                'autoplay' => true,
                'dots' => false,
                // note, that for params passing function you should use JsExpression object
                // but pay atention, In slick 1.4, callback methods have been deprecated and replaced with events.
                'onAfterChange' => new JsExpression('function() {console.log("The cat has shown")}'),
            ],
        ]);
    }
} ?>

