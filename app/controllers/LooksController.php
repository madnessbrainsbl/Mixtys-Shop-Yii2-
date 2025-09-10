<?php

namespace app\controllers;

use yii;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\data\Pagination;

use app\models\Brands;
use app\models\Categories;
use app\models\Colors;
use app\models\Lookbook;
use app\models\Sizes;

class LooksController extends Controller
{
	public function actions()
	{
		return [
			'error' => [
				'class' => 'yii\web\ErrorAction',
			],
		];
	}

	public function actionItem($id)
	{
		$item = Lookbook::findOne($id);

		return $this->render('item',
    		[
				'item' => $item
    		]
    	); 
	}

	public function actionIndex($gender = '')
	{				
		$query = (new \yii\db\Query())
			->from('lookbook')
			->where(['hidden' => 0]);

		if ($gender) {
			if ($gender == "men") {
				$query = $query->andWhere(['gender' => [0, 1]]);
			}
			if ($gender == "women") {
				$query = $query->andWhere(['gender' => [0, 2]]);
			}
		}

		$countQuery = clone $query;
		$count = $countQuery->count();

		$pages = new Pagination([
			'totalCount' => $countQuery->count(),
			'pageSize' => 999
		]);
		
		$items = $query->orderBy('order_num asc')->offset($pages->offset)->limit($pages->limit)->all();

		return $this->render('list',
    		[
				'items' => $items,
				'count' => $count,
    		]
    	);
	}
}
?>