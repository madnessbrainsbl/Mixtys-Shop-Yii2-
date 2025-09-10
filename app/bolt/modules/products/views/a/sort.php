<?php

use yii\bolt\helpers\Image;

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
		
	<?php if($data->count > 0) : ?>
	<div class="panel panel-table">
	    <table class="table sortable" data-url="/admin/<?=$module?>/a/sorting">
	        <tbody>
	    <?php foreach($data->models as $item) : ?>
	            <tr data-id="<?= $item->primaryKey ?>">
	            <?php foreach($config['list'] as $f=>$field) : ?>

                <?php if($field['type']=="image"):?>
                	<td><img src="<?php echo Image::thumb($item->$f, 400)?>" style="width:400px;" class="handle" /></td>
                <?php endif;?>
	            <?php endforeach; ?>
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

<style>
	.table tbody{display: flex;flex-wrap: wrap;}
	.table tbody tr{flex:0 0 calc(100% / 4);display: block;}
	.table tbody td{width: 100%;display: block;}
	.table tbody td img{max-width: 100% !important;}
</style>