<h2>Оформление заказа</h2>

<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $order app\models\Orders */
?>

<?php $form = ActiveForm::begin([
    'action' => ['/order/create'],
    'method' => 'post',
]); ?>

    <div class="row">
        <div class="col-6">
            <?= $form->field($order, 'name')->textInput(['required' => true]) ?>
        </div>
        <div class="col-6">
            <?= $form->field($order, 'last_name')->textInput(['required' => true]) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-6">
            <?= $form->field($order, 'phone')->textInput(['required' => true]) ?>
        </div>
        <div class="col-6">
            <?= $form->field($order, 'email')->textInput() ?>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <?= $form->field($order, 'address')->textarea(['required' => true]) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <?= $form->field($order, 'comment')->textarea() ?>
        </div>
    </div>

    <div class="form-group">
        <?= Html::submitButton('Оформить заказ', ['class' => 'btn btn-primary']) ?>
    </div>

<?php ActiveForm::end(); ?>