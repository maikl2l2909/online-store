<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\AppConfig */

$this->title = Yii::t('backend', 'Update Application Settings', [
    'modelClass' => 'App Config',
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'App Configs'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>
<div class="app-config-update">
    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>
</div>
