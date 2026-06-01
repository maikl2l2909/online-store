<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\OptUser */

$this->title = 'Update Opt User: ' . ' ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Opt Users', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="opt-user-update">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
