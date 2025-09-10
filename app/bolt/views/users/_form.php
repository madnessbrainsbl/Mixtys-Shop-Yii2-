<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

?>
<?php $form = ActiveForm::begin([
	'enableAjaxValidation' => true,'errorCssClass' => 'invalid',
    'successCssClass' => 'valid'
]);?>
<div class="panel">
<?= $form->field($model, 'username')->textInput()->label('E-mail') ?>
<?= $form->field($model, 'name')->textInput()->label('Имя') ?>
<?= $form->field($model, 'phone')->textInput()->label('Телефон') ?>
<?= $form->field($model, 'password')->passwordInput(['value' => ''])->label('Изменить пароль') ?>
</div>
<?= Html::submitButton(Yii::t('bolt', 'Save'), ['class' => 'btn btn-primary']) ?>
<?php ActiveForm::end(); ?>