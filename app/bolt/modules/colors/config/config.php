<?php
return [
		'slug' => 'manual',
		'slug_attr' => ['name'],
		'hidden' => true,
		'sortable' => 'manual',
		'langs' => [],
		'list' => [
			'name' => array('title'=>'Название', 'type'=>'text', 'sort'=>true),
		],
		'onpage' => 0,
		'fields' => [
			'name' => array('title'=>'Название RU', 'type'=>'text'),
			'color' => array('title'=>'Цвет', 'type'=>'text'),
		],
];
?>