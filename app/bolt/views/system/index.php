<?php

use yii\bolt\models\Setting;
use yii\helpers\Url;

$this->title = Yii::t('bolt', 'System');
?>

<div class="section">

<!--
<h4><?= Yii::t('bolt', 'Current version') ?>: <b><?= Setting::get('bolt_version') ?></b>
    <?php if(\yii\bolt\AdminModule::VERSION > floatval(Setting::get('bolt_version'))) : ?>
        <a href="<?= Url::to(['/admin/system/update']) ?>" class="btn btn-success"><?= Yii::t('bolt', 'Update') ?></a>
    <?php endif; ?>
</h4>
-->

<p>
    <a href="<?= Url::to(['/admin/system/flush-cache']) ?>" class="btn btn-primary"><i class="fa fa-bolt"></i> <?= Yii::t('bolt', 'Flush cache') ?></a>
    <a href="<?= Url::to(['/admin/system/clear-assets']) ?>" class="btn btn-default"><i class="fa fa-trash"></i> <?= Yii::t('bolt', 'Clear assets') ?></a>
</p>
</div>