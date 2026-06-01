<?php

namespace frontend\controllers;

use common\enums\Country;
use League\Flysystem\Adapter\Local;
use League\Flysystem\Filesystem;
use Yii;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use common\models\ProductSize;
use common\models\Size;
use common\models\Product;
use frontend\models\OrderForm;
use frontend\models\ProductViewed;

class CartController extends Controller
{
    public $behaviorOffStatus = false;

    public function actionIndex()
    {
        if (\Yii::$app->mobileDetect->isMobile() && !\Yii::$app->mobileDetect->isTablet()) {
            return $this->actionIndexMobile();
        }

        (new \frontend\controllers\PageCart())->updateAll();
        $positions = \Yii::$app->cart->getPositions();

        $form = new OrderForm();
        
        $productViewed = (new ProductViewed)->get();
        $products = Product::findAll($productViewed);
        
        return $this->render('index',[
            'positions' => $positions,
            'model' => $form,
            'products' => $products,
        ]);
    }
    
    public function actionCartWidget()
    {
        require(Yii::getAlias('@frontend') . '/views/cart/cart-widget.php');
    }

    public function actionAddToCart($id)
    {
        
        $cart = new \frontend\controllers\PageCart();
        $productSizeModel = new ProductSize();

        $post = Yii::$app->request->post();

        // см. product модель, afterFind (способ для отключения behaviours при выгрузке модели по связи), удаляет лишние запросы от behaviour
        $this->behaviorOffStatus = true;

        $model = Product::findOne($id);

        if($productSizeModel->load($post) && $productSizeModel->validate(false)){
            $sizeModel = Size::findOne(['id' => $productSizeModel->name]);
            $model->size = $sizeModel->value ?? 1000;

            if ($model) {
                $cart->put($model, 1);
            }
        }

    }

    public function actionUpdate()
    {
        $post = Yii::$app->request->post();

        $model = Product::findOne($post['id']);
        $model->size = isset($post['size']) ? $post['size'] : 1000;

        if ($model) {
            $cart = (new \frontend\controllers\PageCart())->update($model, $post['quantity']);
        }
    }

    public function actionDelete()
    {
        $post = Yii::$app->request->post();

        $model = Product::findOne($post['id']);
        $model->size = isset($post['size']) ? $post['size'] : 1000;

        if ($model) {
            $cart = (new \frontend\controllers\PageCart())->remove($model);
        }
    }
    
    public function actionFormat()
    {
        $data = Yii::$app->request->post();
        $count = (int) $data['count'];
        $price = preg_replace('/[^\d\,\.]/', null, $data['price']);
        $price = (float) str_replace(',', '.', $price);
        return Yii::$app->formatter->asCurrency($count * $price);
    }

    public function actionOrder () {
        $country = Country::getActive();
        (new \frontend\controllers\PageCart())->updateAll();
        $positions = \Yii::$app->cart->getPositions();

        /* Если в корзине есть товары, которых нет в наличии, редиктим пользователя обратно в корзину и показываем сообщение к призыву удаления этих товаров. */
        $allowCreateOrder = true;
        $maxOrderProductCondition = true;

        foreach ($positions as $position) {
            foreach ($position as $size => $model) {
                $model->status === STATUS_ACTIVE && $model->brand->status === STATUS_ACTIVE && (in_array($model->size, $model->productSizesList($model->id)) || $model->category->getProductType()->one()->name == 'Сумка') ?: ($allowCreateOrder = false);
                $model->quantity <= 10 ?: ($maxOrderProductCondition = false);
            }
        }

        if (!$allowCreateOrder) {
            Yii::$app->session->setFlash('alert', [
                'body' => "Для оформления заказа, пожалуйста, удалите товары, которых нет в наличии.",
                'options' => ['class' => 'alert-danger']
            ]);

            return $this->redirect(['cart/index']);
        }

        // условие на кол-во заказанных товаров (не больше 50 для 1 размера)
        if (!$maxOrderProductCondition) {
            Yii::$app->session->setFlash('alert', [
                'body' => "Максимальное кол-во товаров одного размера не должно превышать 10.",
                'options' => ['class' => 'alert-danger']
            ]);

            return $this->redirect(['cart/index']);
        }
        /**********************************************************/

        $form = new OrderForm();

        $productViewed = (new ProductViewed)->get();
        $products = Product::findAll($productViewed);
        
        return $this->render('order-details',[
            'positions' => $positions,
            'model' => $form,
            'products' => $products,
            'country' => $country,
        ]);

    }

    public function actionThankYou ()
    {
        return $this->render('thank-you');
    }

    public function actionIndexMobile()
    {
        $positions = \Yii::$app->cart->getPositions();

        $form = new OrderForm();

        $productViewed = (new ProductViewed)->get();
        $products = Product::findAll($productViewed);

        return $this->render('index-mobile',[
            'positions' => $positions,
            'model' => $form,
            'products' => $products,
        ]);
    }
}
