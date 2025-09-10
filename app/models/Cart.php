<?php
namespace app\models;

use Yii;

use yii\behaviors\SluggableBehavior;

use yii\bolt\helpers\Data;
use yii\bolt\behaviors\CacheFlush;
use yii\bolt\helpers\Image;

use app\models\Sessions;
use app\models\User;

class Cart extends \yii\bolt\components\ActiveRecord
{	
	const CACHE_KEY = 'cart';

	public static function tableName()
	{
		return 'cart';
	}
	
	public function rules()
	{
		$rules = [];
		$rules[]=[['product_id'], 'exist', 'skipOnError' => true, 'targetClass' => \app\models\Products::className(), 'targetAttribute' => ['product_id' => 'id']];
		$rules[]=[['session_id'], 'exist', 'skipOnError' => true, 'targetClass' => \app\models\Sessions::className(), 'targetAttribute' => ['session_id' => 'id']];
		$rules[]=[['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => \app\models\User::className(), 'targetAttribute' => ['user_id' => 'admin_id']];
		
		return $rules;
	}
	
	public function getProduct()
	{
		return $this->hasOne(\app\models\Products::className(), ['id' => 'product_id']);
	}
	
	public function getSize()
	{
		return $this->hasOne(\app\models\Sizes::className(), ['id' => 'size_id']);
	}
	
	public static function getCartCounts ()
	{
		$user = \Yii::$app->user->identity;
		$isGuest = Yii::$app->user->isGuest;
		$session_id = Yii::$app->getSession()->id;

		$quantity = 0; 
		$total = 0;
		
		if ($isGuest) {
			$session = Sessions::find()->where(['id' => $session_id])->one();
			if ($session) {
				foreach (Cart::find()->where(['session_id'=>$session_id])->all() as $c) {
					$cart[$c['product_id']] = $c['quantity'];
					$quantity += $c['quantity'];
					$total += $c['quantity'] * $c->product['price'];
				}
			}
		} else {
			$user_id = $user->admin_id;
			$session = User::find()->where(['admin_id' => $user_id])->one();
			
			foreach (Cart::find()->where(['user_id'=>$user_id])->all() as $c) {
				$cart[$c['product_id']] = $c['quantity'];
				$quantity += $c['quantity'];
				$total += $c['quantity'] * $c->product['price'];
			}
		}
		
		return [
			'quantity' => $quantity,
			'total' => $total
		];
	}
	
	public static function add($product, $size)
	{
		$isGuest = Yii::$app->user->isGuest;
				
		if ($isGuest) {
			$session_id = Yii::$app->getSession()->id;
			
			if ($session_id) {
				$cart = Cart::find()->where(['session_id' => $session_id, 'product_id' => $product, 'size_id' => $size])->one();
			    if (!$cart) {
					$cart = new Cart();
					$cart->session_id = $session_id;
					$cart->product_id = $product;
					$cart->size_id = $size;
					$cart->quantity = 1;
					$cart->added_at = date('Y-m-d H:i:s');
				} else {
					$cart->quantity = $cart->quantity + 1;
				}
			    
			    $cart->save();
			}
		} else {
			$user = \Yii::$app->user->identity;
			$user_id = $user->admin_id;
			
			if (isset($user_id)) {
				$cart = Cart::find()->where(['user_id' => $user_id, 'product_id' => $product, 'size_id' => $size])->one();
				if (!$cart) {
					$cart = new Cart();
					$cart->user_id = $user_id;
					$cart->product_id = $product;
					$cart->size_id = $size;
					$cart->quantity = 1;
					$cart->added_at = date('Y-m-d H:i:s');
				} else {
					$cart->quantity = $cart->quantity + 1;
				}

				$cart->save();
		    }
		}
	}
	
	public static function quantity($product, $size, $quantity) {
		$isGuest = Yii::$app->user->isGuest;
				
		if ($isGuest) {
			$session_id = Yii::$app->getSession()->id;
			
			if ($session_id) {
				$cart = Cart::find()->where(['session_id' => $session_id, 'product_id' => $product, 'size_id' => $size])->one();
			    $cart->quantity = $quantity;
			    $cart->save();
			}
		} else {
			$user = \Yii::$app->user->identity;
			$user_id = $user->admin_id;
			
			if (isset($user_id)) {
				$cart = Cart::find()->where(['user_id' => $user_id, 'product_id' => $product, 'size_id' => $size])->one();
				$cart->quantity = $quantity;
			    $cart->save();
		    }
		}	
	}
	
	public static function remove($product, $size)
	{
		$isGuest = Yii::$app->user->isGuest;
				
		if ($isGuest) {
			$session_id = Yii::$app->getSession()->id;
			
			if ($session_id) {
				$cart = Cart::find()->where(['session_id' => $session_id, 'product_id' => $product, 'size_id' => $size])->one();
			    if ($cart) {
					$cart->delete();
				}
			}
		} else {
			$user = \Yii::$app->user->identity;
			$user_id = $user->admin_id;
			
			if (isset($user_id)) {
				$cart = Cart::find()->where(['user_id' => $user_id, 'product_id' => $product, 'size_id' => $size])->one();
				if ($cart) {
					$cart->delete();
				}
		    }
		}
	}
	
	public static function list()
	{
		$return = [];
		$isGuest = Yii::$app->user->isGuest;
				
		if ($isGuest) {
			$session_id = Yii::$app->getSession()->id;
			
			if ($session_id) {
				$cart = Cart::find()->where(['session_id' => $session_id])->all();
			}
		} else {
			$user = \Yii::$app->user->identity;
			$user_id = $user->admin_id;
			
			if (isset($user_id)) {
				$cart = Cart::find()->where(['user_id' => $user_id])->all();
		    }
		}
		
		$total = 0; 
		$quantity = 0;
		
		$return['items'] = [];
		foreach ($cart as $c) {
			$product = $c->product;
			$size = $c->size;
			
			if ($size){
				$return['items'][] = [
					'id' => $product['id'],
					'sizeId' => $size['id'],
					'brandId' => $product->brand['id'],
					'name' => $product['name'],
					'brand' => $product->brand['name'],
					'color' => $product->color['name'],
					'size' => $size['name'],
					'link' => '/shop/'.$product['id'],
					'image' => Image::thumb($product['image'], 200),
					'quantity' => $c['quantity'],
					'price' => number_format($product['price'], 0, ' ', ' '),
					'total' => number_format($product['price'] * $c['quantity'], 0, ' ', ' '),
				];
			}
			
			$quantity += $c['quantity'];
			$total += $product['price'] * $c['quantity'];
		}
		
		$return['total'] = number_format($total, 0, ' ', ' ');
		$return['totalInt'] = $total;
		$return['quantity'] = $quantity;
		
		return $return;
	}
}