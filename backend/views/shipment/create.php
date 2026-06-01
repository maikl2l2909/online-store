<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model common\models\Shipment */

$this->title = 'Создание отправки';
$this->params['breadcrumbs'][] = ['label' => 'Отправки', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="shipment-create">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
