<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\TransportCompany */

$this->title = Yii::t('backend', 'Update {modelClass}: ', [
    'modelClass' => 'Transport Company',
]) . ' ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Transport Companies'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>
<div class="transport-company-update">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
