<?php
use yii\widgets\Breadcrumbs;

// Если не задан в SEO-модуле
$this->title = 'Бренды интернет-магазина Модная мода';
$defaultDescription = 'Бренды интернет-магазина Модная мода';
$checkDb = true;
Yii::$app->seotools->setMeta([
    'title' => $this->title,
    'description' => $defaultDescription,
], false, $checkDb );

$this->params['breadcrumbs'][] = 'Бренды';
?>
<div style="width: 100%; background: #fff; padding: 12px 16px 0; box-shadow: 0 1px 3px -1px rgba(0, 0, 0, .4); margin-top: 8px;">
    <div style="margin: 0px 0px 10px 15px;">
        <?php echo Breadcrumbs::widget([
            'homeLink' => ['label' => 'Женщинам', 'url' => '/'],
            'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
        ]) ?>
        <h1><?= 'Бренды' ?></h1>
    </div>

    <div style="display: inline-block;">
        <?php foreach ($brands as $brand) {
            if ($brand->photo['path'] != '' && $brand->photo['path'] != null) { ?>
                <div class="banner-pattern col-lg-2 col-md-2 col-sm-2 col-xs-6">
                    <div class="banner-pattern-element">
                        <a href="<?= \yii\helpers\Url::toRoute(['brand/index', 'slug' => $brand->slug]) ?> ">
                            <img style="width: 150px; height: 100px;" src="<?= Yii::$app->glide->createSignedUrl([
                                'glide/index',
                                'path' => $brand->photo['path'] ?? '',
                                'w' => 150,
                                'h' => 100,
                                'fit' => 'fill'
                            ], true) ?>">
                        </a>
                    </div>
                </div>
            <? } else { ?>
                <div class="banner-pattern col-lg-2 col-md-2 col-sm-2 col-xs-6">
                    <div class="banner-pattern-element">
                        <a href="<?= \yii\helpers\Url::toRoute(['brand/index', 'slug' => $brand->slug]) ?> ">
                            <div class="thumbnail" style="
                            font-size: 1.2em;
                            height: 100px;
                            box-sizing: border-box;
                            margin-bottom: 0;
                            display: flex;
                            align-items: center;
                            justify-content: center;">
                                <?= $brand->name ?>
                            </div>
                        </a>
                    </div>
                </div>
           <?php }
        } ?>
    </div>

</div>