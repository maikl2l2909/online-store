<?php
/**
 * Created by PhpStorm.
 * User: Григорий Кулич
 * Date: 25.04.18
 * Time: 16:38
 */
?>
    <a href="<?php echo \yii\helpers\Url::to(['inbox-view', 'id' => $model->product->vendor->id]) ?>">
        <div style="height: 72px; display: flex; flex-direction: column; justify-content: center; color: rgba(0, 0, 0, 0.87)">
            <?php // $totalVendorOrderProductCount += $model->vendorOrderProductCount; ?>

            <div class="item-text">
                <?php echo \yii\helpers\Html::encode($model->product->vendor->name) ?><span style="color: rgba(0, 0, 0, 0.54); padding-left: 8px"><?php echo $model->vendorOrderProductCount ?></span>
            </div>
            <div class="secondary-text" style="font-size: 14px; line-height: 20px">
                <?php echo $model->product->vendor->neighbourhood['name'] ?>
            </div>
        </div>
    </a>
