<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\Transporter */

$this->title = 'Update Transporter: ' . ' ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Transporters', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="transporter-update">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
