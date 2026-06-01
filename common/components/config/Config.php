<?php
namespace common\components\config;

use common\models\AppConfig;
use yii\base\Component;

/**
 * Class Config
 * @package app\components\Config
 */
class Config extends Component
{
    public $conf;

    public function __construct(array $config = [])
    {
        parent::__construct($config);
        $this->conf = AppConfig::find()->where(['id' => 1])->one();
    }

    public function __get($name)
    {
        if (method_exists($this->conf, 'get' . ucfirst($name))) {
            return $this->conf->$name;
        } else {
            return false;
        }
    }
}
