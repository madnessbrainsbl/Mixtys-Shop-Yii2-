<?php
namespace app\extensions;

use yii;
use yii\db\Connection;
use yii\helpers\ArrayHelper;
use yii\helpers\StringHelper;
use yii\bolt\helpers\Image;

use yii\bolt\models\Groups;
use yii\bolt\models\Products;
use yii\bolt\models\Colors;
use yii\bolt\models\Sizes;

class Retailcrm
{
	public static function getXmlList()
	{
		$products = [];
		foreach (Products::find()->all() as $p) {
			$products[$p['id']] = $p;
		};
		
		$colors = [];
		foreach (Colors::find()->all() as $c) {
			$colors[$c['id']] = $c;
		};
		
		$sizes = [];
		foreach (Sizes::find()->all() as $s) {
			$sizes[$s['id']] = $s;
		};
		
		$xml = new \SimpleXMLElement('<?xml version="1.0" encoding="utf-8"?><yml_catalog date="'.date('Y-m-d H:i:s').'" />');
		$xmlShop = $xml->addChild('shop');
		$xmlShop->addChild('name', 'BAYZ');
		
		$xmlOffers = $xmlShop->addChild('offers');
		foreach ($sizes as $s) {			
			$name = $s->product['name'];
			$productName = $s->product['name'];
			
			$xmlOffer = $xmlOffers->addChild('offer');
			$xmlOffer->addAttribute('id', $s['id']);
			$xmlOffer->addAttribute('productId', $s->product['id']);
			$xmlOffer->addAttribute('quantity', $s['stock']);
			$xmlOffer->addChild('name', $name);
			$xmlOffer->addChild('productName', $name);
			$xmlOffer->addChild('xmlId', $s['accounting_id']);
			$xmlOffer->addChild('price', $s['price']);
			$xmlOffer->addChild('url', 'https://bayzshop.com/shop/'.$s->product['slug']);
			if ($s->product['image'] !="") {
				$xmlOffer->addChild('picture', 'http://51.250.107.74/'.Image::thumb($s->product['image'], 1000, 1500));
			}
			$xmlOffer->addChild('vatRate', 'none');
			
			$param = $xmlOffer->addChild('param', $s->product['article']);
			$param->addAttribute('code', 'article');
			$param->addAttribute('name', 'Артикул');
			
			$param = $xmlOffer->addChild('param', $s->product['article']);
			$param->addAttribute('code', 'code');
			$param->addAttribute('name', 'Код');
			
			$param = $xmlOffer->addChild('param', $s['name']);
			$param->addAttribute('code', 'size');
			$param->addAttribute('name', 'Размер');
			
			if (isset($colors[$s->product['color_id']])) {
				$param = $xmlOffer->addChild('param', $colors[$s->product['color_id']]['name']);
				$param->addAttribute('code', 'color');
				$param->addAttribute('name', 'Цвет');
			}
		}
		
		return $xml;
	}
}
?>