<?php
namespace app\models;

use Yii;

use yii\bolt\helpers\Data;
use yii\bolt\behaviors\CacheFlush;

use app\models\Sessions;
use app\models\Wishlist;

class Users extends \yii\bolt\components\ActiveRecord
{
	const CACHE_KEY = 'users';
	
	public static function tableName()
	{
		return 'users';
	}
	
	public function behaviors()
	{
		return [
		    CacheFlush::className()
		];
	}

	
	public static function findById($id)
	{
	  	$data = (new \yii\db\Query())
			->select('*')
			->from(self::tableName())
			->where(['admin_id'=>$id])
			->one();
			
		return $data;
	}
	
	public static function getWishlist()
	{
		$user = \Yii::$app->user->identity;
		$isGuest = Yii::$app->user->isGuest;
		$session_id = Yii::$app->getSession()->id;
		$wishlist = [];

		if ($isGuest) {			
			$session = Sessions::find()
				->where(['id' => $session_id])
				->one();
			if ($session) {
				foreach (
					$session
						->hasMany(Wishlist::className(), ['session_id' => 'id'])
						->all()
					as $w
				) {
					$wishlist[] = $w->product_id;
				}
			}
		} else {
			$user_id = $user->admin_id;
			$session = User::find()
				->where(['admin_id' => $user_id])
				->one();
			if ($session) {
				foreach (
					$session
						->hasMany(Wishlist::className(), ['user_id' => 'admin_id'])
						->all()
					as $w
				) {
					$wishlist[] = $w->product_id;
				}
			}
		}
		
		return $wishlist;
	}
}