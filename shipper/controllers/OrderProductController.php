<?php

namespace shipper\controllers;

use common\enums\CourierStatus;
use common\models\Brand;
use Yii;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use yii\helpers\StringHelper;
use shipper\models\OrderProductForm;
use common\models\OrderProduct;
use common\models\OrderStatus;

class OrderProductController extends Controller
{
    /** @var \yii\web\Request */
    public $request;

    /** @var \common\models\User */
    public $user;

    /**
     * Внедряем зависимости через конструктор
     *
     * @param string $id
     * @param \yii\base\Module $module
     * @param array $config
     */
    public function __construct($id, $module, $config = [])
    {
        parent::__construct($id, $module, $config);

        $this->request = Yii::$app->request;
        $this->user = Yii::$app->user->identity;
    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => VerbFilter::className(),
                'actions' => [
                    'send' => ['post'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $query = $this->getOrderProductQuery();

        $orderProductForm = new OrderProductForm();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => false,
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        if ((\Yii::$app->request->get('count') != null) && $this->request->get('count') < $dataProvider->getTotalCount()) {
            $countNewReceivedOrderProduct = $dataProvider->getTotalCount() - $this->request->get('count');
            $count = $this->request->get('count');
            $notification = true;
        } else {
            $count = $dataProvider->getTotalCount();
            $countNewReceivedOrderProduct = 0;
            $notification = false;
        }

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'orderProductForm' => $orderProductForm,
            'user' => $this->user,
            'count' => $count,
            'countNewReceivedOrderProduct' => $countNewReceivedOrderProduct,
            'notification' => $notification,
        ]);
    }

    public function actionSend()
    {
        $query = $this->getOrderProductQuery();

        $models = $query
            ->indexBy('id')
            ->all()
        ;

        /** @var array POST-данные формы */
        $data = $this->request->post();

        /** @var string Название класса формы с которой загружаются данные в модель */
        $formName = StringHelper::basename(OrderProductForm::class);

        if (Model::loadMultiple($models, $data, $formName) && Model::validateMultiple($models)) {
            $orderStatuses = OrderStatus::find()->asArray()->orderBy('order ASC')->indexBy('id')->all();

            foreach ($models as $model) {
                $model->save();

                # выставляем заказу статус "Наличие уточнено", если всем
                # товарам из заказа проставили статус поставщика
                $count = (new \yii\db\Query)
                    ->from('{{%order_product}}')
                    ->where([
                        'order_id' => $model->order_id,
                        'vendor_status' => null,
                    ])
                    ->count()
                ;

                if ($count == 0 && ($orderStatuses[$model->order->order_status_id]['order'] < $orderStatuses[OrderStatus::PROCESSING]['order'])) {
                    $model->order->updateAttributes([
                        'order_status_id' => \common\models\OrderStatus::PROCESSING,
                    ]);
                }
                # ./
            }
        }

        $this->redirect(['index']);
    }

    private function getOrderProductQuery()
    {
        return OrderProduct::find()
            ->select([/* выбрать конкретные поля */])
            ->joinWith(['order', 'product'])
            ->where([
                '{{%order}}.order_status_id' => [
                    OrderStatus::ADOPTED,
                    OrderStatus::AVAILABILITY_REQUESTED,
                    OrderStatus::PROCESSING,
                    OrderStatus::EQUIPMENT,
                    OrderStatus::COULD_BE_COLLECTED,

                ],
                '{{%order_product}}.courier_status' => [
                    CourierStatus::ORDERED,
                    CourierStatus::RESERVE,
                    CourierStatus::TAKE_AWAY,
                    CourierStatus::IN_PROCESSING,
                ],
                //'{{%order_product}}.vendor_status' => null,
                '{{%product}}.vendor_id' => $this->user->vendor_id,
            ])
            ->andWhere(['!=', '{{%product}}.brand_id', Brand::SALE_BRAND_ID])
            ->andWhere(['order_product.status' => STATUS_ACTIVE])
        ;
    }
}
