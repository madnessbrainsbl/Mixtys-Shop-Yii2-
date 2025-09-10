<?php
namespace yii\bolt\modules\lookbook\models;

use Yii;
use yii\behaviors\SluggableBehavior;
use yii\bolt\behaviors\CacheFlush;
use yii\bolt\behaviors\SortableModel;

class lookbook extends \yii\bolt\components\ActiveRecord
{
  const STATUS_OFF = 1;
  const STATUS_ON = 0;

  const CACHE_KEY = 'bolt_lookbook';

  public static function tableName()
  {
      return 'lookbook';
  }
	
	public static function getConfig()
  {
 	$config = require(__DIR__.'/../config/config.php');
 	 
      return $config;
  }

  public function rules()
  {
  	$config=$this->getConfig();
		$fields=$config['fields'];
		
		foreach($fields as $field=>$f){
			if(in_array($f['type'], array('text','textarea'))){
				$rules[]=[$field,'trim'];
				//$rules[]=[$field,'required'];
			}
			if($f['type']=="slug"){
				$rules[]=['slug', 'match', 'pattern' => self::$SLUG_PATTERN, 'message' => Yii::t('bolt', 'Slug can contain only 0-9, a-z and "-" characters (max: 128).')];
				$rules[]=['slug', 'default', 'value' => null];
			}
			if($f['type']=="date"){
				$rules[]=[$field, 'default', 'value' => time()];
			}
				
			if($config['hidden']==true){
				$rules[]=['hidden', 'integer'];
				$rules[]=['hidden', 'default', 'value' => self::STATUS_ON];
			}
		}
				
    return $rules;
  }

  public function attributeLabels()
  {
    $config=$this->getConfig();
    
    $fields=$config['fields'];
	
		foreach($fields as $f=>$field){
			//$attr[$f]=Yii::t('bolt/leadershipcatsru', $field['title']);
			$attr[$f]=$field['title'];
		}
	
    return $attr;
  }

  public function behaviors()
  {
	  $config = $this->getConfig();
	  $fields = $config['fields'];
	  
	  $behaviors = [];
	  
	  $behaviors[] = CacheFlush::className();
	  $behaviors[] = SortableModel::className();
	  foreach($fields as $field=>$f){
		  if($f['type']=="slug" && $config['slug'] == "auto"){
			  $behaviors['slug'] = [
		        'class' => SluggableBehavior::className(),
		        'attribute'=> $config['slug_attr'],
		        'ensureUnique' => true,
		    ];
		  }
    }
	  
	  
    return $behaviors;
  }
}