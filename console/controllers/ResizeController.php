<?php

namespace console\controllers;

class ResizeController extends \yii\console\Controller
{
    /**
     * @var string Путь к хранилищу файлов в /storage/web/source
     */
    public $storage;
    
    /**
     * {@inheritdoc}
     */
    public function init()
    {
        $this->storage = \Yii::getAlias('@storage/web/source');
    }
    
    /**
     * {@inheritdoc}
     */
    public function afterAction($action, $result)
    {
        $result = parent::afterAction($action, $result);
        
        \yii\helpers\Console::output(
            sprintf(
                'Time: %.2f s, Memory: %.2f MiB',
                round(microtime(true) - $_SERVER['REQUEST_TIME_FLOAT'], 2),
                memory_get_peak_usage(true) / (1024 * 1024)
            )
        );
        
        return $result;
    }
    
    private function createFilepath($path)
    {
        return $this->storage . DIRECTORY_SEPARATOR . $path;
    }
    
    public function actionResize($limit = 10, $offset = 0)
    {
        $paths = (new \yii\db\Query)
            ->from('{{%product_photo}}')
            ->select('path')
            ->where(['>', 'image_height', 1080])
            ->orWhere(['is', 'image_height', null])
            ->limit($limit)
            ->offset($offset)
            ->orderBy(['id' => SORT_ASC])
            ->column()
        ;
        
        foreach ($paths as $path) {
            $filepath = $this->createFilepath($path);
            
            if (file_exists($filepath)) {
                if ('image/webp' === mime_content_type($filepath)) {
                    continue;
                }
                
                $image = \Intervention\Image\ImageManagerStatic::make($filepath);
                
                $width = $image->width();
                $height = $image->height();
                
                $info = "x: {$width}, y: {$height}, path: {$filepath}";
                
                if ($height > 1080) {
                    $image->heighten(1080);
                    
                    if ($image->save($filepath)) {
                        \yii\helpers\Console::output('[RESIZED] ' . $info);
                    } else {
                        \yii\helpers\Console::output('[ERROR] ' . $info);
                    }
                } else {
                    \yii\helpers\Console::output('[NO RESIZED] ' . $info);
                }
                
                $image->destroy();
            } else {
                \yii\helpers\Console::output("[NOT FOUND] path: {$filepath}");
            }
        }
    }
}
