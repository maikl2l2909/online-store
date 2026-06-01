<?php

namespace common\models;

use Yii;
use trntv\filekit\behaviors\UploadBehavior;
use yii\behaviors\SluggableBehavior;
use yii\helpers\Url;

/**
 * This is the model class for table "category".
 *
 * @property integer $id
 * @property integer $product_type_id
 * @property integer $parent_id
 * @property string $slug
 * @property string $name
 * @property string $short_description
 * @property string $description
 * @property integer $status
 *
 * @property CategoryPhoto[] $categoryPhotos
 * @property Product[] $products
 */
class Category extends \yii\db\ActiveRecord
{
    /**
     * @var array
     */
    public $photos;

    public $parentName;

    const WITHOUT_CATEGORY = 51;

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'category';
    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => SluggableBehavior::className(),
                'attribute' => 'name',
                'ensureUnique' => true,
                'immutable' => true
            ],
            'upload' =>
                [
                    'class' => UploadBehavior::className(),
                    'attribute' => 'photos',
                    'multiple' => true,
                    'uploadRelation' => 'categoryPhotos',
                    'pathAttribute' => 'path',
                    'baseUrlAttribute' => 'base_url',
                    'orderAttribute' => 'order',
                    'typeAttribute' => 'type',
                    'sizeAttribute' => 'size',
                    'nameAttribute' => 'name',
                ],
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['name'], 'required'],
            [['product_type_id', 'parent_id', 'status'], 'integer'],
            [['short_description', 'description', 'parentName'], 'string'],
            [['slug'], 'string', 'max' => 150],
            [['name'], 'string', 'max' => 255],
            [['photos'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('common', 'Category ID'),
            'product_type_id' => Yii::t('common', 'Product Type ID'),
            'parent_id' => Yii::t('common', 'Parent ID'),
            'slug' => Yii::t('common', 'Slug'),
            'name' => Yii::t('common', 'Name'),
            'short_description' => Yii::t('common', 'Short Description'),
            'description' => Yii::t('common', 'Description'),
            'status' => Yii::t('common', 'Status'),
        ];
    }

    public function afterFind()
    {
        if(isset(Yii::$app->controller->uploadBehaviorStatus) && Yii::$app->controller->uploadBehaviorStatus){
            $this->detachBehavior('upload');
        }

        if(isset(Yii::$app->controller->behaviorOffStatus) && Yii::$app->controller->behaviorOffStatus){
            $this->detachBehaviors();
        }

        parent::afterFind();
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCategoryPhotos()
    {
        return $this->hasMany(CategoryPhoto::className(), ['category_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProducts()
    {
        return $this->hasMany(Product::className(), ['category_id' => 'id']);
    }

    /**
     * @return \common\models\query\ProductQuery
     */
    public function getProductsRecursive()
    {
        //$ids = $this->childCategoriesRecursive();
        // результат идентичен прошлому методу, но реализован через массив, а не через рекурсивные обращения к объектам и большому кол-ву запросов
        $ids = self::getChildCategoriesRecursiveArray($this->id);

//        return Product::find()->where(['category_id' => $ids]);
        
        return Product::find()
            ->leftJoin('product_category', 'product_category.product_id = product.id')
            ->where(['or',
                ['product.category_id' => $ids],
                ['product_category.category_id' => $this->id],
            ])
        ;
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProductType()
    {
        return $this->hasOne(ProductType::className(), ['id' => 'product_type_id']);
    }

    public function getParentCategory()
    {
        return $this->hasOne(Category::className(), ['id' => 'parent_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getChildCategories()
    {
        return $this->hasMany(Category::className(), ['parent_id' => 'id']);
    }


    /**
     * Получить полный путь к категории, со всеми родителями
     * используется для URL и т.п.
     * @return string
     */
    public function getPath()
    {
        $path[]= $this->slug;
        $category = $this;
        while ($category->parentCategory) {
            $category = $category->parentCategory;
            $path[]= $category->slug;
        }

        $path = array_reverse($path);
        $path = implode('/', $path);

        return $path;
    }


    /**
     * Передаём массив категорий и получаем из них дерево
     * @param array $elements
     * @param int $parentId
     * @return array
     */
    public static function buildTree(array $elements, $parentId = 0) {
        $branch = array();

        foreach ($elements as $element) {
            if ($element['parent_id'] == $parentId) {
                $children = static::buildTree($elements, $element['id']);
                if ($children) {
                    $element['children'] = $children;
                }
                $branch[$element['id']] = $element;
            }
        }

        return $branch;
    }

    /**
     * @param $items [] Нужно передавать массив в виде дерева категорий.
     * @param int $currentLevel
     * @param null $path
     * @return string
     *
     * @todo Вывод категорий не с корня
     */
    public static function renderMenu($items, $currentLevel = 0, $path = null)
    {
        $menu = '';
        if ($currentLevel > 0) {
            $menu .= '<div class="menu-catalog-submenu-' . $currentLevel . '">';
        }
        $menu .= '<ul class="sidebar__category">';
        foreach($items as $item)
        {
            $liClass = !empty($item['children']) && $currentLevel === 0 ? 'has-submenu' : '';
            $active = strpos(\yii\helpers\Url::to(), $item['slug']) ? 'category-active' : '';
            if ($currentLevel === 0) {
                // У корня путь равен слагу, в другие вызовы он должен передаваться
                $path = $item['slug'];
                // Составляем путь конкретной категории, для генерации ссылки
                $categoryPath = $item['slug'];
            } else {
                $categoryPath = $path . '/' . $item['slug'];
            }
            $menu .= '<li class="' . $liClass . '">';
            $menu .= '<a class="' . $active . '" href="'. \yii\helpers\Url::to(['category/view', 'slug' => $categoryPath]) .'">' . $item['name'] . '</a>';
            if (!empty($item['children'])) {
                if (strpos(Yii::$app->request->url, $item['slug'])) {
                    // Если есть вложенность, добавляем родительский слаг в путь.
                    if($currentLevel > 0) {
                        $path .= '/' . $item['slug'];
                    }

                    $menu .= static::renderMenu($item['children'], $currentLevel + 1, $path);
                }
            }
            $menu .= '</li>';
        }
        $menu .= '</ul>';
        if ($currentLevel > 0) {
            $menu .= '</div>';
        }
        return $menu;
    }

    /**
     * Возвращает массив ID текущей категории и всех её дочерних. (для запроса на выбор товаров)
     * @return array
     */
    public function childCategoriesRecursive()
    {
        $categoryIds[] = $this->id;

        if ($this->childCategories) {
            foreach ($this->childCategories as $child) {
                $result = $child->childCategoriesRecursive();
                // Превращаем многоуровневый массив в одноуровневый
                if (is_array($result)) {
                    foreach ($result as $val) {
                        $categoryIds[] = $val;
                    }
                }
            }
        }

        return  $categoryIds;
    }

    /**
     * Возвращает массив ID текущей категории и всех её дочерних. (для запроса на выбор товаров)
     * Аналог метода childCategoriesRecursive для объектов, только работа реализована через массив, для уменьшения кол-ва запросов
     * @return array
     */
    public static function getChildCategoriesRecursiveArray($id)
    {
        $categoryIds[] = $id;
        $categories = Category::find()->asArray()->indexBy('id')->all();

        function childCategoriesRecursive($categories, $id)
        {
            $categoryIds[] = $id;
            $childCategories = array_keys(array_column($categories, 'parent_id', 'id'), $id);
            if ($childCategories) {
                foreach ($childCategories as $child) {
                    $result = childCategoriesRecursive($categories, $child);

                    if (is_array($result)) {
                        foreach ($result as $val) {
                            $categoryIds[] = $val;
                        }
                    }
                }
            }

            return $categoryIds;
        };

        $categoriesIds = childCategoriesRecursive($categories, $id);

        return $categoriesIds;
    }

    /**
     * Используется для сайдбара
     * @return array Дерево активных категорий
     */
    public static function getActiveTree()
    {
        $categories = self::find()
            ->select(['id', 'parent_id', 'name', 'slug'])
            ->active()
            ->asArray()
            ->all();
        return self::buildTree($categories);
    }

    public static function getCategoryBySlug($slug)
    {
        return Category::find()->where(['slug' => $slug])->one();
    }

    /**
     * @inheritdoc
     * @return \common\models\query\CategoryQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \common\models\query\CategoryQuery(get_called_class());
    }
    
    public static function getAllParentCategories()
    {
        $parentIds = self::find()
            ->addSelect('DISTINCT(parent_id)')
            ->andWhere('parent_id IS NOT NULL')
            ->column();
        
        return self::find()
            ->where(['in', 'id', $parentIds])
            ->all()
        ;
    }

    /**
     * @param null $category
     * @param array $items
     * @return array Массив, который нужно передавать в виджет хлебных крошек: links => ***
     */
    public function breadcrumbs($category = null, $items = [])
    {
        // Основную категорию берём тут
        if ($category == null) {
            $category = $this;
        }
        $items[] = $category;

        if ($category->parentCategory) {
            $newParentCategory = $category->parentCategory;
            return $this->breadcrumbs($newParentCategory, $items);
        } else {
            $output = [];
            $items = array_reverse($items);
            $path = '';

            foreach ($items as $key => $item) {
                $path .= '/' . $item->slug;
                $output[] = ['label' => $item->name, 'url' => ['category/view', 'slug' => $path]];
            }
        }
        return $output;
    }
}
