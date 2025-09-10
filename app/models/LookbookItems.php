<?php
namespace app\models;

use Yii;

use yii\bolt\helpers\Data;
use yii\bolt\behaviors\CacheFlush;
use yii\behaviors\SluggableBehavior;

class LookbookItems extends \yii\bolt\components\ActiveRecord
{
	const CACHE_KEY = 'lookbook_items';
	
	public static function tableName()
	{
		return 'lookbook_items';
	}
}