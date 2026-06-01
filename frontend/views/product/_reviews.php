<?php

/* @var $reviews */

use common\helpers\SmartDateTimeFormatHelper;
use yii\base\InvalidConfigException;

?>
<ul class="mdc-list mdc-list--two-line mdc-list--avatar-list review-list">
    <?php foreach ($reviews as $review) { ?>
        <li class="mdc-list-item">
            <?php if (!empty($review->user->userProfile->picture['path'])) { ?>
                <span class="mdc-list-item__graphic" aria-hidden="true">
                                <img src="<?php try {
                                    echo Yii::$app->glide->createSignedUrl([
                                        'glide/index',
                                        'path' => $review->user->userProfile->picture['path'],
                                        'w' => 100,
                                        'h' => 100,
                                        'fit' => 'crop'
                                    ], true);
                                } catch (InvalidConfigException $e) {
                                } ?>" class="img-circle" height="100px;" alt="">
                            </span>
            <?php } else { ?>
                <span class="mdc-list-item__graphic material-icons" aria-hidden="true">person</span>
            <?php } ?>
            <span class="mdc-list-item__text">
                <span class="mdc-list-item__primary-text"><?php echo $review->reviewer_name ?? '' ?></span>
                <?php echo $review->city_name
                    ? '<span class="mdc-list-item__secondary-text">' . $review->city_name . '</span>'
                    : '' ?>
                <span class="mdc-list-item__tertiary-text">
                    <span class="review-list__date"><?= SmartDateTimeFormatHelper::go($review->created_at) ?></span>
                    <span class="review-list__body mdc-typography mdc-typography--body2"><?= $review->review ?></span>
                </span>
            </span>
        </li>
    <?php } ?>
</ul>
