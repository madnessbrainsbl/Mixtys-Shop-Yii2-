<?php

use yii\bootstrap\ActiveForm;
use yii\helpers\Html;

$asset = \yii\bolt\assets\EmptyAsset::register($this);
$this->title = Yii::t('bolt', 'Sign in');
?>
<div class="content signin">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-sm-3 col-md-4"></div>
            <div class="col-sm-6 col-md-4">
                <div class="panel">
                    <div class="panel-body">
                        <div class="logotype text-center"><i class="far fa-bolt"></i>
                        </div>
                        <?php $form = ActiveForm::begin([
	                        'errorCssClass' => 'invalid',
	                        'successCssClass' => 'valid',
	                        'fieldConfig' => [
	                            'template' => "{beginWrapper}\n{input}\n{hint}\n{error}\n{endWrapper}"
	                        ]
	                    ])
	                    ?>
	                        <?=$form->field($model, 'username')->textInput(['class'=>'form-control', 'placeholder'=>Yii::t('bolt', 'Username')]) ?>
	                        <?=$form->field($model, 'password')->passwordInput(['class'=>'form-control', 'placeholder'=>Yii::t('bolt', 'Password')]) ?>
	                        <?=Html::submitButton(Yii::t('bolt', 'Login'), ['class'=>'btn btn-lg btn-primary btn-block']) ?>
	                    <?php ActiveForm::end(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
