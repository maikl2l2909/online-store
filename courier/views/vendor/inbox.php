<?php

use yii\helpers\Html;
use yii\widgets\ListView;

/* @var $this yii\web\View */
/* @var $searchModel courier\models\search\VendorSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Поставщики';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="vendor-index">

    <?php echo $this->render('_search', ['model' => $searchModel]); ?>

    <?php
    /** @var int */
    $totalVendorOrderProductCount = 0;
    
    echo ListView::widget([
        'dataProvider' => $dataProvider,
        'itemOptions' => [
            'class' => 'item',
            'style' => 'height: 72px; font-size: 16px; font-weight: 400'],
        'itemView' => '_inbox-vendors'
    ]);
    
    echo '<b>Всего: </b>' . $totalVendorOrderProductCount;
    ?>

</div>
