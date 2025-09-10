<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

foreach(Yii::$app->getModule('admin')->activeModulesGroups as $group){
	$groups[$group->id]=$group->name;
}

?>
<?php $form = ActiveForm::begin(['enableAjaxValidation' => true]); ?>
<div class="panel">
<?= $form->field($model, 'name') ?>
<?= $form->field($model, 'class') ?>
<?= $form->field($model, 'title') ?>
<?= $form->field($model, 'icon') ?>
<?= $form->field($model, 'group_id')->dropDownList($groups, ['prompt' => 'Выберите группу']);?>
</div>
<?= Html::submitButton(Yii::t('bolt', 'Save'), ['class' => 'btn btn-primary']) ?>
<?php ActiveForm::end(); ?>