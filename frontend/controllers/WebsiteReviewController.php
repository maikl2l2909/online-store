<?php

namespace frontend\controllers;

use common\models\Product;
use common\models\Review;
use common\models\WebsiteReview;
use frontend\forms\WebsiteReviewForm;
use yii\data\ActiveDataProvider;
use yii\data\ArrayDataProvider;

class WebsiteReviewController extends \yii\web\Controller
{
    public function actionIndex()
    {
        $inputForm = new WebsiteReviewForm();
        
        if ($inputForm->load(\Yii::$app->request->post()) && $inputForm->validate()) {
            
            // код ниже, для ...->setFlash(), можно легко улучшить. знаешь как?
            WebsiteReview::createViaInputForm($inputForm)
                ? \Yii::$app->getSession()->setFlash('review.added', [
                    'body' => 'Спасибо, что оставили отзыв!<br><br>Мы отправили его на модерацию. После проверки он сразу же будет опубликован.',
                    'options' => ['class' => 'alert-success'],
                ])
                : \Yii::$app->getSession()->setFlash('review.failure', [
                    'body' => 'Ошибка введённых данных',
                    'options' => ['class' => 'alert-warning'],
                ]);
            
            return $this->redirect(\Yii::$app->request->getReferrer() ?: ['index']);
        }

        foreach (Review::find()->joinWith(['product', 'product.brand', 'product.productPhotos'])->active()->all() as $key => $value) {
            $productReviews[$key]['reviewer_name'] = $value->reviewer_name;
            $productReviews[$key]['review_content'] = $value->review;
            $productReviews[$key]['product_id'] = $value->product_id;
            $productReviews[$key]['product_brand'] = $value->product->brand->name;
            $productReviews[$key]['product_model_number'] = $value->product->sku;
            $productReviews[$key]['review'] = $value;
            $productReviews[$key]['created_at'] = $value->created_at;
        }
        foreach (WebsiteReview::find()->where(['active' => true])->all() as $key => $value) {
            $websiteReviews[$key]['reviewer_name'] = $value->name;
            $websiteReviews[$key]['review_content'] = $value->content;
            $websiteReviews[$key]['created_at'] = $value->created_at;
        }

        $allModels = array_merge($productReviews, $websiteReviews);

        usort($allModels, function ($a, $b) {
            return $b['created_at'] <=> $a['created_at'];
        });

        $arrayDataProvider = new ArrayDataProvider([
            'allModels' => $allModels,
            'sort' => [
                'attributes' => [
                    'created_at' => SORT_DESC
                ],
            ],
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);
        
        return $this->render('index', [
            'arrayDataProvider' => $arrayDataProvider,
            'inputForm' => $inputForm,
        ]);
    }
}
