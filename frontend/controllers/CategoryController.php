<?php

namespace frontend\controllers;

use common\helpers\CategoryHelper;
use common\models\AttributeOptions;
use Yii;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use common\models\Category;
use common\models\Brand;
use frontend\models\search\ProductSearch;
use common\models\Size;
use yii\helpers\Html;
use common\models\Product;
use common\models\ProductMetric;

/**
 * Category controller
 */
class CategoryController extends Controller
{
    public $behaviorOffStatus = false;

    public function actionIndex()
    {
        $categories = Category::findAll(['parent_id' => null]);

        return $this->render('index', [
            'categories' => $categories,
        ]);
    }

    /**
     * Displays a single Category model.
     * @param string $slug
     * @return mixed
     */
    public function actionView($slug)
    {
        // см. product модель, afterFind (способ для отключения behaviours при выгрузке модели по связи), удаляет лишние запросы от behaviour
        $this->behaviorOffStatus = true;

        $statusBtn = filter_input(INPUT_COOKIE, 'statusBtn');
        
        // Категории для сайдбара, нужно дерево
        $categories = Yii::$app->db->cache(function ($db) {
            return Category::getActiveTree();
        });

        $brands = Brand::find()->joinWith('vendor')->active()->andWhere(['vendor.status' => STATUS_ACTIVE])->orderBy(['name' => SORT_ASC])->all();
        $category = Category::find()->where(['slug' => $slug])->active()->one();
        
        $searchModel = new ProductSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $category);
        $dataProvider->query->inStock();
        
        // сортировка
        $sortMode = Yii::$app->request->getQueryParam('sort_mode');
        $priceType = Yii::$app->priceType;
        $dataProvider->sort = Product::getOrderStrategy($sortMode, $priceType);
        
        // обновит количество показов превью товара (поле impressions в таблице product)
        ProductMetric::updateImpressions($dataProvider->getKeys());
        
        $products = $dataProvider->getModels();
        
        /**
         * @var array Массив ids категорий для товаров с дополнительными категориями.
         *            Эти ids нужны ТОЛЬКО для отображения активных размеров в сайдбаре.
         * 
         * @see https://trello.com/c/62Qg4Swy
         */
        /*$productCategoryIds = (new \yii\db\Query)
            ->from('product')
            ->leftJoin('product_category', 'product_category.product_id = product.id')
            ->select(['product.category_id'])
            ->distinct('product.category_id')
            ->where(['product_category.category_id' => $category->id])
            ->andWhere(['product.status' => STATUS_ACTIVE])
            ->column()
        ;

        $categoryIds = \common\helpers\CategoryHelper::getExpandCategoryIds($category->id, $categories);*/
        /** @var array Ids текущей категории и её дочерних категорий + дополнительные категории */

        $allSizes = Size::getAll();
        $allColors = \common\models\Color::find()->all();
        $activeSizeList = Product::getAllActiveSizes(null, $category->id);

        $categoriesArray = Category::find()->asArray()->indexBy('id')->all();

        if ($statusBtn != 'fullVersion') {
            if (\Yii::$app->mobileDetect->isMobile() && !\Yii::$app->mobileDetect->isTablet()) {
                return $this->render('view-mobile', [
                    'category' => $category,
                    'products' => $products,
                    'brands' => $brands,
                    'pagination' => $dataProvider->pagination,
                    'categorySlug' => $category->slug,
                    'categoriesArray' => $categoriesArray,
                    'allColors' => $allColors
                ]);
            }
        }

        return $this->render('view', [
            'category' => $category,
            'products' => $products,
            'brands' => $brands,
            'categories' => $categories,
            'pagination' => $dataProvider->pagination,
            'categorySlug' => $category->slug,
            'activeSizeList' => $activeSizeList,
            'allSizes' => $allSizes,
            'categoriesArray' => $categoriesArray,
            'allColors' => $allColors
        ]);
    }

    protected function actionViewMobile($slug)
    {
        $brands = Brand::find()->active()->orderBy(['name' => SORT_ASC])->all();
        $category = Category::find()->where(['slug' => $slug])->active()->one();

        $searchModel = new ProductSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $category);

        // сортировка
        $sortMode = Yii::$app->request->getQueryParam('sort_mode');
        $priceType = Yii::$app->priceType;
        $dataProvider->sort = Product::getOrderStrategy($sortMode, $priceType);

        // обновит количество показов превью товара (поле impressions в таблице product)
        ProductMetric::updateImpressions($dataProvider->getKeys());

        $products = $dataProvider->getModels();

        // код-кондидат на удаление за ненадобностью
        /*$allSizes = Size::getAll();
        $activeSizes = Product::getActiveSizesInCategory($category->id);
        $sizesFromQueryParams = Yii::$app->request->queryParams['size'] ?? [];
        $filterSizes = $this->prepareFilterSizes($allSizes, $activeSizes, $sizesFromQueryParams, $category->slug);

        $heightList = ArrayHelper::map(AttributeOptions::find()->where(['attribute_id' => 2])->all(),'id', 'value');*/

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

        return $this->render('view-mobile', [
            'category' => $category,
            'products' => $products,
            'brands' => $brands,
            'pagination' => $dataProvider->pagination,
            //'filterSizes' => $filterSizes,
            'categorySlug' => $category->slug,
            //'heightList' => $heightList,
            'categoriesArray' => $categoriesArray,
        ]);
    }
    
    public function prepareFilterSizes(
        $allSizes,
        $activeSizes,
        $sizesFromQueryParams,
        $categorySlug
    ) {
        $output = [];
        
        foreach ($allSizes as $sizeValue) {
            if (in_array($sizeValue, $activeSizes)) {
                $class = in_array($sizeValue, $sizesFromQueryParams)
                    ? 'sizeContainer__item sizeContainer__item--active'
                    : 'sizeContainer__item';
                
                $link = Html::a($sizeValue,
                    ['category/view', 'slug' => $categorySlug, 'size[]' => $sizeValue],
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
