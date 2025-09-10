<?php
$basePath = dirname(__DIR__);
$webroot = dirname($basePath);

return [
    'id' => 'app-console',
    'basePath' => $basePath,
    'vendorPath' => $webroot . '/vendor',
    'bootstrap' => ['log'],
    'controllerNamespace' => 'app\\commands',
    'components' => [
        'cache' => [
            'class' => 'yii\\caching\\FileCache',
        ],
        'db' => [
            'class' => 'yii\\db\\Connection',
            'dsn' => 'mysql:host=localhost;dbname={{DB_NAME}}',
            'username' => '{{DB_USER}}',
            'password' => '{{DB_PASSWORD}}',
            'charset' => 'utf8',
        ],
    ],
    'params' => [
        'moysklad' => '{{MOYSKLAD_TOKEN}}',
    ],
];

