<?php

namespace app\controllers;

use yii;
use yii\helpers\ArrayHelper;
use yii\web\Controller;

use app\models\Pages;
// use app\helpers\Moysklad;
use app\extensions\Moysklad;

use app\models\Products;

class SiteController extends Controller
{
	public function actions()
	{
		return [
			'error' => [
				'class' => 'yii\web\ErrorAction',
			],
		];
	}
		
	public function actionTypicle($slug = '')
	{		
		$page = Pages::findBySlug($slug);
	    $template = 'typicle';
	    
/*
	    if ($slug == 'delivery') {
		    $page = true;
		    $template = 'delivery';
	    }
	    
	    if ($slug == 'stylists') {
		    $page = true;
		    $template = 'stylists';
	    }
*/
	    
	    if($page){
			$blocks = Pages::findBlocks($page['id']);
	      	      
	    	return $this->render($template,
	    		[
	    			'page' => $page,
	    			'blocks' => $blocks
	    		]
	    	);  
	    }else{
	      \Yii::$app->response->setStatusCode(404);
	      
	      return $this->render('error',['name'=>'Страница не найдена']);  
	    }
	}
		
	public function actionIndex($slug = '')
	{	
		Yii::$app->view->params['class'] = "page--mainpage";
		Yii::$app->view->params['bodyClass'] = "mainpage";
		
		$page = Pages::find(['is', 'slug', NULL])->one();
		
		if (isset($_GET['update'])) {
			$moysklad = new Moysklad();
			// $moysklad->payed(12);
			$moysklad->getProducts();
			exit();
		}
		
		$best = Products::find()->where(['is_new'=>0])->orderBy('rand()')->limit(8)->all();
						
		return $this->render('mainpage',
    		[
				'page' => $page,
	    		'best' => $best
    		]
    	); 
	}
public function actionSuccess()
{
    $order_id = Yii::$app->request->get('order_id');
    $payment_id = Yii::$app->request->get('payment_id');

    return $this->render('success', [
        'order_id' => $order_id,
        'payment_id' => $payment_id,
    ]);
}
}
?>