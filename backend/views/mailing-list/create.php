<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model common\models\MailingList */

$this->title = Yii::t('backend', 'Create Mailing List', [
    'modelClass' => 'Mailing List',
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Mailing Lists'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="mailing-list-create">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
