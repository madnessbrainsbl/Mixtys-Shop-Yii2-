<?php

use yii\bolt\assets\AdminAsset;
use yii\helpers\Html;
use yii\helpers\Url;

$asset = AdminAsset::register($this);
$moduleName = $this->context->module->id;
?>
<?php $this->beginPage() ?>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<meta content="telephone=no" name="format-detection" />
    <?= Html::csrfMetaTags() ?>
    <title><?= Yii::t('bolt', 'Control Panel') ?> - <?= Html::encode($this->title) ?></title>
<!--     <link href='http://fonts.googleapis.com/css?family=Open+Sans:400,300,600,700&subset=latin,cyrillic' rel='stylesheet' type='text/css'> -->
    <link rel="shortcut icon" href="<?= $asset->baseUrl ?>/favicon.ico" type="image/x-icon">
    <link rel="icon" href="<?= $asset->baseUrl ?>/favicon.ico" type="image/x-icon">
    <script type="text/javascript" src="//code.jquery.com/jquery-3.2.1.min.js"></script>
    <?php $this->head() ?>
    <link href="/app/bolt/media/css/admin.min.css" rel="stylesheet" />
    <script type="text/javascript" src="/app/bolt/media/js/library.js?<?=rand(1111,9999)?>"></script>
    <script type="text/javascript" src="/app/bolt/media/js/admin.js?<?=rand(1111,9999)?>"></script>
</head>
<body>
<?php $this->beginBody() ?>
<div class="header b-b">
    <div class="container-fluid">
        <div class="row">
            <div class="col-3 menu">
<!--                 <a href="#"> <i class="fas fa-bars"></i></a> -->
            </div>
            <div class="col-6 text-center">
                <div class="logotype"><i class="far fa-bolt"></i>
                </div>
            </div>
            <div class="col-3 text-right">
	            <ul class="nav justify-content-end">
		            <li class="nav-item">
						<a href="<?= Url::to(['/']) ?>" class="nav-link"><i class="fas fa-home"></i> <?= Yii::t('bolt', 'Open site') ?></a>
		            </li>
		            <li class="nav-item">
						<a href="<?= Url::to(['/admin/sign/out']) ?>" class="nav-link"><i class="fas fa-external-link-alt"></i> <span><?= Yii::t('bolt', 'Logout') ?></span></a>
		            </li>
	            </ul>
            </div>
        </div>
    </div>
</div>
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-3 b-r left-col">
                <div class="section">
	            <?php
	            $modules=[];
	            foreach(Yii::$app->getModule('admin')->activeModules as $module){
		            $m=array();
		            $m['name']=$module->name;
		            $m['icon']=$module->icon;
		            $m['title']=$module->title;
		            $m['group_id']=$module->group_id;
		            if($moduleName==$module->name) $m['active']=true;
		            
		            if($module->hidden==0){
			            if($module->group_id>0){
				        		$modules[$module->group_id]['items'][$module->name]=$m;
				        		if(isset($m['active']) && $m['active']) $modules[$module->group_id]['active']=true;
				        	}else{
					        	$modules[$module->name]=$m;
				        	}
			        	}
		        	}
		            
		        	foreach(Yii::$app->getModule('admin')->activeModulesGroups as $group){
			        	$modules[$group->id]['icon']=$group->icon;
			        	$modules[$group->id]['name']=$group->name;
		        	}
		        	
	            ?> 
	                
	                <ul class="nav flex-column">
	            <?php foreach($modules as $module) : ?>
	            <?php if(isset($module['items']) && sizeof($module['items'])>0) : ?>
	            		<li class="nav-item">
	            			<a class="nav-link<?=(isset($module['active']) && $module['active'])?' active':''?>" href="#"> <i class="fas fa-<?=(isset($module['icon']))?$module['icon']:''?>"></i><?= Yii::t('bolt', @$module['name'])?><i class="handle fa fa-angle-down"></i></a>
	            			<ul>
		        			<?php foreach($module['items'] as $submodule) : ?>
		        				<li class="nav-item">
			            			<a class="nav-link<?=(isset($submodule['active']) && $submodule['active'])?' active':''?>" href="<?=Url::to(["/admin/".$submodule['name']."/"])?>"><?= Yii::t('bolt', $submodule['title'])?></a>
			            		</li>
							<?php endforeach; ?>
	            			</ul>
	            		</li>
	            <?php else: ?>
	            	<?if(isset($module['title'])):?>
	            		<li class="nav-item">
	            			<a class="nav-link<?=(isset($module['active']) && $module['active'])?' active':''?>" href="<?=Url::to(["/admin/".$module['name']."/"])?>"> <i class="fas fa-<?=$module['icon']?>"></i><?= Yii::t('bolt', $module['title'])?></a>
	            		</li>
	            	<?endif;?>
	            <?php endif; ?>
	            <?php endforeach; ?>

                        <li class="nav-item">
                            <a class="nav-link" href="#"> <i class="fas fa-list"></i><i class="handle fa fa-angle-down"></i> Загрузки</a>
                            <ul>
                                <li class="nav-item">
                                    <a class="nav-link" href="<?=Url::to(["/admin/uploads"])?>">Поставка товаров</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="<?=Url::to(["/admin/price-change"])?>">Изменение цен</a>
                                </li>
                            </ul>
                        </li>

                    </ul>

					<hr/>
                    
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link<?=($moduleName=='admin'&&$this->context->id=='settings')?' active':''?>" href="<?= Url::to(['/admin/settings']) ?>"> <i class="fas fa-cogs"></i><?= Yii::t('bolt', 'Settings') ?></a>
                        </li>
                    <?php if(IS_ROOT) : ?>
                    	<li class="nav-item">
                            <a class="nav-link<?=($moduleName=='admin'&&$this->context->id=='users')?' active':''?>" href="<?= Url::to(['/admin/users']) ?>"> <i class="fas fa-user"></i><?= Yii::t('bolt', 'Пользователи') ?></a>
                        </li>
                        <li class="nav-item">
                        	<a class="nav-link<?=($moduleName=='admin'&&($this->context->id=='modules' || $this->context->id=='modulesgroups'))?' active':''?>" href="#"> <i class="fas fa-cube"></i><?= Yii::t('bolt', 'Modules') ?><i class="handle fa fa-angle-down"></i></a>
                        	<ul>
		                        <li class="nav-item">
		                            <a class="nav-link<?=($moduleName=='admin'&&$this->context->id=='modules')?' active':''?>" href="<?= Url::to(['/admin/modules']) ?>"><?= Yii::t('bolt', 'Modules list') ?></a>
		                        </li>
		                        <li class="nav-item">
		                            <a class="nav-link<?=($moduleName=='admin'&&$this->context->id=='modulesgroups')?' active':''?>" href="<?= Url::to(['/admin/modulesgroups']) ?>"><?= Yii::t('bolt', 'Modules Groups') ?></a>
		                        </li>
                        	</ul>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link<?=($moduleName=='admin'&&$this->context->id=='system')?' active':''?>" href="<?= Url::to(['/admin/system']) ?>"> <i class="fas fa-server"></i><?= Yii::t('bolt', 'System') ?></a>
                        </li>
                    <?php endif; ?>
                    </ul>
                </div>
            </div>
            <div class="col-9 right-col">
                <div class="section b-b">
                    <h1> <!-- <i class="fas fa-th"></i> --><?=Yii::t('bolt', $this->title)?></h1>
                </div>
                
                <?php foreach(Yii::$app->session->getAllFlashes() as $key => $message) : ?>
                <div class="section">
                    <div class="alert alert-<?= $key ?>"><?= $message ?></div>
                </div>
                <?php endforeach; ?>
                <?= $content ?>
            </div>
        </div>
    </div>
</div>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
