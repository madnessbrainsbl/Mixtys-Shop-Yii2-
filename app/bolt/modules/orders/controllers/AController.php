<?php
namespace yii\bolt\modules\orders\controllers;


use app\models\Orders;
use Yii;
use yii\bolt\components\Controller;

//use yii\bolt\modules\orders\models\orders;

class AController extends Controller
{
	public function sendJSONResponse($data, $httpStatus=200, $isError=null)
	{
		Yii::$app->response->format = 'json';
		return $data;
	}

	public function actionView($id)
	{
		$item = Orders::findOne($id);
		
		return $this->render('item', [
			'item' => $item
		]);
	}

	public function actionIndex()
	{
		$filter = [];

		$date_from = date("Y-m-d H:i:s", strtotime('today 00:00:00'));
		$date_to = date("Y-m-d H:i:s", strtotime('today 23:59:59'));

		if (isset($_GET['date_from'])) {
			$date_from = date("Y-m-d H:i:s", strtotime($_GET['date_from'].' 00:00:00'));
		}
		if (isset($_GET['date_to'])) {
			$date_to = date("Y-m-d H:i:s", strtotime($_GET['date_to'].' 23:59:59'));
		}

		$filter['date_from'] = $date_from;
		$filter['date_to'] = $date_to;

		$items = Orders::find()->all();
//		$items->andWhere(['>=', 'created_at', $date_from]);
//		$items->andWhere(['<=', 'created_at', $date_to]);
//		$items = $items->orderBy('created_at desc')->all();

		return $this->render('list', [
			'items' => $items,
			'filter' => $filter
		]);
	}
    public function actionFilter()
    {
        $dateFrom = Yii::$app->request->get('date_from');
        $dateTo = Yii::$app->request->get('date_to');

        $query = Orders::find();

        // Validate and apply date range filter
        if ($dateFrom && $dateTo) {
            $query->where(['between', 'created_at', $dateFrom, $dateTo]);
        } elseif ($dateFrom) {
            $query->where(['>=', 'created_at', $dateFrom]);
        } elseif ($dateTo) {
            $query->where(['<=', 'created_at', $dateTo]);
        }

        $items = $query->all();

        return $this->render('list', [
            'items' => $items,
            'filter' => [
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
            ],
        ]);
    }


    public function actionExport()
    {
        $dateFrom = Yii::$app->request->get('date_from');
        $dateTo = Yii::$app->request->get('date_to');

        $query = Orders::find();

        if ($dateFrom && $dateTo) {
            $query->where(['between', 'created_at', $dateFrom, $dateTo]);
        } elseif ($dateFrom) {
            $query->where(['>=', 'created_at', $dateFrom]);
        } elseif ($dateTo) {
            $query->where(['<=', 'created_at', $dateTo]);
        }

        $items = $query->all();

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'ID');
        $sheet->setCellValue('A1', 'Id');
        $sheet->setCellValue('B1', 'Дата');
        $sheet->setCellValue('C1', 'Имя');
        $sheet->setCellValue('D1', 'Телефон');
        $sheet->setCellValue('E1', 'E-mail');
        $sheet->setCellValue('F1', 'Сумма');
        $sheet->setCellValue('G1', 'Оплата');
        $sheet->setCellValue('H1', 'Доставка');

        $row = 2;
        foreach ($items as $i) {
            $sheet->setCellValue('A' . $row, $i['id']);
            $sheet->setCellValue('B' . $row, Yii::$app->formatter->asDatetime(date('Y-m-d H:i:s', strtotime($i->created_at) - (3600 * 3)), "php:d F Y H:i:s"));
            $sheet->setCellValue('C' . $row, $i['name']);
            $sheet->setCellValue('D' . $row, $i['phone']);
            $sheet->setCellValue('E' . $row, $i['email']);
            $sheet->setCellValue('F' . $row, $i['total_sum']);

            $payment = $i['payment'] == 0 ? 'Онлайн' : ($i['payment'] == 1 ? 'Наличными' : 'Картой курьеру');
            $sheet->setCellValue('G' . $row, $payment);

            $delivery = $i['delivery'] == 0 ? 'В пункт выдачи' : 'Курьером';
            $sheet->setCellValue('H' . $row, $delivery);

            $row++;
        }

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $fileName = 'orders.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $fileName . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

}