<?php
/* @var $this \yii\web\View */
/* @var $dataProvider \yii\data\ActiveDataProvider */

$this->title = \Yii::t('backend', 'Not received orders statistics');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="NotReceivedOrdersStatistic">
    <?php echo \yii\grid\GridView::widget([
        'dataProvider' => $dataProvider,
        'summary' => false,
        'columns' => [
            [
                'label' => \Yii::t('backend', 'Date'),
                'attribute' => 'date',
            ],
            [
                'label' => \Yii::t('backend', 'Coefficient not received orders at the point of issue'),
                'attribute' => 'coefficient',
                'format' => ['percent', 2],
            ],
        ],
    ]); ?>
</div>
