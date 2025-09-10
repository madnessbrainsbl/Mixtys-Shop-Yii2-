<?php

namespace yii\bolt\controllers;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Yii;
use yii\bolt\components\Controller;
use yii\bolt\models\PriceChange;
use yii\bolt\models\UploadForm;
use yii\helpers\FileHelper;
use yii\web\UploadedFile;

class PriceChangeController extends Controller
{
    public function actionIndex()
    {
        $model = new UploadForm();
        $pendingFiles = PriceChange::find()->where(['status' => 1])->all(); // Status = 1 bo'lgan fayllar
        $processedFiles = PriceChange::find()->where(['status' => 2])->all(); // Status = 1 bo'lgan fayllar
        $rejectedFiles = PriceChange::find()->where(['status' => 3])->all(); // Status = 1 bo'lgan fayllar

        return $this->render('index', [
            'model' => $model,
            'pendingFiles' => $pendingFiles,
            'processedFiles' => $processedFiles,
            'rejectedFiles' => $rejectedFiles,
        ]);
    }


    public function actionDownloadPriceTemplate()
    {
        $filePath = Yii::getAlias('@app/bolt/uploads/price_change/template.xlsx');

        if (!file_exists($filePath)) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            // Add column headers
            $sheet->setCellValue('A1', 'Сгенерированный штрихкод');
            $sheet->setCellValue('B1', 'Артикул');
            $sheet->setCellValue('C1', 'Наименование');
            $sheet->setCellValue('D1', 'Розничная цена');

            // Save the file
            $writer = new Xlsx($spreadsheet);
            $writer->save($filePath);
        }

        return Yii::$app->response->sendFile($filePath, 'shablon_izmeneniya_tsen.xlsx');
    }

    public function actionUploadPriceChange()
    {
        $model = new UploadForm();
        if (Yii::$app->request->isPost) {
            $model->file = UploadedFile::getInstance($model, 'file');
            if ($model->validate()) {
                $filePath = Yii::getAlias('@app/bolt/uploads/table_change/') . $model->file->baseName . '.' . $model->file->extension;
                FileHelper::createDirectory(dirname($filePath));
                $model->file->saveAs($filePath);

                // Fayl ma'lumotlarini DBga saqlash
                $priceChange = new PriceChange();
                $priceChange->file_name = $model->file->baseName . '.' . $model->file->extension;
                $priceChange->brand = 'Brand Name'; // Brand nomini dynamic qiling
                $priceChange->status = 1;
                $priceChange->save();

                Yii::$app->session->setFlash('success', 'File uploaded successfully.');
            } else {
                Yii::$app->session->setFlash('error', 'Failed to upload the file.');
            }
        }

        return $this->redirect(['index']);
    }

    public function actionDownload($id)
    {
        $file = PriceChange::findOne($id);
        if ($file) {
            $filePath = Yii::getAlias('@app/bolt/uploads/table_change/' . $file->file_name);
            return Yii::$app->response->sendFile($filePath);
        }
        throw new \yii\web\NotFoundHttpException('File not found.');
    }
    public function actionEditStatus($id)
    {
        $file = PriceChange::findOne($id);
        if ($file && Yii::$app->request->isPost) {
            $file->status = Yii::$app->request->post('status');
            if ($file->save()) {
                Yii::$app->session->setFlash('success', 'Status updated successfully.');
            } else {
                Yii::$app->session->setFlash('error', 'Failed to update status.');
            }
        }
        return $this->redirect(['index']);
    }


}
