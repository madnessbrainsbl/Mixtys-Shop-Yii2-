<?php
namespace app\extensions;

use yii;
use yii\db\Connection;
use yii\helpers\ArrayHelper;
use yii\helpers\StringHelper;

use yii\bolt\models\Brands;
use yii\bolt\models\Categories;
use yii\bolt\models\Colors;
use yii\bolt\models\Groups;
use yii\bolt\models\Products;
use yii\bolt\models\ProductsImages;
use yii\bolt\models\Sizes;

use MoySklad\Components\FilterQuery;
use MoySklad\Components\Specs\QuerySpecs\QuerySpecs;
use MoySklad\Components\Specs\LinkingSpecs;
use MoySklad\Entities\Assortment;
use MoySklad\Entities\Counterparty;
use MoySklad\Entities\Documents\Movements\Enter;
use MoySklad\Entities\Documents\Orders\CustomerOrder;
use MoySklad\Entities\Organization;
use MoySklad\Entities\Products\Product;
use MoySklad\Entities\Products\Variant;
use MoySklad\Entities\Store;
use MoySklad\Entities\Misc\Attribute;
use MoySklad\Lists\EntityList;
use MoySklad\MoySklad as MoySkladClass;

class Moysklad
{
	private $login = 'admin@onlitsen1';
	private $password = 'mIxpAS12aUG210812!';
	private $onpage = 200;
	
	public function __construct() {
	
	}	
	
	public function newOrder() {
		$sklad = MoySkladClass::getInstance($this->login, $this->password);
		
		$org = Organization::query($sklad)->getList()->get(0);
		$store = Store::query($sklad)->getList()->get(0);
		
		$specs = LinkingSpecs::create([
			"name" => "attributes",
			"multiple" => true
		]);
		
		// Select order
		// $order = CustomerOrder::query($sklad)->byId('7a031e15-bfe8-11ed-0a80-02f700126efd');
		// echo "<pre>";
		// var_dump($order);
		// exit();
		
		// Select user
		$countryparty = Counterparty::query($sklad)->byId('ba6cb5c9-bfe5-11ed-0a80-0c72001258b0');
		
		// Create user
		// $countryparty = (new Counterparty($sklad, [
		// 	'name' => 'Павел Лебедев',
		// 	'legalFirstName' => 'Павел',
		// 	'legalLastName' => 'Лебедев',
		// 	'email' => 'box276@mail.ru',
		// 	'phone' => '+7 916 759 7000',
		// 	'companyType' => 'individual'
		// ]))->buildCreation()->execute();
		
		echo "Cp id: " . $countryparty->id;
		
		// Item
		$productItem = Variant::query($sklad)->byId('a8e74b98-5119-11ec-0a80-0d420025a1ca');
		$productItem->quantity = (int) 1;
		$productItem->price = (int) 10100 * 100;
		
		// Items
		$positionList = new EntityList($sklad);
		$positionList->push($productItem);
		
		echo "<pre>";
		var_dump($positionList);
		exit();
		
		try {
			$co = (new CustomerOrder($sklad))->buildCreation()
				->addCounterparty($countryparty)
				->addOrganization($org)
				->addPositionList($positionList)
				->execute();
		} catch (Exception $e) {
			echo 'Caught exception: ',  $e->getMessage(), "\n";
		}
		
		echo "<pre>";
		var_dump($co);
		exit();
	}
	
	public function newOrder2() {
		$sklad = MoySkladClass::getInstance($this->login, $this->password);
		
		$org = Organization::query($sklad)->getList()->get(0);
		$store = Store::query($sklad)->getList()->get(0);
		
		$specs = LinkingSpecs::create([
			"name" => "attributes",
			"multiple" => true
		]);
		$countryparty = (Counterparty::query($sklad))->byId('504fd02e-af4b-11ed-0a80-1169000f5b69');
		// $countryparty->fields->companyType = 'individual';
		// $countryparty->fields->phone = '+79167597000';
		// $countryparty->fields->email = 'hello@someguy.ru';
		// $countryparty = $countryparty->buildUpdate()->execute();
			
		// $cp = (new Counterparty($sklad, [
		// 	'name' => 'Павел',
		// 	'companyType' => 'individual'
		// ]))->buildCreation()->execute();
		// echo "Cp id:" . $cp->id;
				
		
		// $productItem = Product::query($sklad)->byId('baf4b47e-5764-11ec-0a80-060a000e5ab0');
		$productItem = Variant::query($sklad)->byId('bafcfff3-5764-11ec-0a80-060a000e5ab9');
		$productItem->quantity = (int) 1;
		$productItem->price = (int) 1500;
		
		$positionList = new EntityList($sklad);
		$positionList->push($productItem);
		
		try {
			$co = (new CustomerOrder($sklad, [
				"name" => "test #2"
			]))
				->buildCreation()
				->addCounterparty($countryparty)
				->addOrganization($org)
				->addPositionList($positionList)
				->execute();
		} catch (Exception $e) {
			echo 'Caught exception: ',  $e->getMessage(), "\n";
		}
		
		$this->say("Order id:" . $co->id );
	}
	
	public function getStock() {
		$url = 'https://online.moysklad.ru/api/remap/1.2/report/stock/bystore/current?filter=storeId=f78bf0c9-84e8-11ec-0a80-0c360020da20';
		$headers = [];
// 		$headers[] = 'Authorization: Bearer '.Yii::$app->params['moysklad'];
		$headers[] = 'Authorization: Basic '.base64_encode($this->login . ':' . $this->password);
		
		$ch = curl_init(); 
        curl_setopt($ch, CURLOPT_URL, $url); 
        curl_setopt($ch, CURLOPT_HEADER, false); 
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers); 
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        $json = curl_exec($ch);
        $data = json_decode($json, true);
        
        Yii::$app->db->createCommand()->update('sizes', ['stock' => 0])->execute();
        
        foreach ($data as $d) {
	        $size = Sizes::findOne(['ms_id' => $d['assortmentId']]);
	        if ($size) {
		        $stock = $d['stock'];
		        if ($stock < 0) $stock = 0;
		        $size['stock'] = $stock;
		        $size->save();
	        }
        }
        
        foreach (Sizes::find()->select('sum(stock) as stock, product_id')->groupBy('product_id')->all() as $s) {
			$product = Products::findOne(['id' => $s['product_id']]);
			if ($product) {
				$stock = $s['stock'];
				if ($stock < 0) $stock = 0;
				$product->stock = $stock;
				$product->save();
			}
		};
		
		echo 'updated';
	}
	
	public function getProducts() {
		for ($page = 1; $page <= 1000; $page++) {
			$url = 'https://online.moysklad.ru/api/remap/1.2/entity/assortment?limit='.$this->onpage.'&offset='.(($page - 1) * $this->onpage);
			
			$headers = [];
			$headers[] = 'Authorization: Basic '.base64_encode($this->login . ':' . $this->password);
			
			$ch = curl_init(); 
	        curl_setopt($ch, CURLOPT_URL, $url); 
	        curl_setopt($ch, CURLOPT_HEADER, false); 
	        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers); 
	        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	        
	        $json = curl_exec($ch);
	        $data = json_decode($json, true);
	        
	        $colors = [];
	        foreach (Colors::find()->all() as $c) {
		        $colorCode = $c['ms_code'];
		        $colors[md5($colorCode)] = $c;
	        } 
	        
	        $categories = [];
	        foreach (Categories::find()->all() as $c) {
		        $catCode = $c['ms_code'];
		        $categories[md5($catCode)] = $c;
	        }
	        
	        $brands = [];
	        foreach (Brands::find()->all() as $c) {
		        $barCode = $c['ms_code'];
		        $brands[$barCode] = $c;
	        }
	        	        
			if (isset($data['rows']) && $data['rows'] >0) {
				foreach ($data['rows'] as $item) {
					// Adding groups
					if ($item['meta']['type'] == "product") {
						$brandId = 0;
						$gender = 0;
						$brandName = '';
						$genderName = '';
						$description = '';
						
						$cat = explode("/", $item['pathName']);
						$catX = 0;
						$fullPath = '';
						$prePath = '';
					
						foreach ($cat as $c) {
							$prePath = $fullPath;
							if ($fullPath == '') {
								$fullPath = $c;
							} else {
								$fullPath = $fullPath.'/'.$c;
							}
							if (isset($categories[md5($fullPath)])) {
								$category = $categories[md5($fullPath)];
							} else {
								$parent_1_id = 0;
								$parent_2_id = 0;
								$parent_3_id = 0;
								
								if ($catX>0) {
									$parent_1_id = $categories[md5($prePath)]['parent_1_id'];
									$parent_2_id = $categories[md5($prePath)]['parent_2_id'];
									$parent_3_id = $categories[md5($prePath)]['parent_3_id'];
									${'parent_'.$catX.'_id'} = $categories[md5($prePath)]['id'];
								}
								
								$newCat = new Categories();
								$newCat->ms_code = $fullPath;
								$newCat->name = $c;
								$newCat->parent_1_id = $parent_1_id;
								$newCat->parent_2_id = $parent_2_id;
								$newCat->parent_3_id = $parent_3_id;
								$newCat->order_num = 0;
								$newCat->hidden = 0;
								
								$newCat->save();
								$categories[md5($fullPath)] = $newCat;
							}
							
							$catX++;	
						}
						
						$category = $categories[md5($item['pathName'])];
						
						if (isset($item['supplier'])) {						
							$brandLinks = explode("/", $item['supplier']['meta']['href']);
							$brand_code = end($brandLinks);
							
							if (isset($brands[$brand_code])) {
								$brand = $brands[$brand_code];
							} else {			
								$headers = [];
								$headers[] = 'Authorization: Basic '.base64_encode($this->login . ':' . $this->password);
								
								$ch = curl_init(); 
						        curl_setopt($ch, CURLOPT_URL, $item['supplier']['meta']['href']); 
						        curl_setopt($ch, CURLOPT_HEADER, false); 
						        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers); 
						        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
						        
						        $json = curl_exec($ch);
						        $dataBrand = json_decode($json, true);	
						        
						        $brand = new Brands();
						        $brand->ms_code = $dataBrand['id'];
						        $brand->name = $dataBrand['name'];
						        $brand->order_num = 0;
						        $brand->hidden = 0;
						        
						        $brand->save();
						        
						        $brands[$dataBrand['id']] = $brand;
							}
						}
						
						if (isset($item['description'])) {
							$description = $item['description'];
						}
						
													
						if (!$group = Groups::findOne(['ms_id' =>  $item['id']])) {
							$group = new Groups();
							$group->ms_id =  $item['id'];
							$group->ms_code = $item['externalCode'];
							$group->article = $item['code'];
							$group->name = $item['name'];
							$group->save();	
						}
						if (isset($item['article'])) {
							$group->vendor_code = $item['article'];
						}
						$group->parent_1_id = $category['parent_1_id'];
						$group->parent_2_id = $category['parent_2_id'];
						$group->parent_3_id = $category['parent_3_id'];
						$group->brand_id = $brand->id;
						$group->materials = $description; 
						$group->save();
						
						if ($group->images == 0) {
							$url = $item['images']['meta']['href'];
			
							$headers = [];
							$headers[] = 'Authorization: Basic '.base64_encode($this->login . ':' . $this->password);
							
							$ch = curl_init(); 
					        curl_setopt($ch, CURLOPT_URL, $url); 
					        curl_setopt($ch, CURLOPT_HEADER, false); 
					        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers); 
					        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
					        
					        $json = curl_exec($ch);
					        $data = json_decode($json, true);
					        
					        $x=0;
					        foreach ($data['rows'] as $image) {
						        $ext = explode('.', $image['filename']);
						        $ext = end($ext);
	
						        $url = $image['meta']['downloadHref'];
				
								$headers = [];
								$headers[] = 'Authorization: Basic '.base64_encode($this->login . ':' . $this->password);
								
								$ch = curl_init(); 
						        curl_setopt($ch, CURLOPT_URL, $url); 
						        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true); 
						        curl_setopt($ch, CURLOPT_HEADER, false); 
						        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers); 
						        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
						        
						        $data = curl_exec($ch);
						        
						        $file = '/uploads/sklad/'.Yii::$app->security->generateRandomString(20).'.'.$ext;
						        $filename = $_SERVER['DOCUMENT_ROOT'].$file;
						        file_put_contents($filename, $data);
						        
						        $image = new ProductsImages();
						        $image->product_id = $group->id;
						        $image->image = $file;
						        $image->order_num = $x;
						        $image->save();

						        $x++;
					        }
							
							$group->images = 1;
							$group->save();
						}
					} 
					
					// Adding product
					if ($item['meta']['type'] == "variant" && isset($item['product'])) {
						$href = explode("/", $item['product']['meta']['href']);
						$parent_id = end($href);
						
						$group = Groups::findOne(['ms_id' => $parent_id]);
						if ($group && isset($item['characteristics'])) {
							$sizeName = '';
							$colorName = '';
							$price = 0;
							
							foreach ($item['characteristics'] as $c) {
								if ($c['name'] == "Цвет") {
									$colorName = $c['value'];
								}
								if ($c['name'] == "Размер") {
									$sizeName = $c['value'];
								}
							}
							
							foreach ($item['salePrices'] as $p) {
								if ($p['priceType']['name'] == "Цена продажи") {
									$price = $p['value'] / 100;
								}
							}
							
							if ($colorName != '') {
								$colorCode = trim(mb_strtolower($colorName));
								if (!isset($colors[md5($colorCode)])) {
									$color = new Colors();
									$color->ms_code = trim(mb_strtolower($colorName));
									$color->name = $colorName;
									$color->order_num = 0;
									$color->hidden = 0;
									$color->save();
									
									$colors[md5($colorCode)] = $color;
								} 
								$color = $colors[md5($colorCode)];
							}
							
							if (!$product = Products::findOne(['group_id' => $group->id, 'color_name' => $colorName])) {
								$product = new Products();
								
								$product->ms_id =  $group['ms_id'];
								$product->ms_code = $group['ms_code'];
								$product->article = $group['article'];
								$product->name = $group['name'];
								// $product->materials = $group['materials'];
								$product->is_new = 1;
								$product->hidden = 1;
							}
							$product->group_id =  $group['id'];
							$product->parent_1_id =  $group['parent_1_id'];
							$product->parent_2_id =  $group['parent_2_id'];
							$product->parent_3_id =  $group['parent_3_id'];
							$product->materials = $group['materials'];
							
							$product->color_name = $colorName;
							$product->color_id =  $color['id'];
							$product->brand_id = $group['brand_id'];
							
							$product->vendor_code = $group['vendor_code'];
							$product->price = $price;
							$product->color_id =  $color['id'];
							$product->save();
							
							if (!$product['image']) {
								if ($product->imageGet) {
									$product->image = $product->imageGet['image'];
								}
								if ($product->imageHoverGet) {
									$product->image_hover = $product->imageHoverGet['image'];
								}
								$product->save();
							}
							
// 							if ($sizeName == "F") $sizeName = "FREE SIZE";
							
							// Adding size
							if (!$size = Sizes::findOne(['product_id' => $product->id, 'name' => $sizeName])) {
								$size = new Sizes();
								$size->group_id = $group->id;
								$size->product_id = $product->id;
								$size->ms_id = $item['id'];
								$size->ms_code = $item['externalCode'];
								$size->article = $item['code'];
								$size->name = $sizeName;
							}
							$stock = $item['stock'];
							if ($stock < 0) $stock = 0;
							$size->stock = $stock;
							$size->price = $price;
							$size->save();
						}
					}
				}
			} else {
				break;
			}
		}
		
		foreach (Sizes::find()->select('sum(stock) as stock, product_id')->groupBy('product_id')->all() as $s) {
			$product = Products::findOne(['id' => $s['product_id']]);
			if ($product) {
				$product->stock = $s['stock'];
				$product->save();
			}
		};
		echo 'updated';
		return;
	}	
}
?>