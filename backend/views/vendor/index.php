<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use common\enums\VendorContactMethod;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\VendorSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('backend', 'Vendors');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="vendor-index">

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a(Yii::t('backend', 'Create Vendor'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            'id',
            [
                'attribute' => 'name',
                'value' => function ($model) {
                    return Html::a($model->name, ['view', 'id' => $model->id]);
                },
                'format' => 'raw',
            ],
            'email:email',
            'phone',
            [
                'attribute' => 'return_policy',
                'value' => function (\common\models\Vendor $model) {
                    return \common\enums\ReturnPolicy::getLabel($model->return_policy);
                },
                'filter' => \common\enums\ReturnPolicy::listData(),
            ],
            //'skype',
            //'viber',
            /*[
                'attribute' => 'contact_method',
                'value' => function ($model) {
                    switch ($model->contact_method) {
                        case VendorContactMethod::SKYPE:
                            return VendorContactMethod::getLabel(VendorContactMethod::SKYPE);
                            break;
                        case VendorContactMethod::VIBER:
                            return VendorContactMethod::getLabel(VendorContactMethod::VIBER);
                            break;
                    }
                },
                'filter' => VendorContactMethod::listData(),
            ],*/
            [
                'label' => 'Район',
                'attribute' => 'neighbourhood.name',
                'value' => function ($model) {
                    return $model->neighbourhood['name'];
                },
            ],
            [
                'label' => 'Коэффициент неотправок',
                'attribute' => 'renouncement_coefficient',
                'format' => ['percent', 1],
                'hAlign' => GridView::ALIGN_RIGHT,
            ],
            'status:boolean'

            // ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>
</div>
