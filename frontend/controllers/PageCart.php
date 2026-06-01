<?php

namespace frontend\controllers;

use cheatsheet\Time;
use common\models\Product;
use League\Flysystem\Filesystem;
use League\Flysystem\Adapter\Local;
use yz\shoppingcart\CartActionEvent;
use yz\shoppingcart\CartPositionInterface;
use yz\shoppingcart\CostCalculationEvent;
use yz\shoppingcart\ShoppingCart;

class PageCart extends ShoppingCart
{
    /**
     * @param CartPositionInterface $position
     * @param int $quantity
     */
    public function put($position, $quantity = 1)
    {
        // 1000 временный размер для товаров без размера (прим. "Сумки")
        $position->size = $position->size ? $position->size : 1000;
        if (isset($this->_positions[$position->getId()][$position->size])) {
            $this->_positions[$position->getId()][$position->size]->setQuantity(
                $this->_positions[$position->getId()][$position->size]->getQuantity() + $quantity);
        } else {
            $position->setQuantity($quantity);
            $this->_positions[$position->getId()][$position->size] = $position;
        }
        $this->trigger(self::EVENT_POSITION_PUT, new CartActionEvent([
            'action' => CartActionEvent::ACTION_POSITION_PUT,
            'position' => $this->_positions[$position->getId()][$position->size],
        ]));
        $this->trigger(self::EVENT_CART_CHANGE, new CartActionEvent([
            'action' => CartActionEvent::ACTION_POSITION_PUT,
            'position' => $this->_positions[$position->getId()][$position->size],
        ]));

        if ($this->storeInSession)
            $this->saveToSession();
    }

    /**
     * @param CartPositionInterface $position
     * @param int $quantity
     */
    public function update($position, $quantity)
    {
        if ($quantity <= 0) {
            $this->remove($position);
            return;
        }
        if ($position->size != null) {
            if (isset($this->_positions[$position->getId()][$position->size])) {
                $this->_positions[$position->getId()][$position->size]->setQuantity($quantity);
            } else {
                $position->setQuantity($quantity);
                $this->_positions[$position->getId()][$position->size] = $position;
            }
            $this->trigger(self::EVENT_POSITION_UPDATE, new CartActionEvent([
                'action' => CartActionEvent::ACTION_UPDATE,
                'position' => $this->_positions[$position->getId()][$position->size],
            ]));
            $this->trigger(self::EVENT_CART_CHANGE, new CartActionEvent([
                'action' => CartActionEvent::ACTION_UPDATE,
                'position' => $this->_positions[$position->getId()][$position->size],
            ]));
        }

        if ($this->storeInSession)
            $this->saveToSession();
    }

    /* Обновляет все цены у товаров, которые находятся в корзине для покупок */
    public function updateAll()
    {
        $positions = $this->_positions;
        $products = Product::find()->where(['id' => array_keys($positions)])->indexBy('id')->all();

        foreach ($positions as $id => $position) {
            foreach ($position as $size => $model) {
                $this->_positions[$id][$size]['price'] = $products[$id]->price;
                $this->_positions[$id][$size]['price_retail_final'] = $products[$id]->price_retail_final;
                $this->_positions[$id][$size]['price_wholesale_final'] = $products[$id]->price_wholesale_final;
                $this->_positions[$id][$size]['status'] = $products[$id]->status;
            }
        }

        if ($this->storeInSession)
            $this->saveToSession();
    }

    /**
     * Removes position from the cart
     * @param CartPositionInterface $position
     */
    public function remove($position)
    {
        if ($position->size != null) {
            $this->trigger(self::EVENT_BEFORE_POSITION_REMOVE, new CartActionEvent([
                'action' => CartActionEvent::ACTION_BEFORE_REMOVE,
                'position' => $this->_positions[$position->id][$position->size],
            ]));
            $this->trigger(self::EVENT_CART_CHANGE, new CartActionEvent([
                'action' => CartActionEvent::ACTION_BEFORE_REMOVE,
                'position' => $this->_positions[$position->id][$position->size],
            ]));

            unset($this->_positions[$position->id][$position->size]);

            if (empty($this->_positions[$position->id])) {
                unset($this->_positions[$position->id]);
            }
            if ($this->storeInSession)
                $this->saveToSession();
        }
    }

    /**
     * @return int
     */
    public function getCount()
    {
        $count = 0;
        foreach ($this->_positions as $position) {
            foreach ($position as $size => $value) {
                $count += (double)$value->getQuantity();
            }
        }
        return $count;
    }

    /**
     * Return full cart cost as a sum of the individual positions costs
     * @param $withDiscount
     * @return int
     */
    public function getCost($withDiscount = false)
    {
        $cost = 0;
        foreach ($this->_positions as $position) {
            foreach ($position as $size => $value) {
                /**
                 * @var $value \common\models\Product
                 */
                if ($value->status === STATUS_ACTIVE &&
                    $value->brand->status === STATUS_ACTIVE &&
                    (in_array($value->size, $value->productSizesList($value->id)) || empty($value->category->productType->productTypeSizes)) ) {
                        $cost += (double)$value->getCost($withDiscount);
                }
            }
        }
        $costEvent = new CostCalculationEvent([
            'baseCost' => $cost,
        ]);
        $this->trigger(self::EVENT_COST_CALCULATION, $costEvent);
        if ($withDiscount)
            $cost = max(0, $cost - $costEvent->discountValue);
        return $cost;
    }

    public function getFictitiousCost()
    {
        $cost = 0;
        foreach ($this->_positions as $position) {
            foreach ($position as $size => $value) {
                /**
                 * @var $value \common\models\Product
                 */
                if ($value->status === STATUS_ACTIVE &&
                    $value->brand->status === STATUS_ACTIVE &&
                    (in_array($value->size, $value->productSizesList($value->id)) || empty($value->category->productType->productTypeSizes)) ) {
                        $fictitiousCost = (double)$value->getFictitiousCost();
                        $cost += $fictitiousCost ? $fictitiousCost : (double)$value->getCost();
                }
            }
        }
        $costEvent = new CostCalculationEvent([
            'baseCost' => $cost,
        ]);
        $this->trigger(self::EVENT_COST_CALCULATION, $costEvent);

        return $cost;
    }

    public function loadFromSession()
    {
        $adapter = new Local(\Yii::getAlias('@storage/cart'));
        $filesystem = new Filesystem($adapter);

        $cookies = \Yii::$app->request->cookies;
        if ($cookies->get('cart-path')) {
            $filePath = $cookies->get('cart-path')->value;
            if ($filePath && $filesystem->has(basename($filePath)))
                $this->setSerialized($filesystem->read(basename($filePath)));
        }
    }

    public function saveToSession()
    {
        $adapter = new Local(\Yii::getAlias('@storage/cart'));
        $filesystem = new Filesystem($adapter);

        $cookies = \Yii::$app->request->cookies;
        if ($cookies->get('cart-path') && $filesystem->has(basename($cookies->get('cart-path')->value))) {
            $filePath = $cookies->get('cart-path')->value;
            if (empty($this->_positions)) {
                $cookies = \Yii::$app->response->cookies;
                $filesystem->delete(basename($filePath));
                $cookies->remove('cart-path');
            } else {
                $filesystem->update(basename($filePath), serialize($this->_positions));
            }
        } elseif (!empty($this->_positions)) {
            $cookies = \Yii::$app->response->cookies;
            $file = tempnam(\Yii::getAlias('@storage/cart'), 'cart_');
            $filesystem->update(basename($file), serialize($this->_positions));
            $cookies->add(new \yii\web\Cookie([
                'name' => 'cart-path',
                'value' => $file,
                'expire' => mktime(0, 0, 0, date('m') + 1, date('d')),
            ]));
        }
    }
}
