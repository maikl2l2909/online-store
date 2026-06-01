<?php
    use yii\helpers\Html;
    use common\helpers\SmartDateTimeFormatHelper;
    \frontend\assets\ReviewsSliderAsset::register($this);
?>

<h3 class="banner-brand-h3">Отзывы пользователей</h3>

<div class="multiple-items col-right-slick row banner-container brand-banners col-right">
    <?php foreach($reviews as $review) {?>
        <a href=<?= isset($review['review']) ? \common\helpers\CategoryHelper::getCategoryPath($review['review']['product']['category_id'], $categoriesArray) . "/" . $review['review']['product']['slug'] : '/otzyvy-sayta' ?>>
            <div class="item reviewsBlock">
                <div class='row'>
                    <div class='col-lg-4 col-md-4 col-sm-4 col-xs-4'>
                        <?= Html::img(isset($review['productPhoto']) ? $review['productPhoto']['base_url'] . "/" . $review['productPhoto']['path'] : '@web/img/user.svg', ['class' => 'reviewImg']) ?>
                    </div>
                    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8 row nopadding">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 reviewContent">
                            <h3><?= isset($review['review']) ? $review['review']['product']['name'] : 'Отзыв о сайте' ?></h3>
                            <?= $review['review_content'] ?>
                        </div>
                    </div>
                </div>
                <div class='row reviewDesc'>
                    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8 reviewUser">
                        <?= $review['reviewer_name'] . (isset($review['review']['city_name']) ? ', '.$review['review']['city_name'] : '')?>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 reviewDate">
                        <?= SmartDateTimeFormatHelper::go($review['created_at']) ?>
                    </div>
                </div>
            </div>
        </a>
    <?php } ?>
</div>