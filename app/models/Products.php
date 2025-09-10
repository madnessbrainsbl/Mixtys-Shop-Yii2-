<?php
namespace app\models;

use Yii;

use yii\db\Query;

use yii\bolt\helpers\Data;
use yii\bolt\behaviors\CacheFlush;

class Products extends \yii\bolt\components\ActiveRecord
{
    const CACHE_KEY = 'products';

    public static function tableName()
    {
        return 'products';
    }

    /**
     * Возвращает URL основного изображения товара c надёжными fallback-ами.
     * Порядок:
     * 1) запись в products_images (is_main=1 | order_num=0) — поле image или filename
     * 2) файл по article/code в /uploads/products/
     * 3) плейсхолдер
     */
    public function getImageUrl(): string
    {
        // 1) Пытаемся взять из products_images
        try {
            $img = $this->hasOne(ProductsImages::className(), ['product_id' => 'id'])
                ->andWhere(['or', ['is_main' => 1], ['order_num' => 0]])
                ->one();
            if ($img) {
                // В базе встречаются варианты: image = '/uploads/products/..' или filename = '...'
                if (!empty($img->image)) {
                    return $img->image;
                }
                if (!empty($img->filename)) {
                    return Yii::getAlias('@web') . '/uploads/products/' . $img->filename;
                }
            }
        } catch (\Throwable $e) {
            // Безопасно игнорируем, если таблица/полей нет в текущей схеме
        }

        // 2) Поиск файла по артикулу/коду
        $webroot = Yii::getAlias('@webroot') . '/uploads/products/';
        $web     = Yii::getAlias('@web') . '/uploads/products/';
        $candidates = [];
        $codeFields = array_filter([
            $this->article ?? null,
            $this->code ?? null,
            $this->product_code ?? null,
        ]);
        foreach ($codeFields as $code) {
            foreach (['jpg','jpeg','png','webp'] as $ext) {
                $candidates[] = $code . '.' . $ext;
            }
        }
        foreach ($candidates as $file) {
            if (is_file($webroot . $file)) {
                return $web . $file;
            }
        }

        // 3) Плейсхолдер. Если его нет — вернётся пустая строка и фронт не упадёт
$placeholder = Yii::getAlias('@web') . '/favicon-96x96.png';
        return $placeholder;
    }

    public static function query($gender, $filters)
    {
        $query = new Query;
        $query = $query->select('products.*')
            ->from('products, sizes')
            ->where(['products.hidden' => 0])
            ->andWhere('sizes.product_id = products.id')
            ->andWhere([
                'OR',
                ['products.gender' => $gender],
                ['products.gender' => 3]
            ]);

        if (isset($filters['category'])) {
            $category = Categories::findOne(['id' => $filters['category']]);
            $types = [];
            foreach (Types::find()->where(['category_id'=>$category['id'], 'hidden'=>0])->all() as $t) {
                $types[] = ['type_id' => $t['id']];
            }
            $query = $query->andWhere([
                'type_id' => $types
            ]);
        }

        if (isset($filters['new'])) {
            $query = $query->andWhere('products.new_for > '.time());
        }

        if (isset($filters['type[]'])) {
            $types = [];
            if (is_array($filters['type[]'])) {
                foreach ($filters['type[]'] as $value) {
                    $types[] = $value;
                }
            } else {
                $types[] = $filters['type[]'];
            }
            $query = $query->andWhere(['products.type_id' => $types]);
        }

        if (isset($filters['color[]'])) {
            $colorAll = [];
            foreach (Colors::find()->all() as $c) {
                $colorAll[$c['parent_id']][] = $c['id'];
            }

            $colors = [];
            if (is_array($filters['color[]'])) {
                foreach ($filters['color[]'] as $value) {
                    foreach ($colorAll[$value] as $c) {
                        $colors[] = $c;
                    }
                }
            } else {
                foreach ($colorAll[$filters['color[]']] as $c) {
                    $colors[] = $c;
                }
            }
            $query = $query->andWhere(['products.color_id' => $colors]);
        }

        if (isset($filters['size[]'])) {
            $sizes = [];
            if (is_array($filters['size[]'])) {
                foreach ($filters['size[]'] as $value) {
                    $sizes[] = $value;
                }
            } else {
                $sizes[] = $filters['size[]'];
            }

            if (sizeof($sizes) > 0) {
                $query = $query->andWhere(['sizes.name' => $sizes]);
            }
        }

        if (isset($filters['price_from'])) {
            $query = $query->andWhere(['>=', 'products.price', (int)$filters['price_from']]);
        }

        if (isset($filters['price_to'])) {
            $query = $query->andWhere(['<=', 'products.price', (int)$filters['price_to']]);
        }

        return $query;
    }

    public function behaviors()
    {
        return [
            CacheFlush::className()
        ];
    }

    public function getImageGet()
    {
        return $this->hasOne(ProductsImages::className(), ['product_id' => 'id'])->where(['order_num'=>0]);
    }

    public function getImageHoverGet()
    {
        return $this->hasOne(ProductsImages::className(), ['product_id' => 'id'])->where(['order_num'=>1]);
    }

    public function getImages()
    {
        return $this->hasMany(ProductsImages::className(), ['product_id' => 'id'])->orderBy('order_num');
    }

    public function getSizes()
    {
        return $this->hasMany(Sizes::className(), ['product_id' => 'id'])->orderBy('id');
    }

    public function getColors()
    {
        return $this->hasMany($this::className(), ['group_id' => 'group_id'])->where(['hidden'=>0])->orderBy('id');
    }

    public function getBrand()
    {
        return $this->hasOne(Brands::className(), ['id' => 'brand_id']);
    }

    public function getColor()
    {
        return $this->hasOne(Colors::className(), ['id' => 'color_id']);
    }
}
