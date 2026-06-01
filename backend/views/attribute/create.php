<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model common\models\Attribute */

$this->title = Yii::t('backend', 'Create {modelClass}', [
    'modelClass' => 'Attribute',
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Attributes'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="attribute-create">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
