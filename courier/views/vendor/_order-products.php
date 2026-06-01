<?php
/**
 * Created by PhpStorm.
 * User: Григорий Кулич
 * Date: 24.04.18
 * Time: 12:38
 */
?>

    <div style="color: rgba(0, 0, 0, 0.87); display: flex; align-items: center">
        <div style="height: 72px; display: flex; align-items: center; width: -webkit-fill-available">
            <?php echo \yii\helpers\Html::img($model->product->getFirstPhotoHref(40, 40), [
                'style' => 'border-radius: 50%; margin-right: 16px'
            ]) ?>
            <a href="<?php echo \yii\helpers\Url::to(['order-product-view', 'id' => $model->id]) ?>" style="color: rgba(0, 0, 0, 0.87); width: 100%">
                <div class="item-text">
                    <div class="primary-text" style="line-height: 24px">
                        <?php echo $model->product->category->productType->name . ' ' . $model->product->sku ?><span style="color: rgba(0, 0, 0, 0.54); padding-left: 8px"><?php echo $model->size ?></span>
                    </div>
                    <div class="secondary-text" style="font-size: 14px; line-height: 20px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis">
                        <?php echo Yii::$app->formatter->asCurrency($model->product->getStartPrice(), 'USD') ?>
                        <?php if (isset($model->courier_comment)) { ?>
                            <span style="color: rgba(0, 0, 0, 0.54)">
                                <?php echo ' — ' . $model->courier_comment ?>
                            </span>
                        <?php } ?>
                    </div>
                </div>
            </a>
        </div>
        <div class="icon" style="margin-left: auto; height: 24px; width: 24px; text-align: center;">
            <!--i class="fa fa-ellipsis-v"></i-->
            <?php \yii\bootstrap\Modal::begin([
                'header' => false,
                'toggleButton' => ['tag' => 'i', 'label' => '', 'class' => 'fa fa-ellipsis-v', 'style' => 'color: rgba(0, 0, 0, 0.54)'],
            ]);

            echo 'Say hello...';

            \yii\bootstrap\Modal::end(); ?>
        </div>
    </div>

