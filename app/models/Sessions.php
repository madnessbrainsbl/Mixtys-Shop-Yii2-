<?php
namespace app\models;

use Yii;

use yii\bolt\helpers\Data;
use yii\bolt\behaviors\CacheFlush;

class Sessions extends \yii\bolt\components\ActiveRecord
{
	const CACHE_KEY = 'session';
	
	public static function tableName()
	{
		return 'sessions';
	}
	
	public function behaviors()
	{
		return [
		    CacheFlush::className()
		];
	}

	
	public static function findById($id)
	{
	  	$data = (new \yii\db\Query())
			->select('*')
			->from(self::tableName())
			->where(['id'=>$id])
			->one();
			
		return $data;
	}
	
	public function getProducts()
	{
		return $this->hasMany(Products::className(), ['id' => 'product_id'])->viaTable('wishlist', ['session_id' => 'id']);
	}
	
	public function getCartProducts()
	{
		return $this->hasMany(Products::className(), ['id' => 'product_id'])->viaTable('cart', ['session_id' => 'id']);
	}
}