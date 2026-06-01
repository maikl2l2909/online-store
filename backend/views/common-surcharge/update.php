<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\CommonSurcharge */

$this->title = 'Редактирование общей надбавки';
$this->params['breadcrumbs'][] = ['label' => 'Common Surcharges', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="common-surcharge-update">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
