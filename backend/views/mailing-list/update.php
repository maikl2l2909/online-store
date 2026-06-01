<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\MailingList */

$this->title = Yii::t('backend', 'Update Mailing List', [
    'modelClass' => 'Mailing List',
]) . ': ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Mailing Lists'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>
<div class="mailing-list-update">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
