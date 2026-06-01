<?php

use backend\assets\BackendAsset;
use common\helpers\SmartDateTimeFormatHelper;
use yii\helpers\Url;

/** @var $models */

$this->title = Yii::t('backend', 'Order book');
$this->params['breadcrumbs'][] = $this->title;

$this->registerCssFile(appendTimestamp('/css/order-index-mobile.css'), [
    'depends' => BackendAsset::class
]);
?>
<ul class="mdc-list mdc-list--two-line">
    <?php $i = 0 ?>

    <?php foreach ($models as $model) { ?>
        <li class="mdc-list-item" tabindex="0">
            <a class="list__primary-action" href="<?= Url::to(['order/view', 'id' => $model->id]) ?>"></a>
            <span class="mdc-list-item__text">
                <span class="mdc-list-item__primary-text"><?= $model->name ?></span>
                <span class="mdc-list-item__secondary-text"><?= \Yii::$app->formatter->asCurrency($model->totalCost, $model->currency_code); ?></span>
            </span>
            <span class="mdc-list-item__meta list-item__meta"><?= SmartDateTimeFormatHelper::go($model->created_at) ?></span>
        </li>
        <li class="mdc-list-divider" role="separator"></li>
        <?php $i++; ?>

        <?php if ($i == 10) {break;} ?>

    <?php } ?>
</ul>



