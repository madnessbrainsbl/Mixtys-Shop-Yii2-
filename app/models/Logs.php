<?php
namespace app\models;

use Yii;

use yii\bolt\helpers\Data;
use yii\bolt\behaviors\CacheFlush;

class Logs extends \yii\bolt\components\ActiveRecord
{
	const CACHE_KEY = 'logs';
		
	public static function tableName()
	{
		return 'logs_access';
	}
	  
	public function behaviors()
    {
        return [
			CacheFlush::className()
        ];
    }
    	
	public static function findLastEntry($username)
	{
	  	$data = (new \yii\db\Query())
				->select('*')
				->from(self::tableName())
				->where(['username'=>$username])
				->orderBy('time DESC')
				->one();
				
		return $data;
	}
}