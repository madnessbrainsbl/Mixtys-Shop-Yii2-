<?php
return [
		'slug' => 'manual',
		'slug_attr' => ['name'],
		'hidden' => true,
		'sortable' => 'manual',
		'langs' => [],
		'list' => [
			'name' => array('title'=>'Вопрос', 'type'=>'text', 'sort'=>true),
		],
		'onpage' => 0,
		'fields' => [
			'name' => array('title'=>'Вопрос', 'type'=>'text'),
			'slug' => array('title'=>'URL', 'type'=>'text'),
		],
];
?>