<?php

use yii\helpers\Html;
use yii\helpers\Url;

?>
<div class="mdc-card mdc-card--outlined review-card">
    <div class="review-card__primary">
        <div class="mdc-list-item__graphic material-icons">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40"><g fill="none" fill-rule="evenodd"><path d="M20 0C8.96 0 0 8.96 0 20s8.96 20 20 20 20-8.96 20-20S31.04 0 20 0z" fill="#9e9e9e" fill-rule="nonzero"></path><path d="M20 17.727c2.767 0 5-2.233 5-5s-2.233-5-5-5-5 2.233-5 5 2.233 5 5 5zm0 2.954c-6.11 0-10.908 2.954-10.908 5.681A13.018 13.018 0 0 0 20 32.271c4.552 0 8.598-2.354 10.908-5.909 0-2.727-4.798-5.68-10.908-5.68z" fill="#ececec" fill-rule="nonzero"></path><path d="M0 0h40v40H0z"></path></g></svg>
        </div>
        <span class="mdc-list-item__text">
            <div class="review-card__title mdc-typography mdc-typography--body2"><?php echo Html::encode($model['reviewer_name']) ?></div>
            <span class="review-card__subtitle mdc-typography mdc-typography--body2"><?= \Yii::$app->formatter->asDate($model['created_at']) ?>
                <?php echo isset($model['product_id'])
                    ? 'о модели ' . Html::a(
                        '«' . $model['product_brand'] . $model['product_id'] . '<i class="material-icons" aria-hidden="true"></i>' . '»',
                        [
                            'product/index',
                            'categoryPath' => $model['review']->product->getCategoryPath(),
                            'slug' => $model['review']->product->slug
                        ],
                        ['target' => '_blank']
                    )
                    : 'о сайте в целом'
                ?>
            </span>
        </span>
    </div>
    <div class="review-card__secondary mdc-typography mdc-typography--body2">
        <?php echo \yii\helpers\HtmlPurifier::process($model['review_content']) ?>
    </div>
</div>