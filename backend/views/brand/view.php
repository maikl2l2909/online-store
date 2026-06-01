<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\Brand */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('common', 'Brands'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<?php if(Yii::$app->session->hasFlash('success')):?>
    <?php echo \yii\bootstrap\Alert::widget([
        'body'=> Yii::$app->session->getFlash('success'),
        'options' => ['style' => 'background:#CB2E07; color:#fff;']
    ])?>
<?php endif; ?>
<div class="brand-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <div style="display:flex; align-items: center;">
        <?= Html::a(Yii::t('common', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('common', 'Delete'), ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => Yii::t('common', 'Are you sure you want to delete this item?'),
                'method' => 'post',
            ],
        ]) ?>

        <div style="display: flex;">

            <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data', 'style' => 'display:flex; align-items: center;']]) ?>

            <?= $form->field($modelXlsForm, 'xlsFile')->fileInput(['class' => 'btn-file'])?>

            <button class="btn btn-file">Загрузить</button>

            <?php ActiveForm::end() ?>

            <div style="display: flex; flex-direction: column; margin-left: 20px;">
                <?php if ($downloadSuccessful) { ?>
                <p>Загрузка прошла успешно</p>
                <?php } ?>

                <?php if (!empty($downloadStats)) { ?>
                <p>Моделей для загрузки : <?= $downloadStats['countExcelModel'] ?></p>
                <p>Загруженных моделей : <?= $downloadStats['countSuccessExcelModel'] ?></p>
                <p>Незагруженных моделей с ошибками : <?= $downloadStats['countErrorExcelModel'] ?></p>
                <p>Новых моделей добавлено : <?= $downloadStats['countSku'] ?></p>
                <p>Незагруженных дублей : <?= $downloadStats['duplicateExcelModel'] ?></p>
                <?php } ?>
            </div>

            <div class="thumbnail" style="display: flex; flex-direction: column; margin-left: 20px; width: 25%; word-break: break-word;">
                <p>Названия полей, которые должны быть в excel документе : </p>
                <p>Артикул, Расцветка, Размер, Штрихкод, Кол-во</p>
                <?php if ($vendorCodesFromExcelError) { ?>
                    <p style="border-top: 1px solid #cccccc">Артикулы моделей с ошибками : </p>
                    <p><?= $vendorCodesFromExcelError ?></p>
                <?php } ?>
            </div>

        </div>
    </div>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'name',
            'slug',
            'photo_base_url:url',
            'photo_path',
            'description:ntext',
            'status',
            'comment',
            [
                'attribute' => 'vendor_id',
                'value' => function ($model) {
                    return $model->vendor ? $model->vendor->name : 'не задано';
                }
            ],

            // surcharges
            'retail_absolute_surcharge',
            'retail_relative_surcharge',
            [
                'attribute' => 'retail_surcharge_status',
                'value' => function ($model) {
                    return \common\enums\SurchargeStatus::getLabel($model->retail_surcharge_status);
                },
            ],
            'wholesale_absolute_surcharge',
            'wholesale_relative_surcharge',
            [
                'attribute' => 'wholesale_surcharge_status',
                'value' => function ($model) {
                    return \common\enums\SurchargeStatus::getLabel($model->wholesale_surcharge_status);
                },
            ],
            'prepayment:boolean'
        ],
    ]) ?>

</div>
