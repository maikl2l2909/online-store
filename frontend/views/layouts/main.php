<?php

use common\widgets\DbText;
use yii\helpers\ArrayHelper;
use yii\widgets\Breadcrumbs;
use yii\bootstrap\Alert;

/* @var $this \yii\web\View */
/* @var $content string */

$containerCssClassName = (Yii::$app->mobileDetect->isMobile() || Yii::$app->mobileDetect->isPhone()) ? 'container' : 'container';

if (Yii::$app->mobileDetect->isMobile() && !\Yii::$app->mobileDetect->isTablet()) {
    $this->beginContent('@frontend/views/layouts/base-mobile.php',
        ['containerCssClassName' => $containerCssClassName]);
} else {
    $this->beginContent('@frontend/views/layouts/base.php',
        ['containerCssClassName' => $containerCssClassName]);
}
?>
    <div class="container mdc-layout-grid">

        <?php if(Yii::$app->session->hasFlash('alert')):?>
            <?php echo Alert::widget([
                'body'=>ArrayHelper::getValue(Yii::$app->session->getFlash('alert'), 'body'),
                'options'=>ArrayHelper::getValue(Yii::$app->session->getFlash('alert'), 'options'),
            ])?>
        <?php endif; ?>
        
        <?php if (Yii::$app->session->hasFlash('changedWholesalePriceType')) {
            echo Alert::widget([
                'body' => ArrayHelper::getValue(Yii::$app->session->getFlash('changedWholesalePriceType'), 'body'),
                'options' => [
                    'class' => 'alert-warning',
                ],
            ]);
        } ?>

        <!-- Example of your ads placing -->
        <?php echo DbText::widget([
            'key' => 'ads-example'
        ]) ?>
        <?php /*<div id="grably-button" data-uuid="001d2e62-8ffa-5997-b969-9f34609634f7" data-position="position-left" data-color="#008ad1 " style="background-color: #008ad1 ; color: white"></div>*/ ?>
        <?php echo $content ?>

    </div>
<?php $this->endContent() ?>