<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use common\models\AttributeOptions;

/* @var $this yii\web\View */
/* @var $model common\models\AttributeOptions */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Attribute Options'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="attribute-options-view">

    <p>
        <?php echo Html::a(Yii::t('backend', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?php echo Html::a(Yii::t('backend', 'Delete'), ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => Yii::t('backend', 'Are you sure you want to delete this item?'),
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?php echo DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'attribute' => 'attribute_id',
                'value' => function (AttributeOptions $model) {
                    return $model->attributeRelation->name.' ('.$model->attributeRelation->unit.')';
                },
            ],
            'value',
        ],
    ]) ?>

</div>
