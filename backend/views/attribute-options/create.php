<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model common\models\AttributeOptions */

$this->title = Yii::t('backend', 'Create {modelClass}', [
    'modelClass' => 'Attribute Options',
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Attribute Options'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="attribute-options-create">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
