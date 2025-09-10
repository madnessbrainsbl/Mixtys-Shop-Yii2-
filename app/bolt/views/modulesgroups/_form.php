<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

?>
<?php $form = ActiveForm::begin([
	'enableAjaxValidation' => true,'errorCssClass' => 'invalid',
    'successCssClass' => 'valid'
]);?>
<div class="panel">
<?= $form->field($model, 'name')->textInput() ?>
<?= $form->field($model, 'icon')->textInput() ?>
</div>
<?= Html::submitButton(Yii::t('bolt', 'Save'), ['class' => 'btn btn-primary']) ?>
<?php ActiveForm::end(); ?>