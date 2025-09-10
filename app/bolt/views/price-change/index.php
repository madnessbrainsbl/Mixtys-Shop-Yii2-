<div class="main_btn d-flex justify-content-between pt-5">
    <!-- "Шаблон изменения цен" tugmasi -->
    <?php use yii\bootstrap\ActiveForm;
    use yii\bootstrap\Html;

    $priceChangeForm = ActiveForm::begin([
        'action' => ['price-change/download-price-template'],
        'method' => 'post',
        'options' => ['class' => 'form-inline'],
    ]); ?>
    <div class="form-group">
        <?= Html::submitButton('Шаблон изменения цен', ['class' => 'btn btn-info']) ?>
    </div>
    <?php ActiveForm::end(); ?>

    <!-- "Загрузить изменение цен" tugmasi -->
    <?php $uploadPriceChangeForm = ActiveForm::begin([
        'action' => ['price-change/upload-price-change'],
        'options' => ['enctype' => 'multipart/form-data', 'class' => 'form-inline'],
    ]); ?>
    <?= Html::a('Инструкция', ['uploads/instruction'], ['class' => 'btn btn-info']) ?>
    <div class="pl-2 form-group mr-2">
        <?= $uploadPriceChangeForm->field($model, 'file')->fileInput(['class' => 'form-control'])->label(false) ?>
    </div>
    <div class="form-group">
        <?= Html::submitButton('Загрузить изменение цен', ['class' => 'btn btn-primary']) ?>
    </div>
    <?php ActiveForm::end(); ?>

</div>

<div class="tabs">
    <button class="tab-button active" onclick="openTab(event, 'pending')">Ожидает обработки</button>
    <button class="tab-button" onclick="openTab(event, 'processed')">Обработанные</button>
    <button class="tab-button" onclick="openTab(event, 'rejected')">Отклоненные</button>
</div>

<div id="pending" class="tab-content active">
    <table class="table table-bordered">
        <thead>
        <tr>
            <th>ID</th>
            <th>Название файла</th>
            <th>Основной бренд</th>
            <th>Дата</th>
            <th>Действие</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($pendingFiles as $file): ?>
            <tr>
                <td><?= Html::encode($file->id) ?></td>
                <td><?= Html::encode($file->file_name) ?></td>
                <td><?= Html::encode($file->brand) ?></td>
                <td><?= Html::encode($file->created_at) ?></td>
                <td class="edit_button">
                    <?= Html::a('Скачать', ['price-change/download', 'id' => $file->id], ['class' => 'btn btn-primary']) ?>
                    <?= Html::beginForm(['price-change/edit-status', 'id' => $file->id], 'post', ['class' => 'edit_form']) ?>
                    <?= Html::dropDownList('status', $file->status, [
                        '1' => 'Ожидает обработки',
                        '2' => 'Обработанные',
                        '3' => 'Отклоненные',
                    ], ['class' => 'form-control d-inline w-auto']) ?>
                    <?= Html::submitButton('Изменить', ['class' => 'btn btn-secondary']) ?>
                    <?= Html::endForm() ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div id="processed" class="tab-content">
    <table class="table table-bordered">
        <thead>
        <tr>
            <th>ID</th>
            <th>Название файла</th>
            <th>Основной бренд</th>
            <th>Дата</th>
            <th>Действие</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($processedFiles as $file): ?>
            <tr>
                <td><?= Html::encode($file->id) ?></td>
                <td><?= Html::encode($file->file_name) ?></td>
                <td><?= Html::encode($file->brand) ?></td>
                <td><?= Html::encode($file->created_at) ?></td>
                <td class="edit_button">
                    <?= Html::a('Скачать', ['price-change/download', 'id' => $file->id], ['class' => 'btn btn-primary']) ?>
                    <?= Html::beginForm(['price-change/edit-status', 'id' => $file->id], 'post', ['class' => 'edit_form']) ?>
                    <?= Html::dropDownList('status', $file->status, [
                        '1' => 'Ожидает обработки',
                        '2' => 'Обработанные',
                        '3' => 'Отклоненные',
                    ], ['class' => 'form-control d-inline w-auto']) ?>
                    <?= Html::submitButton('Изменить', ['class' => 'btn btn-secondary']) ?>
                    <?= Html::endForm() ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div id="rejected" class="tab-content">
    <table class="table table-bordered">
        <thead>
        <tr>
            <th>ID</th>
            <th>Название файла</th>
            <th>Основной бренд</th>
            <th>Дата</th>
            <th>Действие</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($rejectedFiles as $file): ?>
            <tr>
                <td><?= Html::encode($file->id) ?></td>
                <td><?= Html::encode($file->file_name) ?></td>
                <td><?= Html::encode($file->brand) ?></td>
                <td><?= Html::encode($file->created_at) ?></td>
                <td class="edit_button">
                    <?= Html::a('Скачать', ['price-change/download', 'id' => $file->id], ['class' => 'btn btn-primary']) ?>
                    <?= Html::beginForm(['price-change/edit-status', 'id' => $file->id], 'post', ['class' => 'edit_form']) ?>
                    <?= Html::dropDownList('status', $file->status, [
                        '1' => 'Ожидает обработки',
                        '2' => 'Обработанные',
                        '3' => 'Отклоненные',
                    ], ['class' => 'form-control d-inline w-auto']) ?>
                    <?= Html::submitButton('Изменить', ['class' => 'btn btn-secondary']) ?>
                    <?= Html::endForm() ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>


<style>

    .tabs {
        display: flex;
        border-bottom: 1px solid #ccc;
    }

    .tab-button {
        padding: 10px 20px;
        cursor: pointer;
        border: none;
        background-color: transparent;
        outline: none;
        font-weight: bold;
    }

    .tab-button.active {
        border-bottom: 2px solid #007bff;
        color: #007bff;
    }

    .tab-content {
        display: none;
        padding: 20px 0;
    }

    .tab-content.active {
        display: block;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        padding: 10px;
        border: 1px solid #ccc;
        text-align: left;
    }

    .edit_button,
    .edit_form{
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .edit_form {
        margin-block-end: 0;
    }
    .btn.btn-secondary{
        margin-left: 10px;
    }




</style>
<script>

    function openTab(evt, tabName) {
        var i, tabcontent, tablinks;

        tabcontent = document.getElementsByClassName("tab-content");
        for (i = 0; i < tabcontent.length; i++) {
            tabcontent[i].style.display = "none";
            tabcontent[i].classList.remove("active");
        }

        tablinks = document.getElementsByClassName("tab-button");
        for (i = 0; i < tablinks.length; i++) {
            tablinks[i].classList.remove("active");
        }

        document.getElementById(tabName).style.display = "block";
        evt.currentTarget.classList.add("active");
        document.getElementById(tabName).classList.add("active");
    }


</script>