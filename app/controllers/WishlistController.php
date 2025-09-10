<?php

namespace app\controllers;

use yii;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\data\Pagination;

use app\models\Wishlist;

class WishlistController extends Controller
{
	public function actions()
	{
		return [
			'error' => [
				'class' => 'yii\web\ErrorAction',
			],
		];
	}

	public function actionIndex($category = '')
	{	
		$isGuest = Yii::$app->user->isGuest;
		$favorites = Wishlist::list(false);

		return $this->render('index',
    		[
				'items' => $favorites,
				'isGuest' => $isGuest
    		]
    	);
	}
}
?>