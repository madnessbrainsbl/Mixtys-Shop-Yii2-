<?php
namespace app\models;

use Yii;

use yii\bolt\helpers\Data;
use yii\bolt\behaviors\CacheFlush;

class ProductsImages extends \yii\bolt\components\ActiveRecord
{
	const CACHE_KEY = 'products_images';
	
	public static function tableName()
	{
		return 'products_images';
	}
	
	public function behaviors()
	{
		return [
		    CacheFlush::className()
		];
	}
}