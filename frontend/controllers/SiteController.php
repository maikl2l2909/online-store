<?php
namespace frontend\controllers;

use common\commands\SendEmailCommand;
use common\models\AttributeOptions;
use common\models\Banner;
use common\models\Brand;
use common\models\BannerBrand;
use common\models\MailingList;
use common\models\ProductSize;
use common\models\Review;
use common\models\WebsiteReview;
use frontend\forms\MailingListForm;
use frontend\models\ContactForm;
use Yii;
use yii\db\Expression;
use yii\helpers\ArrayHelper;
use yii\web\Controller;

use common\models\Category;
use frontend\models\search\ProductSearch;
use common\models\Size;
use yii\helpers\Html;
use common\models\Product;
use common\models\ProductMetric;
/**
 * Site controller
 */
class SiteController extends Controller
{
    public $brandList = [];
    public $behaviorOffStatus = false;

    /**
     * @inheritdoc
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction'
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null
            ],
            'set-locale'=>[
                'class'=>'common\actions\SetLocaleAction',
                'locales'=>array_keys(Yii::$app->params['availableLocales'])
            ]
        ];
    }

    public function actionIndex()
    {
        // см. product модель, afterFind (способ для отключения behaviours при выгрузке модели по связи), удаляет лишние запросы от behaviour
        $this->behaviorOffStatus = true;
        $reviewModels = Review::find()->joinWith(['product'])->with(['product.brand', 'product.productPhotos'])->active()->orderBy(['created_at'  => SORT_DESC])->limit(12)->asArray()->all();
        $websiteReviewsModels = WebsiteReview::find()->where(['active' => true])->orderBy(['created_at'  => SORT_DESC])->limit(12)->asArray()->all();

        foreach ($reviewModels as $key => $value) {
            $productReviews[$key]['reviewer_name'] = $value['reviewer_name'];
            $productReviews[$key]['review_content'] = $value['review'];
            $productReviews[$key]['product_id'] = $value['product']['id'];
            $productReviews[$key]['product_brand'] = $value['product']['brand']['name'];
            $productReviews[$key]['product_model_number'] = $value['product']['sku'];
            $productReviews[$key]['review'] = $value;
            $productReviews[$key]['created_at'] = $value['created_at'];
            $productReviews[$key]['productPhoto'] = $value['product']['productPhotos'][0];
        }
        foreach ($websiteReviewsModels as $key => $value) {
            $websiteReviews[$key]['reviewer_name'] = $value['name'];
            $websiteReviews[$key]['review_content'] = $value['content'];
            $websiteReviews[$key]['created_at'] = $value['created_at'];
        }

        $reviews = array_slice(array_merge($productReviews, $websiteReviews), 0, 12);

        usort($reviews, function ($a, $b) {
            return $b['created_at'] <=> $a['created_at'];
        });

        $statusBtn = filter_input(INPUT_COOKIE, 'statusBtn');

        if ($statusBtn != 'fullVersion') {
            if (\Yii::$app->mobileDetect->isMobile() && !\Yii::$app->mobileDetect->isTablet()) {
                return $this->actionIndexMobile();
            }
        }

        // Категории для сайдбара, нужно дерево
        $categories = Yii::$app->db->cache(function ($db) {
            return Category::getActiveTree();
        });
        //

        $allSizes = Size::getAll();

        $searchModel = new ProductSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->inStock();

        $bigSizeIds = (array_keys(array_filter($allSizes, function($sizeValue) {
            return $sizeValue >= 50;
        })));

        if (Yii::$app->request->pathInfo == 'big-sizes') {
            $dataProvider->query->andWhere(['size_id' => $bigSizeIds]);
        }

        // сортировка
        $sortMode = Yii::$app->request->getQueryParam('sort_mode');
        $priceType = Yii::$app->priceType;
        $dataProvider->sort = Product::getOrderStrategy($sortMode, $priceType);
        
        // обновит количество показов превью товара (поле impressions в таблице product)
        ProductMetric::updateImpressions($dataProvider->getKeys());
        
        $products = $dataProvider->getModels();
        
        $brands = Brand::find()->joinWith('vendor')->active()->andWhere(['vendor.status' => STATUS_ACTIVE])->orderBy(['name' => SORT_ASC])->all();

        $allColors = \common\models\Color::find()->all();
        $activeSizeList = Product::getAllActiveSizes();

        $bannerModel = Yii::$app->db->cache(function ($db) {
            /** @var Banner[] */
            $banners = Banner::find()
                ->select('*')
                ->from('((SELECT *
                                 FROM `banner`
                                 WHERE `status`=1
                                   AND `version` = ' . Banner::DESKTOP_VERSION . '
                                   AND `locale`=\'' . Yii::$app->isoCode . '\')
                              UNION
                                (SELECT *
                                 FROM `banner`
                                 WHERE `status`=1
                                 AND `version` = ' . Banner::DESKTOP_VERSION . '
                                 AND `locale`=\'\')
                              LIMIT 6) as banner'
                )
                //->active()
                ->with('bannerPhotos')
                // do not change this query element,
                // otherwise, adventures await you,
                // accept this or die...
                ->orderBy([
                    'show' => SORT_ASC,
                    'order' => SORT_DESC, 
                ])
                ->all()
            ;
            
            // everything below is needed to solve this task https://trello.com/c/UfwXb6qt
            // this is a wild crutch, but what can you do? that's life...
            /*if ('BY' === \Yii::$app->isoCode && count($banners) > 4) {
                $banners[0] = array_pop($banners);
            }*/
            
            // you won't see more than four banners, lol
            return $banners;
            //return array_slice($banners, 0, 4);
        });
        
        $bannerBrandModel = Yii::$app->db->cache(function ($db) {
            return BannerBrand::find()->active()->all();
        });

        $categoriesArray = Category::find()->asArray()->indexBy('id')->all();
        
        return $this->render('index', [
            'categories'            => $categories,
            'products'              => $products,
            'brands'                => $brands,
            'pagination'            => $dataProvider->pagination,
            'banners'               => $bannerModel,
            'bannerBrands'          => $bannerBrandModel,
            'activeSizeList' => $activeSizeList,
            'allSizes' => $allSizes,
            'categoriesArray' => $categoriesArray,
            'allColors' => $allColors,
            'reviews' => $reviews
        ]);
    }

    protected function actionIndexMobile()
    {
        //$this->layout = 'base-mobile';

        $categoriesPhone = Category::find()
            ->parent()
            ->active()
            ->asArray()
            ->all();

        $bannerModel[] = Banner::find()
            ->orderBy('show ASC, order DESC')
            ->active()
            ->with('bannerPhotos')
            ->andWhere(['version' => Banner::MOBILE_VERSION])
            ->limit(1)
            ->one();

        $bannerBrandModel = BannerBrand::find()
            ->active()
            ->all();

        // на мобильной версии сокращаем кол-во популярных брендов до 8
        $bannerBrandModel[0]['brandJson']->brandJson = array_slice($bannerBrandModel[0]['brandJson']->brandJson, 0 , 8);


        $secondaryBanner[] = Banner::find()
            ->where(['show' => 2])
            ->active()
            ->orderBy('show ASC, order DESC')
            ->with('bannerPhotos')
            ->limit(1)
            ->one();

        if ($secondaryBanner[0] === null) {
            $secondaryBanner[0] = Banner::find()
                ->where(['show' => 1])
                ->andWhere(['version' => Banner::MOBILE_VERSION])
                ->active()
                ->orderBy('show ASC, order DESC')
                ->with('bannerPhotos')
                ->limit(1)
                ->offset(1)
                ->one();
        }

        // Временный функционал.
        // выбор новинок из трёх родительских категорий+ по три товара
        // Выводится только для мобильников
        $novelties[] = Product::find()
            ->where(['category_id' => [1]])
            ->active()
            ->orderBy('created_at')
            ->limit(3)
            ->with('productPhotos', 'category', 'brand')
            ->joinWith(['brand', 'productSizes', 'vendor'])
            ->inStock()
            ->groupBy('product.id')
            ->all();
        $novelties[] = Product::find()
            ->where(['category_id' => [4,5,11,13]])
            ->active()
            ->orderBy('created_at')
            ->limit(3)
            ->with('productPhotos', 'category', 'brand')
            ->joinWith(['brand', 'productSizes', 'vendor'])
            ->inStock()
            ->groupBy('product.id')
            ->all();
        $novelties[] = Product::find()
            ->where(['category_id' => [6,8,9,16]])
            ->active()
            ->orderBy('created_at')
            ->limit(3)
            ->with('productPhotos', 'category', 'brand')
            ->joinWith(['brand', 'productSizes', 'vendor'])
            ->inStock()
            ->groupBy('product.id')
            ->all();

        /**
         * @var $brands Brand[]
         */
        /*$brandList = [];
        $brands = Brand::find()->joinWith('vendor')->active()->andWhere(['vendor.status' => STATUS_ACTIVE])->orderBy(['brand.name' => SORT_ASC])->all();
        foreach ($brands as $brand) {
            $brandList[] = [
                'label' => $brand->name,
                'url' => ['/brand/' . $brand->slug]
            ];
        }
       Yii::$app->view->params['brandList'] = $brandList;*/

        return $this->render('index-mobile', [
            'categoriesPhone' => $categoriesPhone,
            'novelties'             => $novelties,
            'banners'               => $bannerModel,
            'secondaryBanner' => $secondaryBanner,
            'bannerBrands'          => $bannerBrandModel,
        ]);
    }

    public function prepareFilterSizes($allSizes, $activeSizes, $sizesFromQueryParams)
    {
        $output = [];
        
        foreach ($allSizes as $sizeValue) {
            if (in_array($sizeValue, $activeSizes)) {
                $class = in_array($sizeValue, $sizesFromQueryParams)
                    ? 'sizeContainer__item sizeContainer__item--active'
                    : 'sizeContainer__item';
                
                $link = Html::a($sizeValue,
                    ['site/index', 'size[]' => $sizeValue],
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

    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post())) {
            if ($model->contact(Yii::$app->params['adminEmail'])) {
                Yii::$app->getSession()->setFlash('alert', [
                    'body'=>Yii::t('frontend', 'Thank you for contacting us. We will respond to you as soon as possible.'),
                    'options'=>['class'=>'alert-success']
                ]);
                return $this->refresh();
            } else {
                Yii::$app->getSession()->setFlash('alert', [
                    'body'=>\Yii::t('frontend', 'There was an error sending email.'),
                    'options'=>['class'=>'alert-danger']
                ]);
            }
        }

        return $this->render('contact', [
            'model' => $model
        ]);
    }

    public function actionMailingList()
    {
        $form = new MailingListForm();
        if ($form->load(Yii::$app->request->post())) {
            $model = new MailingList();
            $model->email = $form->email;
            $model->token = Yii::$app->security->generateRandomString($model::TOKEN_LENGTH);
            $model->save();
        }

        if (isset($model)) {
            Yii::$app->commandBus->handle(new SendEmailCommand([
                'to' => $model->email,
                'subject' => 'Подтверждение подписки',
                'view' => 'confirmed_subscribe',
                'params' => [
                    'email' => $model->email,
                    'token' => $model->token,
                ]
            ]));
        }

        return $this->render('confirm-add-to-mailing-list', [
            'email' => $form->email,
        ]);
    }

    public function actionCongratulationsSubscribe()
    {
        $email = Yii::$app->request->get('email');
        $token = Yii::$app->request->get('token');

        $mailingList = MailingList::find()
            ->where([
                'email' => $email,
                'token' => $token,
            ])
            ->one();

        if ($mailingList) {
            $mailingList->updateAttributes([
               'confirmed_subscribe' => true,
            ]);
        }

        return $this->render('congratulations-subscribe', [
        ]);
    }

    public function actionRegionDefinition()
    {
        $cityName = Yii::$app->request->post()['city-name'];
        $countryName = Yii::$app->request->post()['country-name'];
        $cityPostalCode = Yii::$app->request->post()['city-postal-code'];

        $command = Yii::$app->db
            ->createCommand()
            ->upsert('region_definition',['postal_code' => $cityPostalCode, 'city_name' => $cityName, 'country_name' => $countryName]);
        $command->execute();

        return 200;
    }
}
