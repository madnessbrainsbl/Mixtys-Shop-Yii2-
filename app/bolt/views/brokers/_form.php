<?php

use yii\bolt\models\Spheres;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

?>
<?php $form = ActiveForm::begin([
	'enableAjaxValidation' => false,
	'errorCssClass' => 'invalid',
    'successCssClass' => 'valid'
]);?>
<div class="panel">
<?= $form->field($model, 'username')->textInput()->label('E-mail') ?>
<?= $form->field($model, 'name')->textInput()->label('Имя Фамилия') ?>
<?= $form->field($model, 'phone')->textInput()->label('Телефон') ?>
<div class="form-group field-admin-broker_tech">
	<label class="control-label" for="admin-broker_spheres">Отраслевая специализация</label>
	<div class="row">
<?foreach(Spheres::findAllList() as $i){?>
	<label class="col-6" style="display:flex;align-items: baseline;">
		<span style="margin-right: 1rem;"><input type="checkbox" name="spheres[]"<?=(in_array($i['id'], explode("#", $model['spheres'])))?' checked="checked"':''?> value="<?=$i['id']?>" /></span>
		<span><?=$i['name']?></span>
	</label>
<?}?>
	</div>
</div>
<?= $form->field($model, 'broker_tech')->textarea()->label('Технологическая специализация') ?>
<?= $form->field($model, 'broker_resources')->textarea()->label('Ресурсы') ?>
<?= $form->field($model, 'broker_competences')->textarea()->label('Компетенции') ?>
<?= $form->field($model, 'password')->passwordInput(['value' => ''])->label('Пароль') ?>
</div>
<?= Html::submitButton(Yii::t('bolt', 'Save'), ['class' => 'btn btn-primary']) ?>
<?php ActiveForm::end(); ?>