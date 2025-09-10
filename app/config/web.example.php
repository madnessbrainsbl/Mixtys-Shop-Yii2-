<?php
$basePath = dirname(__DIR__);
$webroot = dirname($basePath);

$params = [
    'moysklad.token' => '{{MOYSKLAD_TOKEN}}',
    'moysklad.checkKey' => '{{MOYSKLAD_CHECK_KEY}}',
];

$config = [
    'id' => 'app',
    'basePath' => $basePath,
    'bootstrap' => ['log', 'assetsAutoCompress'],
    'sourceLanguage' => 'ru',
    'language' => 'ru',
    'vendorPath' => $webroot . '/vendor',
    'components' => [
        'db' => [
            'class' => 'yii\\db\\Connection',
            'dsn' => 'mysql:host=localhost;dbname={{DB_NAME}}',
            'username' => '{{DB_USER}}',
            'password' => '{{DB_PASSWORD}}',
            'charset' => 'utf8',
        ],
        'moysklad' => [
            'class' => \\yii\\httpclient\\Client::class,
            'baseUrl' => 'https://api.moysklad.ru/api/remap/1.3',
            'requestConfig' => [
                'format' => \\yii\\httpclient\\Client::FORMAT_JSON,
                'headers' => [
                    'Authorization' => 'Bearer {{MOYSKLAD_TOKEN}}',
                    'Accept' => 'application/json;charset=utf-8',
                    'Accept-Encoding' => 'gzip',
                    'User-Agent' => 'Yii2Shop/1.0',
                ],
            ],
        ],
        'assetsAutoCompress' => [
            'class' => '\\skeeks\\yii2\\assetsAuto\\AssetsAutoCompressComponent',
            'enabled' => false,
            'cssCompress' => true,
            'cssFileCompile' => true,
            'jsCompress' => true,
            'jsFileCompile' => false,
        ],
        'request' => [
            'cookieValidationKey' => '{{COOKIE_VALIDATION_KEY}}',
            'enableCsrfValidation' => true,
        ],
        'mailer' => [
            'class' => 'yii\\swiftmailer\\Mailer',
            'useFileTransport' => true,
            'transport' => [
                'class' => 'Swift_SmtpTransport',
                'host' => '{{SMTP_HOST}}',
                'username' => '{{SMTP_USER}}',
                'password' => '{{SMTP_PASSWORD}}',
                'port' => '{{SMTP_PORT}}',
                'encryption' => '{{SMTP_ENCRYPTION}}',
            ],
        ],
    ],
    'params' => $params,
];

return $config;

