<?php
namespace app\models;

use Yii;

use yii\bolt\helpers\Data;
use yii\bolt\behaviors\CacheFlush;
use yii\behaviors\SluggableBehavior;

class Categories extends \yii\bolt\components\ActiveRecord
{
	const CACHE_KEY = 'categories';
	
	public static function tableName()
	{
		return 'categories';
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