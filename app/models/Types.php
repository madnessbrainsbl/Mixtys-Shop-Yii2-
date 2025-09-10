<?php
namespace app\models;

use Yii;

use yii\bolt\helpers\Data;
use yii\bolt\behaviors\CacheFlush;

class Types extends \yii\bolt\components\ActiveRecord
{
	const CACHE_KEY = 'types';
	
	public static function tableName()
	{
		return 'types';
	}
	
	public function behaviors()
	{
		return [
		    CacheFlush::className()
		];
	}
}