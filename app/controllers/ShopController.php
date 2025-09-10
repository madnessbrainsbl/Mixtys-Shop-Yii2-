<?php

namespace app\controllers;

use yii;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\data\Pagination;

use app\models\Brands;
use app\models\Categories;
use app\models\Colors;
use app\models\Products;
use app\models\Sizes;

class ShopController extends Controller
{
	public function actions()
	{
		return [
			'error' => [
				'class' => 'yii\web\ErrorAction',
			],
		];
	}
	
	public function actionBrands()
	{
		$brands = Brands::find()->where(['hidden'=>0])->orderBy('name')->all();

		return $this->render('brands',
    		[
				'brands' => $brands,
    		]
    	); 
	}

	public function actionItem($id)
	{
		$item = Products::findOne($id);
		$products = Products::find()->where(['is_new'=>0])->orderBy('rand()')->limit(8)->all();

		return $this->render('item',
    		[
				'item' => $item,
				'products' => $products
    		]
    	); 
	}
	
	public function actionSearch($category = '')
	{	
		$query = (new \yii\db\Query())
    ->select('*')
    ->from('products')
    ->where(['hidden' => 0])
    ->limit(50);

			
		$query = $query->andWhere(['like', 'name', $_GET['q']]);

		$countQuery = clone $query;
		$pages = new Pagination([
			'totalCount' => $countQuery->count(),
			'pageSize' => 999
		]);

		$items = $query->orderBy('price asc')
			->offset($pages->offset)
	        ->limit($pages->limit)
	        ->all();
	        
	    $colors = Colors::find()->orderBy('name')->all();

		return $this->render('search',
    		[
				'items' => $items,
				'colors' => $colors
    		]
    	);
	}

public function actionIndex()
{
    $items = Products::find()
        ->where(['hidden' => 0])
        ->limit(50)
        ->all();

    return $this->render('list', [
        'items' => $items,
        'count' => count($items),
        'filters' => [],
        'colors' => [],
        'brands' => [],
        'sizes' => []
    ]);
}


}
?>