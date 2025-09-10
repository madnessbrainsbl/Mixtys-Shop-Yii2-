<?php
namespace app\models;

use Yii;

use yii\bolt\helpers\Data;
use yii\bolt\behaviors\CacheFlush;
use yii\behaviors\SluggableBehavior;

class Colors extends \yii\bolt\components\ActiveRecord
{
	const CACHE_KEY = 'colors';
	
	public static function tableName()
	{
		return 'colors';
	}
}