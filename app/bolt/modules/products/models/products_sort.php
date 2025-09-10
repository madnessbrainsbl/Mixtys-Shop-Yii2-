<?php
namespace yii\bolt\modules\products\models;

class products_sort extends \yii\bolt\components\ActiveRecord
{
  const STATUS_OFF = 1;
  const STATUS_ON = 0;

  const CACHE_KEY = 'bolt_products_sort';

  public static function tableName()
  {
      return 'products_sort';
  }
	
	public static function getConfig()
  {
 	$config = require(__DIR__.'/../config/config.php');
 	 
      return $config;
  }
}