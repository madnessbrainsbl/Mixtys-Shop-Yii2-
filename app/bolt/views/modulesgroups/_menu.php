<?php

use yii\helpers\Url;

$action = $this->context->action->id;
?>
<ul class="nav nav-pills">
   	<li class="nav-item">
        <a href="<?= $this->context->getReturnUrl(['/admin/modulesgroups']) ?>" class="nav-link<?=($action==='index')?' active':''?>"><?= Yii::t('bolt', 'List') ?></a>
   	</li>
    <li class="nav-item">
    	<a href="<?= Url::to(['/admin/modulesgroups/create']) ?>" class="nav-link"><?= Yii::t('bolt', 'Create')?></a>
    </li>
</ul>
<br/>
