<?php
namespace app\helpers;

use \Evgeek\Moysklad\Tools\Meta;
use \Evgeek\Moysklad\Formatters\ArrayFormat;
use \Evgeek\Moysklad\MoySklad as MoySkladClass;

use yii\bolt\models\Orders;
use yii\bolt\models\OrdersItems;

class MoySklad
{
	private $login = 'admin@onlitsen1';
	private $password = 'mIxpAS12aUG210812!';
	
	public function payed($id)
	{
		$ms = new MoySkladClass(['b3a1c1a69899471b43ebf80e6fae7fde2f0807b8']);
		$orderItem = Orders::findOne($id);
		$user = $orderItem->user;
		
		// $invoice = $ms->query()->entity()->method('paymentin')->byId('d51d0ba5-c17d-11ed-0a80-0f1400302dcc')->get();
		// echo "<pre>";
		// var_dump($invoice);
		// exit();
			
		if ($orderItem) {
			Meta::setFormat(new ArrayFormat());
			
			$items = OrdersItems::find()->where(['order_id' => $id])->all();
			
			foreach ($items as $item) {
				$brand = $item->product->brand['id'];
				$brands[$brand]['items'][] = $item;
			}
			
			$ms_ids = explode(",", $orderItem['ms_id']);
			$x = 1;
			
			foreach ($ms_ids as $mms) {
				$ms2 = explode(":", $mms); 
				$brand = $ms2[0];
				$ms_id = $ms2[1];
				
				if ($brand != "del") {
					$positions = [];	
					$total = 0;
					foreach ($brands[$brand]['items'] as $item) {
						$positions[] = [
							'quantity' => $item['quantity'],
							'price' => $item['price'] * 100,
							'assortment' => [
								'meta' => Meta::entity(['variant', $item->size['ms_id']], 'variant'),
							]
						];
						$total += $item['price'] * $item['quantity'];
					}
					
					// invoice	
					$invoice = [
						'agent' => ['meta' => Meta::counterparty($user->ms_id)],
						'organization' => ['meta' => Meta::organization('bf4822c7-fdb6-11eb-0a80-02b7001fe572')],
						'positions' => $positions,
						'customerOrder' => [
							'meta' => Meta::entity(['customerorder', $ms_id], 'customerorder'),
						],
						'state' => [
							'meta' => Meta::entity(['invoiceout/metadata/states', '25f8d566-807c-11ed-0a80-02760025811b'], 'state'),
						]
					];
					
					$invoice = $ms->query()->entity()->method('invoiceout')->create($invoice);
					
					$payment = [
						'agent' => ['meta' => Meta::counterparty($user->ms_id)],
						'organization' => ['meta' => Meta::organization('bf4822c7-fdb6-11eb-0a80-02b7001fe572')],
						'sum' => $total * 100,
						'operations' => [
							[
								'meta' => Meta::entity(['invoiceout', $invoice->id], 'invoiceout'),
							]
						],
					];
					
					$payment = $ms->query()->entity()->method('paymentin')->create($payment);
				} else {
					$positions = [];
					$positions[] = [
						'quantity' => 1,
						'price' => $orderItem['shipping_sum'] * 100,
						'assortment' => [
							'meta' => Meta::entity(['service', '97f7b67f-c05b-11ed-0a80-0beb001f970f'], 'service'),
						]
					];
					
					// invoice	
					$invoice = [
						'agent' => ['meta' => Meta::counterparty($user->ms_id)],
						'organization' => ['meta' => Meta::organization('bf4822c7-fdb6-11eb-0a80-02b7001fe572')],
						'positions' => $positions,
						'customerOrder' => [
							'meta' => Meta::entity(['customerorder', $ms_id], 'customerorder'),
						],
						'state' => [
							'meta' => Meta::entity(['invoiceout/metadata/states', '25f8d566-807c-11ed-0a80-02760025811b'], 'state'),
						]
					];
					
					$invoice = $ms->query()->entity()->method('invoiceout')->create($invoice);
					
					$payment = [
						'agent' => ['meta' => Meta::counterparty($user->ms_id)],
						'organization' => ['meta' => Meta::organization('bf4822c7-fdb6-11eb-0a80-02b7001fe572')],
						'sum' => $orderItem['shipping_sum'] * 100,
						'operations' => [
							[
								'meta' => Meta::entity(['invoiceout', $invoice->id], 'invoiceout'),
							]
						],
					];
					
					$payment = $ms->query()->entity()->method('paymentin')->create($payment);
				}
			}
		}
	}
	
	public function newOrder($id)
	{
		$ms = new MoySkladClass(['b3a1c1a69899471b43ebf80e6fae7fde2f0807b8']);
		$orderItem = Orders::findOne($id);
		$user = $orderItem->user;
		
		if ($user->ms_id) {
			$counterparty = $user->ms_id;
		} else {
			$counterparty = $ms->query()->entity()->method('counterparty')->filter('email', '=', $user['username'])->get();
			if (sizeof($counterparty->rows) > 0) {
				$counterparty = $counterparty->rows[0]->id;
			} else {
				$counterparty = $ms->query()->entity()->method('counterparty')->create([
					'name' => $user['name'].' '.$user['surname'],
					'legalFirstName' => $user['name'],
					'legalLastName' => $user['surname'],
					'email' => $user['username'],
					'phone' => $user['phone'],
					'companyType' => 'individual'
				]);
				$counterparty = $counterparty->id;
				$user->ms_id = $counterparty;
				$user->save();
			}
		}
			
		if (is_null($orderItem->ms_id)) {				
			Meta::setFormat(new ArrayFormat());
			
			$countries = $ms->query()->entity()->method('country')->filter('name', '=~', $orderItem['country'])->limit(1)->get();
			$country = false;
			if (sizeof($countries->rows) > 0) {
				$country = $countries->rows[0];
			}
			
			$regions = $ms->query()->entity()->method('region')->filter('name', '=~', $orderItem['region'])->limit(1)->get();
			$region = false;
			if (sizeof($regions->rows) > 0) {
				$region = $regions->rows[0];
			}
			
			$items = OrdersItems::find()->where(['order_id' => $id])->all();
			$brands = [];
			
			foreach ($items as $item) {
				$brand = $item->product->brand['id'];
				$brands[$brand]['items'][] = $item;
			}
			
			$ms_ids = [];
			$x = 1;
			
			foreach ($brands as $brand => $items) {
				$positions = [];
				foreach ($items['items'] as $item) {
					$positions[] = [
						'quantity' => (int)$item['quantity'],
						'price' => $item['price'] * 100,
						'assortment' => [
							'meta' => Meta::entity(['variant', $item->size['ms_id']], 'variant'),
						]
					];
				}
				
				$order = [
					'name' => 'test #'.$id.'_'.$x,
					'organization' => ['meta' => Meta::organization('bf4822c7-fdb6-11eb-0a80-02b7001fe572')],
					'agent' => ['meta' => Meta::counterparty($counterparty)],
					'positions' => $positions,
					'description' => $orderItem->comment,
					'shipmentAddressFull' => [
						'country' => [
							'meta' => $country->meta
						],
						'region' => [
							'meta' => $region->meta
						],
						'city' => $orderItem->city,
						'street' => $orderItem->street,
						'house' => $orderItem->house.' '.$orderItem->block,
						'apartment' => $orderItem->flat,
					],
				];
				
				$order = $ms->query()->entity()->customerorder()->create($order);
				$ms_ids[] = $brand.":".$order->id;
				$x++;
			}

			if ($orderItem['shipping_sum'] > 0){
				$positions = [];
				$positions[] = [
					'quantity' => 1,
					'price' => $orderItem['shipping_sum'] * 100,
					'assortment' => [
						'meta' => Meta::entity(['service', '97f7b67f-c05b-11ed-0a80-0beb001f970f'], 'service'),
					]
				];
				
				$order = [
					'name' => 'test #'.$id.'_'.$x,
					'organization' => ['meta' => Meta::organization('bf4822c7-fdb6-11eb-0a80-02b7001fe572')],
					'agent' => ['meta' => Meta::counterparty($counterparty)],
					'positions' => $positions,
					'description' => $orderItem->comment,
					'shipmentAddressFull' => [
						'country' => [
							'meta' => $country->meta
						],
						'region' => [
							'meta' => $region->meta
						],
						'city' => $orderItem->city,
						'street' => $orderItem->street,
						'house' => $orderItem->house.' '.$orderItem->block,
						'apartment' => $orderItem->flat,
					],
				];
				
				$order = $ms->query()->entity()->customerorder()->create($order);
				$ms_ids[] = 'del:'.$order->id;
			}
			
			$orderItem->ms_id = implode(',', $ms_ids);
			$orderItem->save();
		}
	}
}