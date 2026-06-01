<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\CommonSurcharge */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Common Surcharges', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="common-surcharge-view">

    <p>
        <?php echo Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
    </p>

    <?php echo DetailView::widget([
        'model' => $model,
        'attributes' => [
            //'retail_absolute_surcharge',
            'retail_relative_surcharge',
            /*'retail_surcharge_status',
            'wholesale_absolute_surcharge',
            'wholesale_relative_surcharge',
            'wholesale_surcharge_status',*/
        ],
    ]) ?>

</div>
