<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\ExchangeRate */

$this->title = Yii::t('backend', 'Update {modelClass}: ', [
    'modelClass' => 'Exchange Rate',
]) . ' ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Exchange Rates'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>
<div class="exchange-rate-update">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
