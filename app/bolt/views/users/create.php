<?php
$this->title = Yii::t('bolt', 'Создать пользователя');
?>
<div class="section">
<?= $this->render('_menu') ?>
<?= $this->render('_form', ['model' => $model]) ?>
</div>