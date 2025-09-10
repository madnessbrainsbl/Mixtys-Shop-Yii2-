<?php
$this->title = Yii::t('bolt', 'Create admin');
?>
<div class="section">
<?= $this->render('_menu') ?>
<?= $this->render('_form', ['model' => $model]) ?>
</div>