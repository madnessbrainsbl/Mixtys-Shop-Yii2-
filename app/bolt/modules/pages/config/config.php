<?php

/*
Example

- hidden Boolean
	View / hidden checker

- fields Array

*/

return [
		'slug' => 'manual',
		'slug_attr' => ['id', 'name'],
		'hidden' => true,
		'sortable' => false,
/*
		'langs' => [
			'recognition_ru' => 'Русская версия',
			'recognition_en' => 'Английская версия'
		],
*/
		'list' => [
			'name' => array('title'=>'Заголовок', 'type'=>'text', 'sort'=>true),
		],
		'onpage' => 0,
		'fields' => [
			'name' => array('title'=>'Заголовок', 'type'=>'text'),
			'slug' => array('title'=>'URL', 'type'=>'slug'),
			'page_class' => array('title'=>'Class для страницы', 'type'=>'text'),
			array('type'=>'title','title'=>'SEO настройки'),
			'unique_title' => array('title'=>'Уникальный заголовок', 'type'=>'text'),
			'meta_keywords' => array('title'=>'Meta Keywords', 'type'=>'text'),
			'meta_description' => array('title'=>'Meta Description', 'type'=>'text'),
			'blocks' => array('title'=>'Контент', 'type'=>'blocks', 'table'=>'pages_blocks', 'button'=>'Добавить блок', 'blocks'=> [
				'text' => array('title'=>'Текстовый блок', 'icon'=>'copy', 'fields'=>[
					'text' => array('title'=>'Текст', 'type'=>'redactor'),
				]),
				'faq' => array('title'=>'FAQ', 'icon'=>'copy', 'fields'=>[
					'name' => array('title'=>'Название', 'type'=>'text'),
					'list' => array('title'=>'Страницы', 'type'=>'blocks', 'fields' => [
						'name' => array('title'=>'Название', 'type'=>'text'),
						'text' => array('title'=>'Текст', 'type'=>'redactor'),
					]),
				]),
			])
		],
];

?>