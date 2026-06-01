<?php

use yii\helpers\Html;
use yii\widgets\ListView;

/* @var $this yii\web\View */
/* @var $searchModel courier\models\search\NeighbourhoodSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Районы-кварталы';
$this->params['breadcrumbs'][] = $this->title;

$totalOrderProductsCount = 0;
?>
<div class="neighbourhood-index">

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?php /* echo ListView::widget([
        'dataProvider' => $dataProvider,
        'itemOptions' => ['class' => 'item'],
        'itemView' => function ($model, $key, $index, $widget) {
            return Html::a(Html::encode($model->name), ['view', 'id' => $model->id]);
        },
    ]) */ ?>

    <?php foreach ($neighbourhoods as $neighbourhood) { ?>

        <div style="font-size: 16px; color: rgba(0, 0, 0, 0.87); display: flex; align-items: center">
            <div style="height: 56px; display: flex; align-items: center; width: -webkit-fill-available">
                <a href="<?php echo \yii\helpers\Url::to(['vendor/inbox', 'neighbourhood_id' => $neighbourhood->id]) ?>"
                   style="color: rgba(0, 0, 0, 0.87); width: 100%; height: 100%; display: flex; align-items: center;">
                    <div class="item-text">

                        <div class="primary-text" style="line-height: 24px">
                            <?php echo $neighbourhood->name ?><span style="color: rgba(0, 0, 0, 0.54); padding-left: 8px"><?php echo $neighbourhood->orderProductsCount ?></span>
                        </div>
                        <!--div class="secondary-text" style="font-size: 14px; line-height: 20px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis">
                            <?php // echo Yii::$app->formatter->asCurrency($model->product->getStartPrice(), 'USD') ?>
                            <?php // if (isset($model->courier_comment)) { ?>
                                <span style="color: rgba(0, 0, 0, 0.54)">
                                    <?php // echo ' — ' . $model->courier_comment ?>
                                </span>
                            <?php // } ?>
                        </div-->

                    </div>
                </a>
            </div>
        </div>

        <?php $totalOrderProductsCount += $neighbourhood->orderProductsCount ?>
    <? } ?>
    <div>Всего: <?php echo $totalOrderProductsCount ?></div>
</div>
