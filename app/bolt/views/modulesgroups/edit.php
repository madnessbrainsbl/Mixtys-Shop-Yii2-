<?php
$this->title = Yii::t('bolt', 'Edit');
?>
<div class="section">
<?= $this->render('_menu') ?>
<?= $this->render('_form', ['model' => $model]) ?>
</div>