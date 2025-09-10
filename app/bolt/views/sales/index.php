<?php

use yii\grid\GridView;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Partner Dashboard';

?>

<h1><?= Html::encode($this->title) ?></h1>

<div class="date-filter">
    <?php $form = ActiveForm::begin(['method' => 'get']); ?>

    <label for="date-start">Start Date:</label>
    <input type="date" name="DATE_START" value="<?= $startDate ?>">
    <label for="date-end">End Date:</label>
    <input type="date" name="DATE_END" value="<?= $endDate ?>">

    <button type="submit" class="btn btn-primary">Filter</button>

    <?= Html::a('Export to Excel', ['export', 'DATE_START' => $startDate, 'DATE_END' => $endDate], ['class' => 'btn btn-success']) ?>

    <?php ActiveForm::end(); ?>
</div>

<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'columns' => [
        ['class' => 'yii\grid\SerialColumn'],
        'id',
        'check_type',
        'amount',
        'items_count',
        'sale_date',
        'cashier_number',
    ],
]); ?>
