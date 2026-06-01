<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model common\models\Transporter */

$this->title = 'Create Transporter';
$this->params['breadcrumbs'][] = ['label' => 'Transporters', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="transporter-create">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
