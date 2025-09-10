<?php

namespace app\controllers;

use yii;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\data\Pagination;

class CartController extends Controller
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
		

		return $this->render('index',
    		[

    		]
    	);
	}
}
?>