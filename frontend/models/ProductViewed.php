<?php

namespace frontend\models;

use Yii;
use yii\web\Cookie;

class ProductViewed
{
    public $name = 'product-viewed';
    
    public function get()
    {
        $data = Yii::$app->request->cookies->getValue($this->name);
        
        $this->decode($data);
        
        arrayize($data);
        
        return $data;
    }
    
    public function set($id)
    {
        $data = $this->get();
        
        if (false === array_search($id, $data)) {
            array_push($data, $id);
        }
        
        $this->slice($data);
        
        $this->encode($data);
        
        $cookie = new Cookie([
            'name' => $this->name,
            'value' => $data,
        ]);
        
        Yii::$app->response->cookies->add($cookie);
    }
    
    public function decode(&$data)
    {
        $data = json_decode($data);
    }
    
    public function encode(&$data)
    {
        $data = json_encode($data);
    }
    
    public function slice(&$data, $offset = -15)
    {
        $data = array_slice($data, $offset);
    }
}
