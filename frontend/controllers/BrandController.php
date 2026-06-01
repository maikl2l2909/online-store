<?php

namespace frontend\controllers;

use common\models\AttributeOptions;
use Yii;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use common\models\Brand;
use common\models\Category;
use frontend\models\search\BrandSearch;
use common\models\Size;
use yii\helpers\Html;
use common\models\Product;
use common\models\ProductMetric;

class BrandController extends Controller
{
    public function actionIndex($slug)
    {
        $statusBtn = filter_input(INPUT_COOKIE, 'statusBtn');

        if ($statusBtn != 'fullVersion') {
            if (\Yii::$app->mobileDetect->isMobile() && !\Yii::$app->mobileDetect->isTablet()) {
                return $this->actionIndexMobile($slug);
            }
        }

        // Категории для сайдбара, нужно дерево
        $categories = Category::getActiveTree();
        //

        $brand = Brand::find()->where(['slug' => $slug])->one();
        $brands = Brand::find()->joinWith('vendor')->active()->andWhere(['vendor.status' => STATUS_ACTIVE])->orderBy(['name' => SORT_ASC])->all();
        
        $searchModel = new BrandSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $brand->id);
        $dataProvider->query->inStock();
        
        // сортировка
        $sortMode = Yii::$app->request->getQueryParam('sort_mode');
        $priceType = Yii::$app->priceType;
        $dataProvider->sort = Product::getOrderStrategy($sortMode, $priceType);
        
        // обновит количество показов превью товара (поле impressions в таблице product)
        ProductMetric::updateImpressions($dataProvider->getKeys());
        
        $products = $dataProvider->getModels();
        
        $allSizes = Size::getAll();
        $allColors = \common\models\Color::find()->all();
        $activeSizeList = Product::getAllActiveSizes($brand->id);

        $categoriesArray = Category::find()->asArray()->indexBy('id')->all();
        
        return $this->render('index',[
            'brand'       => $brand,
            'brands'      => $brands,
            'products'    => $products,
            'categories'  => $categories,
            'pagination'  => $dataProvider->pagination,
            'brandSlug'   => $brand->slug,
            'activeSizeList' => $activeSizeList,
            'allSizes' => $allSizes,
            'categoriesArray' => $categoriesArray,
            'allColors' => $allColors
        ]);
    }

    protected function actionIndexMobile($slug)
    {
        $brandView = Brand::find()->where(['slug' => $slug])->one();
        $brands = Brand::find()->active()->orderBy(['name' => SORT_ASC])->all();

        $searchModel = new BrandSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $brandView->id);

        // сортировка
        $sortMode = Yii::$app->request->getQueryParam('sort_mode');
        $priceType = Yii::$app->priceType;
        $dataProvider->sort = Product::getOrderStrategy($sortMode, $priceType);

        // обновит количество показов превью товара (поле impressions в таблице product)
        ProductMetric::updateImpressions($dataProvider->getKeys());

        $products = $dataProvider->getModels();

        $allSizes = Size::getAll();
        $activeSizes = Product::getActiveSizesInBrand($brandView->id);
        $sizesFromQueryParams = Yii::$app->request->queryParams['size'] ?? [];
        $filterSizes = $this->prepareFilterSizes($allSizes, $activeSizes, $sizesFromQueryParams, $brandView->slug);

        $heightList = ArrayHelper::map(AttributeOptions::find()->where(['attribute_id' => 2])->all(),'id', 'value');

        /**
         * @var $brands Brand[]
         */
        foreach ($brands as $brand) {
            $brandList[] = [
                'label' => $brand->name,
                'url' => ['/brand/' . $brand->slug]
            ];
        }

        Yii::$app->view->params['brandList'] = $brandList;

        $categoriesArray = Category::find()->asArray()->indexBy('id')->all();

        return $this->render('index-mobile',[
            'brand'       => $brandView,
            'brands'      => $brands,
            'products'    => $products,
            'pagination'  => $dataProvider->pagination,
            'filterSizes' => $filterSizes,
            'brandSlug'   => $brandView->slug,
            'heightList' => $heightList,
            'categoriesArray' => $categoriesArray,
        ]);
    }
    
    public function prepareFilterSizes(
        $allSizes,
        $activeSizes,
        $sizesFromQueryParams,
        $brandSlug
    ) {
        $output = [];
        
        foreach ($allSizes as $sizeValue) {
            if (in_array($sizeValue, $activeSizes)) {
                $class = in_array($sizeValue, $sizesFromQueryParams)
                    ? 'sizeContainer__item sizeContainer__item--active'
                    : 'sizeContainer__item';
                
                $link = Html::a($sizeValue,
                    ['brand/index', 'slug' => $brandSlug, 'size[]' => $sizeValue],
                    ['class' => 'sizeContainer__link']
                );

                $html = sprintf('<li class="%s">%s</li>', $class, $link);
            } else {
                $html = sprintf('<li class="sizeContainer__item sizeContainer__item--inactive">' .
                                    '<span class="sizeContainer__link sizeContainer__link--inactive">%s</span>' .
                                    '</li>', $sizeValue);
            }
            
            $output[] = $html . PHP_EOL;
        }
        
        return $output;
    }
}
