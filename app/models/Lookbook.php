<?php
namespace app\models;

use Yii;

use yii\db\Query;

use yii\bolt\helpers\Data;
use yii\bolt\behaviors\CacheFlush;

class Lookbook extends \yii\bolt\components\ActiveRecord
{
	const CACHE_KEY = 'lookbook';
	
	public static function tableName()
	{
		return 'lookbook';
	}
	
	public function behaviors()
	{
		return [
		    CacheFlush::className()
		];
	}
	
	public function getItems()
	{
		return $this->hasMany(Products::className(), ['id' => 'id_product'])->viaTable('lookbook_items', ['id_item' => 'id']);
	}
	
	public function getColors()
	{
		return $this->hasMany($this::className(), ['group_id' => 'group_id'])->where(['hidden'=>0])->orderBy('id');
	}
	
	public static function updates()
	{
		$items = Lookbook::find()->all();
		foreach($items as $i) {
			$query = new Query;
			$products = [];
			foreach($query->select('id_product, id_item')->from('lookbook_items')->where(['id_item'=>$i['id']])->all() as $p) {
				$products[] = $p['id_product'];
			};
			$sum = $query->select('price')->from('products')->where(['id'=>$products])->sum('price');
			$i->price = $sum;
			$i->save();
		};
	}
}