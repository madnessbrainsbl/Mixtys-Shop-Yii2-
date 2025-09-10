<?php
$module = $this->context->module->id;
$this->title = Yii::t('bolt/'.$module, 'Импорт новых товаров');
?>
<div class="section">
	<?= $this->render('_menu') ?>

	<? if (sizeof($action) > 0): ?>
	<? foreach ($action as $a): ?>
		<div class="alert alert-success"><?=$a?></div>
	<? endforeach; ?>
	<? endif; ?>
	
	<? if (sizeof($errors) > 0): ?>
	<? foreach ($errors as $a): ?>
		<div class="alert alert-danger"><?=$a?></div>
	<? endforeach; ?>
	<? endif; ?>
	
	<form method="post" action="" enctype="multipart/form-data">
		<div class="panel">
			<div class="form-group field-products-image">
				<label class="control-label" for="fileLabel">CSV файл</label>
				<div class="custom-file size6">
					<input type="file" id="fileLabel" class="custom-file-input" name="file">
					<label class="custom-file-label" for="customFile">Choose file</label>
				</div>
			</div>
		</div>
		<div class="btn-group">
			<button type="submit" class="btn btn-primary">Сохранить</button>
			<button type="submit" class="btn btn-success" name="apply">Применить</button>
		</div>
	</form>
</div>