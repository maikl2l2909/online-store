<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 26.08.2019
 * Time: 17:25
 */

/**
 * @var $product \common\models\Product
 */
?>
<?php \yii\widgets\Pjax::begin(['timeout' => 10000]); ?>

<?= \yii\grid\GridView::widget([
    'id' => 'ttt',
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'columns' => [
        //['class' => 'yii\grid\SerialColumn'],

        'id',
        [
            'attribute' => 'name',
            'format' => 'raw',
            'value' => function (\common\models\Brand $model) {
                return \yii\helpers\Html::a($model->name, ['/brand/view', 'id' => $model->id]);
            }
        ],
        'status:boolean:Активен',
    ],
]); ?>


<?php \yii\widgets\Pjax::end(); ?>
