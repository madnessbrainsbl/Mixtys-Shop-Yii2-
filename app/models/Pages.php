<?php
namespace app\models;

use Yii;

use yii\bolt\helpers\Data;
use yii\bolt\behaviors\CacheFlush;

class Pages extends \yii\bolt\components\ActiveRecord
{
		const CACHE_KEY = 'pages';
		
		public static function tableName()
	  {
	      return 'pages';
	  }
	  
	  public static function blocksTableName()
	  {
	      return 'pages_blocks';
	  }
	  
	  public function behaviors()
    {
        return [
            CacheFlush::className()
        ];
    }
	  
	  public static function findAllList()
    {
	  		$data = (new \yii\db\Query())
					->select('*')
					->from(self::tableName())
					->where(['hidden'=>0])
					->orderBy('order_num')
					->all();
				
				$return=[];
				
				foreach($data as $d){
					$return[$d['id']]=$d;
				}
					
				return $return;
	  }
	  
	  public static function findBlocks($id)
    {
	  		$data = (new \yii\db\Query())
					->select('*')
					->from(self::blocksTableName())
					->where(['id_item' => $id, 'hidden' => 0])
					->orderBy('order_num')
					->all();
					
				return  $data;
	  }
	  
	  public static function findBySlug($slug)
	  {
		  	$data = (new \yii\db\Query())
					->select('*')
					->from(self::tableName())
					->where(['slug'=>$slug, 'hidden'=>0])
					->one();
					
				return $data;
	  }
}