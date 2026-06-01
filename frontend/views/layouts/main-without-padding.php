<?php
/* @var $this \yii\web\View */
use yii\helpers\ArrayHelper;
use yii\widgets\Breadcrumbs;
use yii\bootstrap\Alert;

/* @var $content string */

/*
 * Отличается отсутствием горизонтального padding у контейнера -> .container[-fluid]
*/

$containerCssClassName = (Yii::$app->mobileDetect->isMobile() || Yii::$app->mobileDetect->isPhone()) ? 'container-fluid' : 'container';
$this->beginContent('@frontend/views/layouts/base.php', ['containerCssClassName' => $containerCssClassName]);
?>
    <div class="<?= $containerCssClassName ?>" style="padding-left: 0px; padding-right: 0px">

        <?php if(Yii::$app->session->hasFlash('alert')):?>
            <?php echo \yii\bootstrap\Alert::widget([
                'body'=>ArrayHelper::getValue(Yii::$app->session->getFlash('alert'), 'body'),
                'options'=>ArrayHelper::getValue(Yii::$app->session->getFlash('alert'), 'options'),
            ]); ?>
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
        <?php echo \common\widgets\DbText::widget([
            'key' => 'ads-example'
        ]); ?>
        <?php /*<div id="grably-button" data-uuid="001d2e62-8ffa-5997-b969-9f34609634f7" data-position="position-left" data-color="#008ad1 " style="background-color: #008ad1 ; color: white"></div>*/ ?>
        <?php echo $content ?>

    </div>
<?php $this->endContent() ?>