<?php

use yii\helpers\Url;

$action = $this->context->action->id;
$module = $this->context->module->id;
?>
<!--
<ul class="nav nav-pills">
    <li class="nav-item">
        <a href="<?= $this->context->getReturnUrl(['/admin/'.$module]) ?>" class="nav-link<?=($action==='index')?' active':''?>"><i class="fa fa-list"></i> <?= Yii::t('bolt', 'List') ?></a>
    </li>
    <li class="nav-item">
	    <a href="<?= Url::to(['/admin/'.$module.'/a/create']) ?>" class="nav-link<?=($action==='create')?' active':''?>"><i class="fa fa-plus"></i> <?= Yii::t('bolt/'.$module, 'Create entry') ?></a>
	</li>
</ul>
<br/>
-->
