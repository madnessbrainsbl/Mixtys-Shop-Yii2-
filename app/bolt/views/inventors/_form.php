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
<?= $form->field($model, 'name')->textInput()->label('Имя Фамилия') ?>
<?= $form->field($model, 'company')->textInput()->label('Компания') ?>
<?= $form->field($model, 'phone')->textInput()->label('Телефон') ?>
<?= $form->field($model, 'region')->textInput()->label('Регион') ?>
<?= $form->field($model, 'city')->textInput()->label('Город') ?>

<div class="form-group field-admin-broker_tech">
	<label class="control-label" for="admin-broker_spheres">Отрасль или сфера</label>
	<select class="custom-select" name="scale">
		<option value="0"<?=($model->scale == 0)?' selected':''?>>Идея</option>
        <option value="1"<?=($model->scale == 1)?' selected':''?>>Команда</option>
        <option value="2"<?=($model->scale == 2)?' selected':''?>>Стартап</option>
        <option value="3"<?=($model->scale == 3)?' selected':''?>>Микробизнес</option>
        <option value="4"<?=($model->scale == 4)?' selected':''?>>Средний</option>
        <option value="5"<?=($model->scale == 5)?' selected':''?>>Крупный</option>
	</select>
</div>

<div class="form-group field-admin-broker_tech">
	<label class="control-label" for="admin-broker_spheres">Отрасль или сфера</label>
	<div class="row">
<?foreach(Spheres::findAllList() as $i){?>
	<label class="col-6" style="display:flex;align-items: baseline;">
		<span style="margin-right: 1rem;"><input type="checkbox" name="spheres[]"<?=(in_array($i['id'], explode("#", $model['spheres'])))?' checked="checked"':''?> value="<?=$i['id']?>" /></span>
		<span><?=$i['name']?></span>
	</label>
<?}?>
	</div>
</div>
<?= $form->field($model, 'product')->textarea()->label('Продукт') ?>
<?= $form->field($model, 'contacts')->textarea()->label('Дополнительная контактная информация') ?>
<?= $form->field($model, 'facebook')->textInput()->label('Ссылка на профиль facebook') ?>

<?
$problem[] = [
	'id' => '1',
	'name' => 'Инновации бизнес-процессов'
];
$problem[] = [
	'id' => '2',
	'name' => 'Инновации технологий производства'
];
$problem[] = [
	'id' => '3',
	'name' => 'Инновации новых продуктов'
];
$problem[] = [
	'id' => '4',
	'name' => 'Инновации бизнес-моделей'
];
$problem[] = [
	'id' => '5',
	'name' => 'Инновации продаж и маркетинга'
];
$problem[] = [
	'id' => '6',
	'name' => 'Инновации подрывных технологий'
];
?>

<div class="form-group field-admin-broker_tech">
	<label class="control-label" for="admin-broker_problem">Проблема, которую хотите решить</label>
	<div class="row">
<?foreach($problem as $i){?>
	<label class="col-6" style="display:flex;align-items: baseline;">
		<span style="margin-right: 1rem;"><input type="checkbox" name="problem[]"<?=(in_array($i['id'], explode("#", $model['problem'])))?' checked="checked"':''?> value="<?=$i['id']?>" /></span>
		<span><?=$i['name']?></span>
	</label>
<?}?>
	</div>
</div>
<?= $form->field($model, 'technologies')->textarea()->label('Какие технологии вас интересуют') ?>
<?= $form->field($model, 'additional')->textarea()->label('Что интересно решить дополнительно') ?>

<?= $form->field($model, 'publications')->textInput()->label('Количество публикаций и НИР') ?>
<?= $form->field($model, 'patents')->textInput()->label('Количество завершенных НИОКР и патентов') ?>
<?= $form->field($model, 'hirsh')->textInput()->label('Индекс Хирша') ?>
<?= $form->field($model, 'patents_links')->textarea()->label('Ссылки на патенты') ?>
<?= $form->field($model, 'publications_links')->textarea()->label('Ссылки на опубликованные статьи') ?>

<?= $form->field($model, 'username')->textInput()->label('E-mail') ?>
<?= $form->field($model, 'password')->passwordInput(['value' => ''])->label('Пароль') ?>
</div>
<?= Html::submitButton(Yii::t('bolt', 'Save'), ['class' => 'btn btn-primary']) ?>
<?php ActiveForm::end(); ?>