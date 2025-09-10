<?php
namespace app\models;

use Yii;

use yii\behaviors\SluggableBehavior;

use yii\bolt\helpers\Data;
use yii\bolt\behaviors\CacheFlush;

use app\models\Sessions;
use app\models\User;

class Wishlist extends \yii\bolt\components\ActiveRecord
{	
	const CACHE_KEY = 'wishlist';

	public static function tableName()
	{
		return 'wishlist';
	}
	
	public function rules()
	{
		$rules = [];
		$rules[]=[['product_id'], 'exist', 'skipOnError' => true, 'targetClass' => \app\models\Products::className(), 'targetAttribute' => ['product_id' => 'id']];
		$rules[]=[['session_id'], 'exist', 'skipOnError' => true, 'targetClass' => \app\models\Sessions::className(), 'targetAttribute' => ['session_id' => 'id']];
		
		return $rules;
	}
	
	public static function add($product)
	{
		$isGuest = Yii::$app->user->isGuest;
				
		if ($isGuest) {
			$session_id = Yii::$app->getSession()->id;
			
			if ($session_id) {
				if (!$wishlist = Wishlist::findOne(['session_id' => $session_id, 'product_id' => $product])) {
					$wishlist = new Wishlist();
				    $wishlist->session_id = $session_id;
				    $wishlist->product_id = $product;
				    $wishlist->save();
				}
			}
		} else {
			$user = \Yii::$app->user->identity;
			$user_id = $user->admin_id;
			
			if (isset($user_id)) {
				if (!$wishlist = Wishlist::findOne(['user_id' => $user_id, 'product_id' => $product])) {
					$wishlist = new Wishlist();
				    $wishlist->user_id = $user_id;
				    $wishlist->product_id = $product;
				    $wishlist->save();
			    }
		    }
		}
	}
	
	public static function remove($product)
	{
		$isGuest = Yii::$app->user->isGuest;
		
		if ($isGuest) {
			$session_id = Yii::$app->getSession()->id;
			
			if ($session_id) {
				$wishlist = Wishlist::findOne(['session_id' => $session_id, 'product_id' => $product]);
			    if ($wishlist) {
			    	$wishlist->delete();
			    }
			}
		} else {
			$user = \Yii::$app->user->identity;
			$user_id = $user->admin_id;
			
			if (isset($user_id)) {
				$wishlist = Wishlist::findOne(['user_id' => $user_id, 'product_id' => $product]);
			    if ($wishlist) {
			    	$wishlist->delete();
			    }
		    }
		}
	}
	
	public static function list($array = true)
	{
		$user = \Yii::$app->user->identity;
		$isGuest = Yii::$app->user->isGuest;
		$session_id = Yii::$app->getSession()->id;
		
		$wishlist = [];
		
		if ($isGuest) {
			$session = Sessions::find()->where(['id' => $session_id])->one();
			if ($session) {
				foreach ($session->hasMany(Wishlist::className(), ['session_id' => 'id'])->all() as $w) {
					if ($array) {
						$wishlist[] = $w->product_id;
					} else {
						$wishlist[] = $w;
					}
				}
			}
		} else {
			$user_id = $user->admin_id;
			$session = User::find()->where(['admin_id' => $user_id])->one();
			foreach ($session->hasMany(Wishlist::className(), ['user_id' => 'admin_id'])->all() as $w) {
				if ($array) {
					$wishlist[] = $w->product_id;
				} else {
					$wishlist[] = $w;
				}
			}
		}
		
		return $wishlist;
	}
	
	public function getProduct()
	{
		return $this->hasOne(\app\models\Products::className(), ['id' => 'product_id']);
	}
}