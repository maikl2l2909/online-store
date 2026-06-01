<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model common\models\TransportCompany */

$this->title = Yii::t('backend', 'Create {modelClass}', [
    'modelClass' => 'Transport Company',
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Transport Companies'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="transport-company-create">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
