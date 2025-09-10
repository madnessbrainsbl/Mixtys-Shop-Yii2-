<?php
return [
		'slug' => 'manual',
		'slug_attr' => ['name'],
		'hidden' => false,
		'sortable' => false,
		'langs' => [],
		'list' => [
			'code' => array('title'=>'Код', 'type'=>'text', 'sort'=>true),
			'percent' => array('title'=>'Проценты', 'type'=>'text', 'append'=>'%'),
			'sum' => array('title'=>'Сумма', 'type'=>'text', 'append'=>'руб.'),
			'type' => array('title'=>'Тип', 'type'=>'select', 'options'=>[
				'0'=>'Многоразовый',
				'1'=>'Одноразовый',
			]),
			'used' => array('title'=>'Кол-во', 'type'=>'text'),
			'date_to' => array('title'=>'Действителен до', 'type'=>'date'),
			'active' => array('title'=>'Активность', 'type'=>'select', 'options'=>[
				'0'=>'Нет',
				'1'=>'Активен',
			]),
		],
		'onpage' => 0,
		'fields' => [
			'code' => array('title'=>'Код', 'type'=>'text'),
// 			'text' => array('title'=>'Текст в шапке', 'type'=>'textarea'),
			
			'percent' => array('title'=>'Проценты', 'type'=>'text', 'append'=>'%'),
			'sum' => array('title'=>'Сумма', 'type'=>'text', 'append'=>'руб.'),
			
			'type' => array('title'=>'Тип', 'type'=>'select', 'options'=>[
				'0'=>'Многоразовый',
				'1'=>'Одноразовый',
			]),
			'date_to' => array('title'=>'Действителен до', 'type'=>'date'),
			'active' => array('title'=>'Активность', 'type'=>'select', 'options'=>[
				'0'=>'Нет',
				'1'=>'Активен',
			]),
		],
];
?>