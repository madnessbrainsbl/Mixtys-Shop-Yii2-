<?php
	
return [
		'module' => "contacts",
		'langs' => [],
		'blocks' => [
				[
						'title' => 'Доступ в админку',
						'fields' => [
							'root_password' => array('title'=>'Изменить пароль root', 'type'=>'text'),
						],
				],

				[
						'title' => 'Доставка',
						'fields' => [
							'delivery_start_sum' => array('title'=>'Стоимость доставки одного бренда', 'type'=>'text'),
							'delivery_sum' => array('title'=>'Стоимость доставки одного бренда', 'type'=>'text'),
							'delivery_discount_total' => array('title'=>'Сумма товаров доставки со скидкой', 'type'=>'text'),
							'delivery_discount_sum' => array('title'=>'Стоимость скидки доставки', 'type'=>'text'),
							'delivery_total_free' => array('title'=>'Сумма бесплатной доставки', 'type'=>'text'),
						],
				],

		]
];

?>