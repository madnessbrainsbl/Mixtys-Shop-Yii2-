<?php

use yii\bolt\helpers\Image;
use yii\helpers\StringHelper;
use yii\helpers\Url;

$module = $this->context->module->id;
$this->title = Yii::t('bolt/'.$module, $this->context->module->module->activeModules[$module]->title);

//Yii::$app->formatter->locale = 'ru-RU';
?>
<div class="section">
	<div class="row">
		<div class="col">
			<?= $this->render('_menu') ?>
		</div>
		
	</div>
	
	<div class="row">
		<div class="col">
			<form method="get" action="">
				<table class="table">
					<tr>
						<td>
							<div class="form-group field-products-name">
								<label class="control-label" for="products-name">Поиск</label>
								<div class="input-group">
									<input type="text" class="form-control size12" name="search" value="<?=(isset($_GET['search'])?$_GET['search']:'')?>">
								</div>
							</div>
						</td>
						<td style="vertical-align: top;padding-top:2.3rem;width:50px;">
							<button type="submit" class="btn btn-primary">Искать</button>
						</td>
					</tr>
				</table>
			</form>
		</div>
	</div>
	
	<?php if($data->count > 0) : ?>
	<div class="panel panel-table">
	    <table class="table table-hover sortable" data-url="/admin/<?=$module?>/a/sorting">
	        <thead>
	            <tr>
	                <?php if(IS_ROOT) : ?>
	                    <th width="30">#</th>
	                <?php endif; ?>
				<?php foreach($config['list'] as $f=>$field) : ?>
				<?php if ($f != 'brand_id' && $f != 'color_id'): ?>
	                <th><!-- <?=$sort->link('answer')?> --><?= Yii::t('bolt/'.$module, $field['title'])?></th>
	            <?php endif; ?>
	            <?php endforeach;?>
	            <?php if(isset($config['hidden']) && $config['hidden']):?>
	                <th></th>
	            <?php endif;?>
	            <?php if(isset($config['sortable']) && $config['sortable']):?>
	                <th></th>
	            <?php endif;?>
	                <th></th>
	            </tr>
	        </thead>
	        <tbody>
	    <?php foreach($data->models as $item) : ?>
	            <tr data-id="<?= $item->primaryKey ?>">
	                <?php if(IS_ROOT) : ?>
	                    <td width="30"><?= $item->primaryKey ?></td>
	                <?php endif; ?>
	            <?php foreach($config['list'] as $f=>$field) : ?>
	            	<?php if($field['type']=="text"):?>
	            	<? if ($f == "name"): ?>
	            		<td>
	            			<?=$item->name?>
	            		</td>
	            	<? else: ?>
		                <td><?= StringHelper::truncate(strip_tags($item->$f), 128) ?></td>
		            <? endif; ?>
	              <?php endif;?>
				  <?php if($field['type']=="date"):?>
		                <td><?=Yii::$app->formatter->asDate($item->$f)?></td>
	              <?php endif;?>
	              
				  <?php if($field['type']=="datetime"):?>
		                <td><?=Yii::$app->formatter->asDateTime($item->$f)?></td>
	              <?php endif;?>
	              <?php if($field['type']=="select" && ($f != 'brand_id' && $f != 'color_id')):?>
		                <td><?=(isset($field['options'][$item->$f]))?$field['options'][$item->$f]:''?></td>
	              <?php endif;?>
                <?php if($field['type']=="image"):?>
                	<td><img src="<?php echo Image::thumb($item->$f, 100)?>" style="height:100px;" /></td>
                <?php endif;?>
	            <?php endforeach; ?>
	            <?php if(isset($config['hidden']) && $config['hidden']):?>
	                <td class="status vtop" width="30">
	                <?if($item->hidden == 0):?>
	                	<a href="<?=Url::to(['/admin/'.$module.'/a/off', 'id'=>$item->primaryKey])?>" class="off"><i class="fa fa-eye"></i></a>
	                <?else:?>
	                	<a href="<?=Url::to(['/admin/'.$module.'/a/on', 'id'=>$item->primaryKey])?>" class="off"><i class="fa fa-eye-slash"></i></a>
	                <?endif;?>
	                </td>
	            <?php endif;?>
	            <?php if(isset($config['sortable']) && $config['sortable']):?>
					<?php if(isset($config['sortable']) && $config['sortable']=="drag"):?>
					<td width="30">
						<a href="#" class="btn btn-round btn-light handle"><span class="fa fa-arrows-alt"></span></a>
					<?php else:?>
					<td width="100">
		                <a href="<?= Url::to(['/admin/'.$module.'/a/down', 'id' => $item->primaryKey]) ?>" class="btn btn-round btn-light move-up" title="<?= Yii::t('bolt', 'Move up') ?>"><span class="fa fa-arrow-up"></span></a>
	                    <a href="<?= Url::to(['/admin/'.$module.'/a/up', 'id' => $item->primaryKey]) ?>" class="btn btn-round btn-light move-down" title="<?= Yii::t('bolt', 'Move down') ?>"><span class="fa fa-arrow-down"></span></a>
					<?php endif;?>
	                </td>
	            <?endif;?>
	                <td width="100" class="text-right">
	                    <a class="btn btn-round btn-warning" href="<?=Url::to(['/admin/'.$module.'/a/edit', 'id'=>$item->primaryKey])?>"> <i class="fa fa-pencil-alt"></i></a>
	                    <a href="<?= Url::to(['/admin/'.$module.'/a/delete', 'id' => $item->primaryKey]) ?>" class="btn btn-round btn-danger confirm-delete" title="<?= Yii::t('bolt', 'Delete item') ?>"><span class="fa fa-times"></span></a>
	                </td>
	            </tr>
	    <?php endforeach; ?>
	        </tbody>
	    </table>
	</div>
	    <?= yii\widgets\LinkPager::widget([
	        'pagination' => $data->pagination
	    ]) ?>
	<?php else : ?>
	    <p><?= Yii::t('bolt', 'No records found') ?></p>
	<?php endif; ?>
</div>