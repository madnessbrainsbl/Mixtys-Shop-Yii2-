<?php

return [
    'modules' => [
        'admin' => [
            'class' => 'yii\bolt\AdminModule',
        ],
        'dynamikjs' => [
            'class' => 'dastanaron\dropzone\DynamicJSModule'
        ],
    ],
    'components' => [
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                'uploads' => 'uploads/index',
                'uploads/upload-template' => 'uploads/upload-template',
                'uploads/upload-file' => 'uploads/upload-file',

				'admin/<controller:\w+>/<action:[\w-]+>/<id:\d+>' => 'admin/<controller>/<action>',
				'admin/<module:\w+>/<controller:\w+>/<action:[\w-]+>/<id:\d+>' => 'admin/<module>/<controller>/<action>',

				'admin/<module:\w+>/<itemid:\d+>/<controller:\w+>/<action:[\w-]+>' => 'admin/<module>/<controller>/<action>',
				'admin/<module:\w+>/<item:\d+>/<controller:\w+>/<action:[\w-]+>/<id:\d+>' => 'admin/<module>/<controller>/<action>',
				'admin/<controller:\w+>/<action:[\w-]+>/<id:\d+>' => 'admin/<controller>/<action>',
                	'admin/<module:\w+>/<controller:\w+>/<action:[\w-]+>/<id:\d+>' => 'admin/<module>/<controller>/<action>'

            ],
         ],
/*
        'user' => [
            'identityClass' => 'yii\bolt\models\Admin',
            'enableAutoLogin' => true,
            'authTimeout' => 86400,
        ],
*/
        'i18n' => [
            'translations' => [
                'bolt' => [
                    'class' => 'yii\i18n\PhpMessageSource',
                    'sourceLanguage' => 'en-US',
                    'basePath' => '@bolt/messages',
                    'fileMap' => [
                        'bolt' => 'admin.php',
                    ]
                ]
            ],
        ],
        'formatter' => [
            'sizeFormatBase' => 1000
        ],
    ],
    'bootstrap' => ['admin']
];