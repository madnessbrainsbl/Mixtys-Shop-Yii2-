<?php
namespace app\controllers;

use yii;
use yii\db\Query;
use yii\web\Controller;

use yii\bolt\helpers\Data;
use yii\bolt\helpers\Image;
use yii\bolt\models\Setting;

use yii\helpers\Json;
use app\helpers\Dadata;

use app\models\Cart;
use app\models\Lookbook;
use app\models\Orders;
use app\models\Products;
use app\models\Wishlist;

use app\helpers\Moysklad;

class AjaxController extends Controller
{	
	public function beforeAction($action)
    {
        Yii::$app->controller->enableCsrfValidation = false;
            
        return parent::beforeAction($action);
    }

    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
        ];
    }
    
    public function actionTmp()
	{
		$order = Orders::findOne(69);
		// Bonusplus
		$data = [];
		$data['phone'] = str_replace('+', '', $order->phone);
		$data['items'] = [];
		$data['bonusDebit'] = 0;
		$data['externalId'] = $order->id;
		
		foreach ($order->items as $i) {
			$data['items'][] = [
				'sum' => $i->price * $i->quantity,
				'qnt' => $i->quantity,
				'product' => $i->product->ms_id,
				'ext' => $i->id,
				'price' => $i->price
			];	
		}
	
		$curl = curl_init();
		
		$header = array();
		$header[] = 'Content-Type: application/json';
		$header[] = 'Authorization: ApiKey '.base64_encode('6CC1A891-159C-4F88-A88A-5630A41E5E45');
		
		curl_setopt($curl, CURLOPT_URL, 'https://bonusplus.pro/api/retail');
		curl_setopt($curl, CURLOPT_HTTPHEADER, $header);
		curl_setopt($curl, CURLOPT_POST, true);
		curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
		$result = curl_exec($curl);
		
		if(!$result){die("Connection Failure");}
		curl_close($curl);
		echo $result;
	}

    public function actionKassa()
	{
		$content = trim(file_get_contents("php://input"));
		$data = Json::decode($content);
		
		$file = $_SERVER['DOCUMENT_ROOT'].'/log.txt';
		$current = file_get_contents($file);
		$current .= serialize($data)."\n";
		file_put_contents($file, $current);
				
		if ($data['event'] == "payment.succeeded" && $data['object']['paid'] == true) {
			$order = Orders::findOne($data['object']['metadata']['orderNumber']);
			// $order = Orders::findOne(80);
			if ($order) {
				$order->payed_at = date('Y-m-d H:i:s');
				$order->save();
				
				// Bonusplus добавляет клиента
				$data = [];
				$data['phone'] = $order->phone;
				
				$curl = curl_init();
				
				$header = array();
				$header[] = 'Content-Type: application/json';
				$header[] = 'Authorization: ApiKey '.base64_encode('6CC1A891-159C-4F88-A88A-5630A41E5E45');
				
				curl_setopt($curl, CURLOPT_URL, 'https://bonusplus.pro/api/customer');
				curl_setopt($curl, CURLOPT_HTTPHEADER, $header);
				curl_setopt($curl, CURLOPT_POST, true);
				curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
				curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
				$result = curl_exec($curl);
				
				if(!$result){die("Connection Failure");}
				curl_close($curl);
				
				// Bonusplus расчет стоимости
				$data = [];
				$data['phone'] = $order->phone;
				$data['items'] = [];
				$data['bonusDebit'] = $order->bonus_minus_sum;
				$data['externalId'] = $order->id;
				
				foreach ($order->items as $i) {
					$data['items'][] = [
						'sum' => $i->price * $i->quantity,
						'qnt' => $i->quantity,
						'product' => $i->product->ms_id,
						'ext' => $i->id,
						'price' => $i->price
					];	
				} 
				
				$curl = curl_init();
				
				$header = array();
				$header[] = 'Content-Type: application/json';
				$header[] = 'Authorization: ApiKey '.base64_encode('6CC1A891-159C-4F88-A88A-5630A41E5E45');
				
				curl_setopt($curl, CURLOPT_URL, 'https://bonusplus.pro/api/retail/calc');
				curl_setopt($curl, CURLOPT_HTTPHEADER, $header);
				curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "PUT");
				curl_setopt($curl, CURLOPT_POST, true);
				curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
				curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
				$result = curl_exec($curl);
				
				if(!$result){die("Connection Failure");}
				curl_close($curl);
				
				$calc = json_decode($result, true);
				$calc['maxDebitBonuses'];
				
				$order->bonus_plus_sum = $calc['maxDebitBonuses'];
				$order->save();
				
				// Bonusplus добавляем заказ
				$curl = curl_init();
				
				$header = array();
				$header[] = 'Content-Type: application/json';
				$header[] = 'Authorization: ApiKey '.base64_encode('6CC1A891-159C-4F88-A88A-5630A41E5E45');
				
				curl_setopt($curl, CURLOPT_URL, 'https://bonusplus.pro/api/retail');
				curl_setopt($curl, CURLOPT_HTTPHEADER, $header);
				curl_setopt($curl, CURLOPT_POST, true);
				curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
				curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
				$result = curl_exec($curl);
				
				if(!$result){die("Connection Failure");}
				curl_close($curl);
				
				// Moysklad
				$moysklad = new Moysklad();
				$moysklad->payed($order->id);
			}
			file_put_contents($file, $current.'ok!');
		}
	}

    public function actionWishlist()
	{
		$return = [];
		
		$content = trim(file_get_contents("php://input"));
		$data = $_POST;

		if(is_array($data) && isset($data['id']) && $data['id'] > 0) {
			if ($data['action'] == "add") {
				Wishlist::add($data['id']);
			}
			
			if ($data['action'] == "remove") {
				Wishlist::remove($data['id']);
			}
						
			$favorites = Wishlist::list();
			$return['count'] = sizeof($favorites);
		}
		
		return Json::encode($return);
	}
    
	public function actionAddress()
	{
		$return = [];
		
		$content = trim(file_get_contents("php://input"));
		$data = Json::decode($content);
		
		$return = Dadata::address($_GET['q']);
		
		return Json::encode($return);
	}
	
    public function actionQuickView($id)
	{
		$item = Products::findOne($id);

		return $this->renderpartial('quick-view',
    		[
				'item' => $item,
    		]
    	); 
	}
	
	public function actionQuickLooks($id)
	{
		$item = Lookbook::findOne($id);

		return $this->renderpartial('quick-look',
    		[
				'item' => $item,
    		]
    	); 
	}
	
	public function actionQuickShop($id)
	{
		$item = Products::findOne($id);

		return $this->renderpartial('quick-shop',
    		[
				'item' => $item,
    		]
    	); 
	}
        
    public function actionCart() 
    {
	    $request = Yii::$app->request;
	    $data = $request->post();
	    
		$return = [];
	    
	    if ($data['action'] == "count") {
		    $cart = Cart::getCartCounts();
		    
		    return Json::encode($cart);
		} else {	    
			if ($data['action'] == "add") {
				Cart::add($data['product'], $data['size']);
			}
			if ($data['action'] == "remove") {
				Cart::remove($data['product'], $data['size']);
			}
			if ($data['action'] == "quantity") {
				Cart::quantity($data['product'], $data['size'], $data['quantity']);
			}
			echo $this->renderpartial('cart',
	    		[
					'cart' => Cart::list()
	    		]
	    	); 
    	}
    	exit();
    }
    
    public function actionRetail()
    {
	    header ("Content-Type:text/xml");
	    $key = 'retail_xml';
	    
	    $data = Data::cache($key, 1, function(){
			$xml = Retailcrm::getXmlList();
			$result = $xml->asXML();
			
			return $result;
		});
		
		$data = Retailcrm::getXmlList()->asXML();
	    
		echo $data;
		exit();
    }
}