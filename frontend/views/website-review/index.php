<?php

/**
 * @var $arrayDataProvider ArrayDataProvider
 */

use frontend\assets\FrontendAsset;
use yii\bootstrap\Alert;
use yii\data\ArrayDataProvider;

$this->title = 'Отзывы сайта';

$this->registerCssFile(appendTimestamp('/css/website-review-index.css'), [
    'depends' => FrontendAsset::class
]);
?>
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mdc-typography mdc-typography--headline5"><?= $this->title ?></h1>
        </div>
    </div>
    <div class="row">
        <div class="col-md-8">
            <?php echo yii\widgets\ListView::widget([
                    'dataProvider' => $arrayDataProvider,
                    'summary' => false,
                    'itemView' => '_item',
                ]); ?>
        </div>

        <div class="col-md-4">
            <?php foreach (\Yii::$app->getSession()->getAllFlashes() as $name => $config) {
                echo Alert::widget($config);
            } ?>
            
            <?= $this->render('_form', [
                'inputForm' => $inputForm,
            ]) ?>
        </div>
    </div>
</div>
