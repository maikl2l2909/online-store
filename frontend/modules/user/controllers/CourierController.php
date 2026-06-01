<?php

namespace frontend\modules\user\controllers;

use common\enums\CourierStatus;
use common\enums\OrderProductStatus;
use common\models\Brand;
use Yii;
use common\models\OrderProduct;
use frontend\modules\user\models\search\OrderProductSearch;
use yii\data\ActiveDataProvider;
use yii\db\Expression;
use yii\web\NotFoundHttpException;
use common\models\{Accounting, OrderStatus};
use yii\web\Response;
use yii\filters\ContentNegotiator;
use yii\filters\VerbFilter;
use yii\web\BadRequestHttpException;

class CourierController extends \yii\web\Controller
{
    public function behaviors()
    {
        return [
            [
                'class' => ContentNegotiator::className(),
                'only' => ['update'],
                'formats' => [
                    'application/json' => Response::FORMAT_JSON,
                ],
            ],
            [
                'class' => VerbFilter::className(),
                'actions' => [
                    'update' => ['post'],
                ],
            ],
        ];
    }
    
    public function actionIndex()
    {
        if (Yii::$app->user->can('courier')) {
            $searchModel = new OrderProductSearch();
            //$orderIds = Order::find()->where(['courier_id' => Yii::$app->user->id])->column();
            $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

            $dataProvider->query
                ->from('order_product')->alias('t1')
                ->addSelect('t1.*,(SELECT COUNT(order_product.id)
                       FROM `order`
                       LEFT JOIN `order_product` ON `order_product`.`order_id` = `order`.`id`
                       LEFT JOIN `product` ON `order_product`.`product_id` = `product`.`id`
                       WHERE (`order_product`.`status`=1)
                         AND (`order`.`order_status_id`=9)
                         AND (`t1`.`order_id` = `order`.`id`) ) AS `countOrderProducts`,
                          (SELECT COUNT(order_product.id)
                             FROM `order`
                             LEFT JOIN `order_product` ON `order_product`.`order_id` = `order`.`id`
                             LEFT JOIN `product` ON `order_product`.`product_id` = `product`.`id`
                             WHERE (`order_product`.`status`=1) AND (`order`.`order_status_id`=9) AND (`order_product`.`courier_status`=6 OR `order_product`.`courier_status`=4 OR `order_product`.`courier_status`=1) AND (`t1`.`order_id` = `order`.`id`)
                        ) AS `countOrderProductsInProcessing`')
                ->leftJoin('order', 't1.order_id = order.id')
                ->leftJoin('product', 't1.product_id = product.id')
                ->leftJoin('order_status', 'order.order_status_id = order_status.id')
                ->leftJoin('brand', 'product.brand_id = brand.id')
                ->andWhere(['t1.status' => OrderProductStatus::ACTIVE])
                ->andWhere(['order.order_status_id' => OrderStatus::COULD_BE_COLLECTED])
                ->groupBy('t1.id')
                ->orderBy('product.brand_id')
            ;

            // для фильтра по брендам
            $orderProducts = OrderProduct::find()->joinWith(['order', 'product', 'product.productPhotos'])->where(['order.order_status_id' => OrderStatus::COULD_BE_COLLECTED])->andWhere(['courier_status' => CourierStatus::IN_PROCESSING])->all();
            $brandsIds = [];
            foreach ($orderProducts as $orderProduct) {
               $brandsIds [] = $orderProduct->product->brand_id;
            }
            $brandsIds = array_unique($brandsIds);
            $brands = Brand::find()->where(['id' => $brandsIds])->select('name, id')->indexBy('id')->orderBy('name')->column();

            return $this->render('index', [
                'dataProvider' => $dataProvider,
                'searchModel' => $searchModel,
                'brands' => $brands,
            ]);
        } else {
            throw new NotFoundHttpException('User not found.');
        }
    }
    
    public function actionUpdate()
    {
        $orderProductId = Yii::$app->request->post('orderProductId');
        $attributeName = Yii::$app->request->post('attributeName');
        $attributeValue = Yii::$app->request->post('attributeValue');
        
        $orderProduct = OrderProduct::findOne($orderProductId);
        $orderProduct->{$attributeName} = $attributeValue;
        
        if ($orderProduct->validate() && $orderProduct->save()) {
            Accounting::createRecordFromOrderProductWhenCourierStaffed($orderProduct);
            
            return [200, 'OK'];
        }
        
        throw new BadRequestHttpException;
    }

    public function actionSiblingsOrderProducts($order_id)
    {
        $query = OrderProduct::find()->andWhere(['order_id' => $order_id]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        return $this->renderAjax('orderProductsGrid', [
            'dataProvider' => $dataProvider,
        ]);
    }
}
