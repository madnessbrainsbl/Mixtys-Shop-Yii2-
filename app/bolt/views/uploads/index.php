<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Загрузки';
?>

<h1><?= Html::encode($this->title) ?></h1>

<div class="d-flex justify-content-between">
    <div class="main_btn">
        <?php $form = ActiveForm::begin([
            'action' => ['uploads/upload-file'],
            'options' => ['enctype' => 'multipart/form-data', 'class' => 'form-inline'],
        ]); ?>

        <div class="form-group mr-2">
            <?= $form->field($model, 'file')->fileInput(['class' => 'form-control'])->label(false) ?>
        </div>

        <div class="form-group">
            <?= Html::submitButton('Загрузить файл поставки', ['class' => 'btn btn-primary']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
    <div class="right" style="gap: 10px;">
        <?= Html::a('Инструкция', ['uploads/instruction'], ['class' => 'btn btn-info']) ?>

        <?php $templateForm = ActiveForm::begin([
            'action' => ['uploads/upload-template'],
            'method' => 'post',
            'options' => ['class' => 'form-inline'],
        ]); ?>
        <div class="form-group">
            <?= Html::submitButton('Шаблон поставки', ['class' => 'btn btn-info']) ?>
        </div>
        <?php ActiveForm::end(); ?>

        <?= Html::a('Дерево каталога и размеры', ['uploads/catalog-tree'], ['class' => 'btn btn-info']) ?>
    </div>
</div>

<div>
    <ul class="nav nav-tabs">
        <li class="nav-item">
            <a class="nav-link active" href="#tab1">Ожидает обработки</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#tab2">Обработанные</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#tab3">Отклоненные</a>
        </li>
    </ul>

    <div class="pt-3 tab-content">
        <div id="tab1" class="tab-pane active">
            <p>
                <?php foreach ($pendingFiles as $file) {
                    echo Html::a(Html::encode($file), ['uploads/download', 'file' => $file]) . "<br>";
                } ?>
            </p>
        </div>
        <div id="tab2" class="tab-pane">
            <p>
                <?php foreach ($processedFiles as $file) {
                    echo Html::a(Html::encode($file), ['uploads/download', 'file' => $file]) . "<br>";
                } ?>
            </p>
        </div>
        <div id="tab3" class="tab-pane">
            <p>
                <?php foreach ($rejectedFiles as $file) {
                    echo Html::a(Html::encode($file), ['uploads/download', 'file' => $file]) . "<br>";
                } ?>
            </p>
        </div>
    </div>

</div>

<style>

    .right .btn {
        margin-right: 10px; /* Tugmalar o'rtasida bo'shliqni sozlash */
        padding: 10px 20px; /* Tugmalarni kattalashtirish */
        text-align: center;
        display: inline-block;
    }

    .right {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
    }

</style>

<script>
    $(document).ready(function(){
        $(".nav-link").click(function(){
            $(".nav-link").removeClass("active");
            $(this).addClass("active");
            var tab = $(this).attr("href");
            $(".tab-pane").removeClass("active");
            $(tab).addClass("active");
            return false;
        });
    });
</script>
