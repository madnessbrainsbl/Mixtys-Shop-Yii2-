<?php
return [
		'hidden' => false,
		'sortable' => false,
		'langs' => [],
		'list' => [
			'text' => array('title'=>'Сообщение', 'type'=>'text', 'sort'=>true),
			'id_project' => array('title'=>'Проект', 'type'=>'select', 'table'=>'projects'),
			'id_news' => array('title'=>'Новость', 'type'=>'select', 'table'=>'news'),
			'id_user' => array('title'=>'Пользователь', 'type'=>'select', 'table'=>'users'),
			'date' => array('title'=>'Дата', 'type'=>'date'),
		],
		'onpage' => 0,
		'fields' => [
			'name' => array('title'=>'Имя', 'type'=>'text'),
			'phone' => array('title'=>'Телефон', 'type'=>'text'),
			'email' => array('title'=>'E-mail', 'type'=>'text'),
			'text' => array('title'=>'Ответ', 'type'=>'textarea'),
		],
];
?>