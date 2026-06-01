<?php

namespace console\controllers;

use yii\console\Controller;
use Symfony\Component\Finder\Finder;
use yii\helpers\FileHelper;
use yii\helpers\Console;

class CartController extends Controller
{
    /**
     * @var Finder $finder
     * @var string $dirPath
     * @var int $deletedFilesCount
     */
    public
        $finder,
        $dirPath,
        $deletedFilesCount = 0
    ;
    
    /**
     * @inheritdoc
     */
    public function init()
    {
        $this->finder = new Finder;
        $this->dirPath = \Yii::getAlias('@storage/cart');
        
        parent::init();
    }
    
    
    public function actionClearFilesOlderThan30Days()
    {
        $this->finder
            ->files()
            ->date('until 30 days ago')
            ->in($this->dirPath)
        ;
        
        foreach ($this->finder as $file) {
            if (FileHelper::unlink($filename = $file->getRealPath())) {
                $this->deletedFilesCount += 1;
                Console::output("Файл удалён: {$filename}");
            }
        }
        
        Console::output("Удалено файлов: {$this->deletedFilesCount}");
    }
}
