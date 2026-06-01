<?php
/**
 * Created by PhpStorm.
 * User: Григорий Кулич
 * Date: 18.04.18
 * Time: 17:38
 */
?>
<div class="site-index container-fluid">
    <?php /* echo \kartik\grid\GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
    ]) */ ?>

    <div class="row">
        <?php foreach ($dataProvider->getModels() as $model) { ?>
            <div class="col-md-12">
                <?= \yii\helpers\Html::a($model->product->vendor->name, '/vendor/view') ?>
                (<?= $model->product->vendor->neighbourhood ?>)
                <?= $model->vendorOrderProductCount ?>
            </div>
        <?php } ?>
    </div>
</div>
