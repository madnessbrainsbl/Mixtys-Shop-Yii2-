<?php
return [
		'slug' => 'manual',
		'slug_attr' => ['name'],
		'hidden' => true,
		'sortable' => 'drag',
		'langs' => [],
		'list' => [
			'image' => array('title'=>'', 'type'=>'image'),
			'name' => array('title'=>'Название', 'type'=>'text', 'sort'=>true),
			'article' => array('title'=>'Артикул', 'type'=>'text'),
			'stock' => array('title'=>'Остаток', 'type'=>'text'),
			'price' => array('title'=>'Стоимость', 'type'=>'text'),
		],
		'onpage' => 0,
		'fields' => [
			'images' => array('title'=>'Изображения', 'type'=>'images'),
			'name' => array('title'=>'Название', 'type'=>'text'),
			
			'article' => array('title'=>'Артикул', 'type'=>'text', 'grid'=>true),			
			'color_id' => array('title'=>'Цвет', 'type'=>'select', 'table'=>'colors', 'grid'=>true, 'grid_end'=>true, 'empty'=>true),
						
			'hidden' => array('title'=>'Показывать на сайте', 'type'=>'select', 'options' => [
				'0'=>'Да',
				'1'=>'Нет',
			]),
		],
];
?>