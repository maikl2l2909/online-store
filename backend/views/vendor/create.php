<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model common\models\Vendor */

$this->title = Yii::t('backend', 'Create Vendor');
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Vendors'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="vendor-create">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
