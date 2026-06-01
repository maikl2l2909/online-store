<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Общая надбавка';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="common-surcharge-index">



    <?php echo GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            //'id',
            //'retail_absolute_surcharge',
            'retail_relative_surcharge',
            /*'retail_surcharge_status',
            'wholesale_absolute_surcharge',
            'wholesale_relative_surcharge',
            'wholesale_surcharge_status',*/

            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{view}{update}',
            ],
        ],
    ]); ?>

</div>
