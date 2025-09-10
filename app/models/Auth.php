<?php
namespace app\models;

use Yii;

use yii\bolt\helpers\Data;
use yii\bolt\behaviors\CacheFlush;

class Auth extends \yii\bolt\components\ActiveRecord
{
	const CACHE_KEY = 'auth';
		
	public static function tableName()
	{
		return 'auth';
	}
	  
	public function behaviors()
    {
		return [
			CacheFlush::className()
		];
    }
}