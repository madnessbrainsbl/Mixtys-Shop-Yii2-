<?php

use yii\bolt\models\Categories;
use yii\bolt\models\Products;
use yii\bolt\models\PvOrderOffer;

$offers = PvOrderOffer::find()->where(['order_id'=>$item['id']])->all();
foreach (Products::find()->all() as $p) {
	$products[$p['id']]=$p;
}
foreach (Categories::find()->all() as $p) {
	$categories[$p['id']]=$p;
}
?>
<br/>
<div class="panel">
	<h2>Заказ #<?=$item['id']?></h2>
	<div class="row">
		<div class="col">
			<table class="table">
				<tr>
					<td>Имя</td>
					<td><?=$item['name']?></td>
				</tr>
				<tr>
					<td>Фамилия</td>
					<td><?=$item['surname']?></td>
				</tr>
				<tr>
					<td>Телефон</td>
					<td><?=$item['phone']?></td>
				</tr>
				<tr>
					<td>E-mail</td>
					<td><?=$item['email']?></td>
				</tr>
				<tr>
					<td>Доставка</td>
					<td>
						<?=($item['delivery']==0)?'Самовывоз':''?>
					    <?=($item['delivery']<3 && $item['delivery']>0)?'Доставка клаб':''?>
					    <?=($item['delivery']==3)?'СДЭК':''?>
					    <?=($item['delivery']==4)?'UPS':''?>
					    <?if($item['delivery']==3 && $item['delivery_number']!=""){?>
					    <a href="https://cdek.ru/tracking?order_id=<?=$item['delivery_number']?>" target="_blank"><?=$item['delivery_number']?></a>
					    <?}?>
					</td>
				</tr>
				<tr>
					<td>Комментарий</td>
					<td><?=($item['comment'])?$item['comment']:''?></td>
				</tr>
				<tr>
					<td>Дата доставки</td>
					<td><?=($item['delivery_date'])?$item['delivery_date']:''?></td>
				</tr>
				<tr>
					<td>Время доставки</td>
					<td><?=($item['delivery_time'])?$item['delivery_time']:''?></td>
				</tr>
				<tr>
					<td>Оплата</td>
					<td><?=($item['payment']==0)?'При получении':'Online'?></td>
				</tr>
				<tr>
					<td>Ссылка на оплату</td>
					<td><?=($item['payment_number'])?'https://orders.cloudpayments.ru/d/'.$item['payment_number']:''?></td>
				</tr>
				<tr>
					<td>Оплачен</td>
					<td><?=($item['payed_at'])?$item['payed_at'].'<br/>#'.$item['payment_num']:'Нет'?></td>
				</tr>
				<tr>
					<td>Индекс</td>
					<td><?=$item['postcode']?></td>
				</tr>
				<tr>
					<td>Страна</td>
					<td><?=$item['country']?></td>
				</tr>
				<tr>
					<td>Регион</td>
					<td><?=$item['region']?></td>
				</tr>
				<tr>
					<td>Город</td>
					<td><?=$item['city']?></td>
				</tr>
				<tr>
					<td>Улица</td>
					<td><?=$item['street']?></td>
				</tr>
				<tr>
					<td>Дом</td>
					<td><?=$item['house']?></td>
				</tr>
				<tr>
					<td>Корпус/строенеи</td>
					<td><?=$item['building']?></td>
				</tr>
				<tr>
					<td>Кв./офис</td>
					<td><?=$item['flat']?></td>
				</tr>
		
			</table>	
		</div>
		<div class="col">
			<table class="table">
			<?foreach($offers as $o){?>
				<tr>
					<td><?=$products[$o['product_id']]['name']?> <?=$categories[$products[$o['product_id']]['category_id']]['name']?></td>
					<td><?=(int)$o['count']?></td>
					<td><?=$o['sum']?></td>
				</tr>
			<?}?>
			<?if ($item['delsum']>0){?>
				<tr>
					<td>Доставка</td>
					<td></td>
					<td><?=$item['delsum']?></td>
				</tr>
			<?}?>
			</table>
			<b>Сумма: <?=$item['sum']?></b>
		</div>
	</div>
</div>