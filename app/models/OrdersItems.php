<?php
namespace app\models;

use Yii;

use yii\bolt\helpers\Data;
use yii\bolt\behaviors\CacheFlush;

class OrdersItems extends \yii\bolt\components\ActiveRecord
{
	const CACHE_KEY = 'OrdersItems';
    /**
     * @var mixed|null
     */
    public $quantity;

    public static function tableName()
	{
		return 'orders_items';
	}

    public function rules()
    {
        return [
            [['order_id', 'product_id'], 'required']
        ];
    }

    public function getOrder()
    {
        return $this->hasOne(Orders::class, ['id' => 'order_id']);
    }

public function behaviors()
	{
		return [
		    CacheFlush::className()
		];
	}
	
	public function getProduct()
	{
		return $this->hasOne(Products::className(), ['id' => 'product_id']);
	}
	
	public function getSize()
	{
		return $this->hasOne(Sizes::className(), ['id' => 'size_id']);
	}
}