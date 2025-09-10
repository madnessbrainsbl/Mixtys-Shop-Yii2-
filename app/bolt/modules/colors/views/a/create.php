<?php
$module = $this->context->module->id;
$this->title = Yii::t('bolt/'.$module, 'Create entry');
?>
<div class="section">
	<?= $this->render('_menu') ?>
	<?= $this->render('_form', ['model' => $model, 'config'=>$config]) ?>
</div>