<?php

/**
 * @see https://trello.com/c/QRLYRyMs
 */

use backend\assets\BackendAsset;
use common\models\Page;
use frontend\assets\DeliveryAsset;
use frontend\assets\FrontendAsset;
use yii\db\Query;

// additional css & js here
DeliveryAsset::register($this);

$this->title = 'Доставка';

$isoCode = \Yii::$app->isoCode;

$headContent = (new Query)
    ->from('page')
    ->select('body')
    ->where(['slug' => 'delivery-HEAD'])
    ->andWhere(['status' => Page::STATUS_PUBLISHED])
    ->scalar();
;

$tabs = [
    'RU' => 'Россия',
    'BY' => 'Беларусь',
    'UA' => 'Украина',
    'KZ' => 'Казахстан',
    'OTHER' => 'Другие страны',
];

foreach ($tabs as $id => $title) {
    $exists = (new Query)
        ->from('page')
        ->where([
            'slug' => sprintf('delivery-%s', $id),
            'status' => Page::STATUS_PUBLISHED,
        ])
        ->exists()
    ;
    
    if (!$exists && 'RU' !== $id) {
        unset($tabs[$id]);
    }
}

if (isset($tabs[$isoCode])) {
    $tabTitle = $tabs[$isoCode];
    unset($tabs[$isoCode]);
    $tabs = array_merge([$isoCode => $tabTitle], $tabs);
}

$activateTab = function ($id) use ($tabs) {
    return 0 === array_search($id, array_keys($tabs)) ? 'active' : null;
};

$this->registerCssFile(appendTimestamp('/css/delivery-page-index.css'), [
    'depends' => FrontendAsset::class
]);
?>
<div id="delivery">
    <div class="container">
        <?php if ($headContent) { ?>
            <div class="row">
                <div class="col-md-12">
                    <?= $headContent ?>
                </div>
            </div>
        <?php } ?>
        
        <div class="row">
            <div class="col-md-12">
                <ul class="nav nav-tabs" role="tablist">
                    <?php foreach ($tabs as $id => $title) { ?>
                        <li role="presentation" class="<?= $activateTab($id) ?>">
                            <a href="#<?= $id ?>" aria-controls="<?= $id ?>" role="tab" data-toggle="tab">
                                <?= $title ?>
                            </a>
                        </li>
                    <?php } ?>
                </ul>
                
                <div class="tab-content">
                    <?php foreach ($tabs as $id => $title) { ?>
                        <div role="tabpanel" class="tab-pane <?= $activateTab($id) ?>" id="<?= $id ?>">
                            <br>
                            <?php echo (new Query)
                                ->from('page')
                                ->select('body')
                                ->where(['slug' => sprintf('delivery-%s', $id)])
                                ->scalar()
                            ; ?>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>
