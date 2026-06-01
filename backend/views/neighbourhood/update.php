<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\Neighbourhood */

$this->title = Yii::t('backend', 'Update {modelClass}: ', [
    'modelClass' => 'Neighbourhood',
]) . ' ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Neighbourhoods'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>
<div class="neighbourhood-update">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
