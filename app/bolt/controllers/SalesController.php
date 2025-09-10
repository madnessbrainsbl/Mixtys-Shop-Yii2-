<?php

namespace yii\bolt\controllers;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Yii;
use yii\bolt\models\Orders;
use yii\data\ActiveDataProvider;
use yii\web\Controller;

class SalesController extends Controller
{
public function actionIndex()
{

$startDate = Yii::$app->request->get('DATE_START');
$endDate = Yii::$app->request->get('DATE_END');
$query = Orders::find();

if ($startDate && $endDate) {
$query->where(['between', 'sale_date', $startDate, $endDate]);
}

$dataProvider = new ActiveDataProvider([
'query' => $query,
]);

    Yii::$app->user->setReturnUrl(['/admin/sales']);

    return $this->render('index', [
    'dataProvider' => $dataProvider,
    'startDate' => $startDate,
    'endDate' => $endDate,
    ]);
}

public function actionExport()
{
$startDate = Yii::$app->request->get('DATE_START');
$endDate = Yii::$app->request->get('DATE_END');
$query = Orders::find();

if ($startDate && $endDate) {
$query->where(['between', 'sale_date', $startDate, $endDate]);
}

$sales = $query->all();

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setCellValue('A1', 'ID');
$sheet->setCellValue('B1', 'Check Type');
$sheet->setCellValue('C1', 'Amount');
$sheet->setCellValue('D1', 'Items Count');
$sheet->setCellValue('E1', 'Sale Date');
$sheet->setCellValue('F1', 'Cashier Number');

$row = 2;
foreach ($sales as $sale) {
$sheet->setCellValue("A$row", $sale->id);
$sheet->setCellValue("B$row", $sale->check_type);
$sheet->setCellValue("C$row", $sale->amount);
$sheet->setCellValue("D$row", $sale->items_count);
$sheet->setCellValue("E$row", $sale->sale_date);
$sheet->setCellValue("F$row", $sale->cashier_number);
$row++;
}

$writer = new Xlsx($spreadsheet);
$fileName = 'Sales_Report_' . date('Y-m-d') . '.xlsx';
$filePath = Yii::getAlias('@webroot') . '/' . $fileName;
$writer->save($filePath);



return Yii::$app->response->sendFile($filePath)->on(\yii\web\Response::EVENT_AFTER_SEND, function () {
unlink(Yii::getAlias('@webroot') . '/' . $fileName);
});
}
}
