<?php

namespace frontend\modules\user\controllers;

use common\models\query\OrderQuery;
use Yii;
use frontend\modules\user\models\search\OrderSearch;
use backend\models\search\OrderProductSearch;
use common\models\Order;
use yii\web\NotFoundHttpException;
use backend\models\search\ProductSimpleSearch;
use common\models\OrderProduct;
use common\models\Product;

class OrderController extends \yii\web\Controller
{
    public function actionIndex()
    {
        /**
         * @todo настроить \common\behaviors\GlobalAccessBehavior для всего модуля user
         * @see ./backend/confing/web.php
         */
        if (!\Yii::$app->user->id) {
            return $this->redirect(['sign-in/login']);
        }
        
        $searchModel = new OrderSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /* Пользователи не могут самостоятельно изменять данные заказа, могут только трогать товары. */
    /**
     * Displays a single Order model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $searchModel = new OrderProductSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['order_id' => $id]);
        
        // $dataProvider->query->select(['*, COUNT(*) AS countGroupProduct']);
        // $dataProvider->query->groupBy('product_id');
        
        $dataProvider->pagination->setPageSize(0);
        
        return $this->render('view', [
            'model' => $this->findModel($id),
            'dataProvider' => $dataProvider,
        ]);
    }
    
    public function actionAdd($id)
    {
        $order = $this->findModel($id);
        
        if ($params = Yii::$app->request->post('GridDynamicModel')) {
            foreach ($params as $productId => $data) {
                
                // вытягиваем розничную и опотовую цену
                $productModel = Product::findOne($productId);
                $priceRetailFinal = $productModel->price_retail_final;
                $priceWholesaleFinal = $productModel->price_wholesale_final;

                for ($i = 0; $i < $data['quantity']; $i++) {
                    $orderProduct = new OrderProduct;
                    $orderProduct->order_id = $order->id;
                    $orderProduct->product_id = $productId;
                    $orderProduct->price_retail_final = $priceRetailFinal;
                    $orderProduct->price_wholesale_final = $priceWholesaleFinal;
                    $orderProduct->quantity = 1;
                    $orderProduct->size = $data['size'];
                    $orderProduct->save();
                }
            }
            
            return $this->redirect(['view', 'id' => $order->id]);
        }
        
        if ($params = Yii::$app->request->post('SearchDynamicModel')) {
            $searchModel = new ProductSimpleSearch;
            $dataProvider = $searchModel->search($params);
        }
        
        return $this->render('@backend/views/order/add', [
            'order' => $order,
            'dataProvider' => $dataProvider ?? null,
        ]);
    }

    /**
     * Finds the Order model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Order
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Order::find()->where(['id' => $id, 'user_id' => Yii::$app->user->id])->one()) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
