<?php

use yii\helpers\Html;
use yii\grid\GridView;
use common\models\Attribute;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\ProductTypeSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('backend', 'Product Types');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-type-index">

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?php echo Html::a(Yii::t('backend', 'Create Product Type'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php echo GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn'],

            'id',
            'name',
            [
                'label' => Yii::t('common', 'Attributes'),
                'attribute' => 'attribute_id',
                'filter' => Attribute::find()->select(['name', 'id'])->indexBy('id')->column(),
                'value' => function ($model) {
                    return implode(', ', $model->getAttributesList());
                },
            ],
            // 'created_at',
            // 'updated_at',
            // 'created_by',
            // 'updated_by',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
