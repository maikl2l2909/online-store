<?php

use yii\helpers\Html;
use yii\grid\GridView;
use common\models\Product;
use yii\bootstrap\ActiveForm;
use yii\base\DynamicModel;

$createdAt = Yii::$app->formatter->asDate($order->created_at);

$this->title = 'Добавить товар в заказ';
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Orders'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => sprintf('Заказ #%d от %s', $order->id, $createdAt), 'url' => ['view', 'id' => $order->id]];
$this->params['breadcrumbs'][] = $this->title;

// Хак для различения в POST-запросе
class SearchDynamicModel extends DynamicModel {}
class GridDynamicModel extends DynamicModel {}

// Search Dynamic Model
$searchDynamicModel = new SearchDynamicModel(['sku']);
$searchDynamicModel->addRule('sku', 'required', ['message' => 'Укажите артикул товара для поиска.']);

// Grid Dynamic Model
$gridDynamicModel = new GridDynamicModel(['order_id', 'size', 'quantity']);

// GridView + ActiveForm
if (isset($dataProvider) && $dataProvider->getTotalCount() != 0) { ?>
    <div class="product-grid-view">
        <?php $form = ActiveForm::begin(['action' => ['order/add', 'id' => $order->id]]); ?>
            <?php echo GridView::widget([
                'summary'      => false,
                'dataProvider' => $dataProvider,
                'columns' => [
                    [
                        'format' => 'raw',
                        'value' => function (Product $model) {
                            $pathPhoto = $model->getFirstPhotoHref(90, 120);
                            return Html::img($pathPhoto);
                        },
                    ],
                    [
                        'label' => 'Наименование',
                        'value' => 'name',
                    ],
                    [
                        'label' => 'Размер',
                        'format' => 'raw',
                        'value' => function (Product $model) use ($form, $gridDynamicModel) {
                            $filledSizes = $model->getFilledSizes();
                            
                            return $form
                                ->field($gridDynamicModel, "[{$model->id}]size")
                                ->dropDownList(array_combine($filledSizes, $filledSizes), ['prompt' => '', 'class' => ''])
                                ->label(false)
                            ;
                        },
                    ],
                    [
                        'label' => 'Количество',
                        'format' => 'raw',
                        'value' => function (Product $model) use ($form, $gridDynamicModel) {
                            return $form
                                ->field($gridDynamicModel, "[{$model->id}]quantity")
                                ->textInput(['class' => ''])
                                ->label(false)
                            ;
                        },
                    ],
                ],
            ]); ?>
        
        <?php echo Html::submitButton('Добавить', ['class' => 'btn btn-success']); ?>
        <?php ActiveForm::end(); ?>
    </div>
    
<?php // Форма поиска ?>
<?php } else { ?>
    <div class="product-search-form">
        <?php if (isset($dataProvider) && $dataProvider->getTotalCount() == 0) { ?>
            <div class="no-search-result" style="margin-bottom: 10px;">
                <i>Ничего не найдено.</i>
            </div>
        <?php } ?>
        
        <?php $form = ActiveForm::begin(['action' => ['order/add', 'id' => $order->id], 'method' => 'get']); ?>
            <?php echo $form->field($searchDynamicModel, 'sku')->textInput()->label('Артикул'); ?>

            <div class="form-group">
                <?php echo Html::submitButton('Найти', ['class' => 'btn btn-success']); ?>
            </div>
        <?php ActiveForm::end(); ?>
    </div>
<?php } ?>
