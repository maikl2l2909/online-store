<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
use common\models\Category;
use common\models\ProductType;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\CategorySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('backend', 'Product Categories');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="category-index">

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a(Yii::t('backend', 'Create Category'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn'],

            'id',
            
            [
                'attribute' => 'parent_id',
                'filter' => ArrayHelper::map(Category::getAllParentCategories(), 'id', function (Category $category) {
                    return sprintf('%s (id=%d)', $category->name, $category->id);
                }),
                'value' => function (Category $category) {
                    $name = @$category->parentCategory->name;
                    $id = @$category->parentCategory->id;
                    
                    if ( ! $name ) {
                        return false;
                    }
                    
                    return sprintf('%s (id=%d)', $name, $id);
                },
            ],
            [
                'attribute' => 'name',
                'filter' => ArrayHelper::map(Category::find()->all(), 'id', 'name'),
            ],
            [
                'attribute' => 'product_type_id',
                'value' => 'productType.name',
                'filter' => ArrayHelper::map(ProductType::find()->all(), 'id', 'name'),
            ],
            
            'slug',

            // 'short_description:ntext',
            // 'description:ntext',
            // 'status',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>
</div>
