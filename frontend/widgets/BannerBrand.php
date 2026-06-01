<?php

namespace frontend\widgets;

use common\models\Brand;
use Yii;
use yii\helpers\Html;
use yii\helpers\Url;

class BannerBrand
{
    public function viewBannerBrand($bannerBrandArray) {
        if (!empty($bannerBrandArray)) { ?>
            <?php $bannerBrandsh3 = (\Yii::$app->mobileDetect->isMobile() && !\Yii::$app->mobileDetect->isTablet()) ? Yii::t('frontend', 'Brands') : Yii::t('frontend', 'Popular Brands') ?>
            <h3 class="banner-brand-h3"><?php echo Html::a($bannerBrandsh3, ['brand-page/index']) ?></h3>
            <?php foreach ($bannerBrandArray as $banner) {
                $brands = Brand::find()->where(['id' => $banner->brandJson->brandJson])->all();
                foreach ($brands as $brand) {
                    if ($brand->photo_path != '' && $brand->photo_path != null) { ?>
                        <div class="banner-pattern col-lg-2 col-md-2 col-sm-2 col-xs-6">
                            <div class="banner-pattern-element">
                                <a href="<?= Url::toRoute(['brand/index', 'slug' => $brand->slug]) ?> ">
                                    <img src="<?= Yii::$app->glide->createSignedUrl([
                                        'glide/index',
                                        'path' => $brand->photo_path ?? '',
                                        'w' => 150,
                                        'h' => 100,
                                        'fit' => 'fill'
                                    ], true) ?>">
                                </a>
                            </div>
                        </div>
                    <? }
                } ?>
                <div class="clearfix"></div>
            <?php }
        }
    }
} ?>