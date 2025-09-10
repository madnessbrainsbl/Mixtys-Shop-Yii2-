<?php
return [
		'slug' => 'auto',
		'slug_attr' => ['name'],
		'hidden' => true,
		'sortable' => 'manual',
		'langs' => [],
		'list' => [
			'name' => array('title'=>'Название', 'type'=>'text', 'sort'=>true),
		],
		'onpage' => 0,
		'fields' => [
			'name' => array('title'=>'Название', 'type'=>'text'),
			'slug' => array('title'=>'URL', 'type'=>'slug'),
			'image' => array('title'=>'Изображение', 'type'=>'image'),
			'gender' => array('title'=>'Пол', 'type'=>'select', 'options' => [
				'0'=>'Унисекс',
				'1'=>'Мужской',
				'2'=>'Женский',
			]),
			'items' => array('title'=>'Товары', 'type'=>'checkbox', 'table' => 'lookbook_items', 'field' => 'id_product', 'options_table'=>'products'),
			'hidden' => array('title'=>'Показывать на сайте', 'type'=>'select', 'options' => [
				'0'=>'Да',
				'1'=>'Нет',
			]),
		],
];
?>