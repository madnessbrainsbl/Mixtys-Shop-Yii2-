<?php
$this->title = Yii::t('bolt', 'Создать изобретателя');
?>
<div class="section">
<?= $this->render('_menu') ?>
<?= $this->render('_form', ['model' => $model]) ?>
</div>