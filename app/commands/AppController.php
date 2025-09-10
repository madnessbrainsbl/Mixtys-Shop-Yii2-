<?php
namespace app\commands;

use yii;
use yii\bolt\models\Setting;

use yii\db\Query;
use yii\console\Controller;

use app\extensions\Moysklad;
use yii\bolt\models\Lookbook;

class AppController extends Controller
{    
	public function actionUpdate()
	{
		$moysklad = new Moysklad();
		$moysklad->getProducts();
	}
	
	public function actionLookbook()
	{
		Lookbook::updates();
	}
}
