<?php
namespace app\models;

use Yii;

use yii\bolt\helpers\Data;
use yii\bolt\behaviors\CacheFlush;

class Sizes extends \yii\bolt\components\ActiveRecord
{
	const CACHE_KEY = 'sizes';
	
	public static function tableName()
	{
		return 'sizes';
	}
	
	public function behaviors()
	{
		return [
		    CacheFlush::className()
		];
	}
	
	public function getProduct()
	{
		return Products::findOne(['id' => $this->product_id]);
	}
}