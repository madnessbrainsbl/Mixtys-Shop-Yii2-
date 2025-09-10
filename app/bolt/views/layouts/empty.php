<?php

use yii\helpers\Html;

$asset = \yii\bolt\assets\EmptyAsset::register($this);
?>
<?php $this->beginPage() ?>
<html lang="<?= Yii::$app->language ?>">
    <head>
        <meta charset="<?= Yii::$app->charset ?>"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<meta content="telephone=no" name="format-detection" />
        <?= Html::csrfMetaTags() ?>
        <title><?= Yii::t('bolt', 'Control Panel') ?> - <?= Html::encode($this->title) ?></title>
<!--         <link href='http://fonts.googleapis.com/css?family=Open+Sans:400,300,600,700&subset=latin,cyrillic' rel='stylesheet' type='text/css'> -->
        <link rel="shortcut icon" href="<?= $asset->baseUrl ?>/favicon.ico" type="image/x-icon">
        <link rel="icon" href="<?= $asset->baseUrl ?>/favicon.ico" type="image/x-icon">
        <link href="//use.fontawesome.com/releases/v5.0.3/css/all.css" rel="stylesheet" />
        <?php $this->head() ?>
    </head>
    <body>
<?php $this->beginBody() ?>
<?= $content ?>
<?php $this->endBody() ?>
    </body>
</html>
<?php $this->endPage() ?>