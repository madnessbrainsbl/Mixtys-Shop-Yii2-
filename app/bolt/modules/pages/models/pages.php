<?php
namespace yii\bolt\modules\pages\models;

use Yii;
use yii\behaviors\SluggableBehavior;
use yii\bolt\behaviors\CacheFlush;
use yii\bolt\behaviors\SortableModel;

class pages extends \yii\bolt\components\ActiveRecord
{
  const STATUS_OFF = 1;
  const STATUS_ON = 0;

  const CACHE_KEY = 'bolt_pages';

  public static function tableName()
  {
      return 'pages';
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
	  
	  $slug_attr=['id','name'];
	  if(!empty($config['slug_attr'])) $slug_attr=$config['slug_attr'];
	  
	  $behaviors = [];
	  
	  $behaviors[] = CacheFlush::className();
	  $behaviors[] = SortableModel::className();
	  foreach($fields as $field=>$f){
		  if($f['type']=="slug" && $config['slug']=="auto"){
			  $behaviors['slug'] = [
		        'class' => SluggableBehavior::className(),
		        'attribute' => $slug_attr,
		        'ensureUnique' => true,
		    ];
		  }
    }
	  
	  
    return $behaviors;
  }
}