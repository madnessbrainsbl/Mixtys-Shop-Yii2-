<?php
namespace app\models;

use Yii;

use yii\bolt\helpers\Data;
use yii\bolt\behaviors\CacheFlush;
use yii\behaviors\SluggableBehavior;

class Brands extends \yii\bolt\components\ActiveRecord
{
	const CACHE_KEY = 'brands';
	
	public static function tableName()
	{
		return 'brands';
	}
	
	public function behaviors()
	{
		return [
		    CacheFlush::className(),
		    [
                'class' => SluggableBehavior::className(),
                'attribute' => 'name',
                'slugAttribute' => 'slug'
            ],
		];
	}
}