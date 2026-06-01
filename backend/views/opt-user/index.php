<?php

use yii\helpers\Html;
use yii\grid\GridView;
use common\grid\EnumColumn;
use common\models\User;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\OptUserSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Opt Users';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="opt-user-index">

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

   <!-- <p>
        <?php /*echo Html::a('Create Opt User', ['create'], ['class' => 'btn btn-success']) */?>
    </p>-->

    <?php echo GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'options' => [
            'class' => 'grid-view table-responsive'
        ],
        'columns' => [
            'id',
            'username',
            'email:email',
            [
                'class' => EnumColumn::className(),
                'attribute' => 'status',
                'enum' => User::statuses(),
                'filter' => User::statuses()
            ],
            [
                    'attribute' => 'optUserPhones.phone',
                    'value'=> function (\common\models\OptUser $model) {
                        return '' . implode(',', \yii\helpers\ArrayHelper::map($model->optUserPhones, 'id', 'phone'));
                    },
            ],
            'created_at:datetime',
            'logged_at:datetime',
            // 'updated_at',

            ['class' => 'yii\grid\ActionColumn',
                'template' => '{view}{update}'],
        ],
    ]); ?>

</div>
