<?php

/* @var $this yii\web\View */
/* @var $model common\models\Order */

$this->title = Yii::t('backend', 'Update Order: ') . ' ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Orders'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>
<div class="order-update">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
