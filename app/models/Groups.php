<?php
namespace app\models;

use Yii;

use yii\bolt\helpers\Data;
use yii\bolt\behaviors\CacheFlush;

class Groups extends \yii\bolt\components\ActiveRecord
{
	const CACHE_KEY = 'groups';
	
	public static function tableName()
	{
		return 'groups';
	}
	
	public function behaviors()
	{
		return [
		    CacheFlush::className()
		];
	}
	
	public function getProducts()
	{
		return $this->hasMany(Products::className(), ['id' => 'product_id'])->viaTable('cart', ['session_id' => 'id']);
	}
}