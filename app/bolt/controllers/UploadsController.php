<?php

namespace yii\bolt\controllers;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Yii;
use yii\base\Exception;
use yii\bolt\components\Controller;
use yii\bolt\models\UploadForm;
use yii\helpers\FileHelper;
use yii\web\UploadedFile;

class UploadsController extends Controller
{
    public function actionIndex()
    {
        $model = new UploadForm();
        $directory = Yii::getAlias('@app/bolt/uploads/');
        $files = FileHelper::findFiles($directory);

        $pendingFiles = [];
        $processedFiles = [];
        $rejectedFiles = [];

        foreach ($files as $file) {
            $status = $this->getFileStatus($file);
            if ($status == 1) {
                $pendingFiles[] = basename($file);
            } elseif ($status == 2) {
                $processedFiles[] = basename($file);
            } elseif ($status == 3) {
                $rejectedFiles[] = basename($file);
            }
        }

        return $this->render('index', [
            'model' => $model,
            'pendingFiles' => $pendingFiles,
            'processedFiles' => $processedFiles,
            'rejectedFiles' => $rejectedFiles,
        ]);
    }

    private function getFileStatus($filePath)
    {
        if (strpos($filePath, 'status1') !== false) {
            return 1;
        } elseif (strpos($filePath, 'status2') !== false) {
            return 2;
        } elseif (strpos($filePath, 'status3') !== false) {
            return 3;
        }
        return 0;
    }


    public function actionUploadTemplate()
    {
        $filePath = Yii::getAlias('@app/bolt/uploads/delivery/template.xlsx');

        if (!file_exists($filePath)) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            // Add column headers
            $sheet->setCellValue('A1', 'ТИП ТОВАРА');
            $sheet->setCellValue('B1', 'РОЗНИЧНАЯ ЦЕНА, РУБ. ВКЛ. НДС');
            $sheet->setCellValue('C1', 'АКЦИОННАЯ ЦЕНА, РУБ. ВКЛ. НДС');
            $sheet->setCellValue('D1', 'ЦВЕТ');
            $sheet->setCellValue('E1', 'РАЗМЕР');
            $sheet->setCellValue('F1', 'СОСТАВ');
            $sheet->setCellValue('G1', 'КАТЕГОРИЙНЫЙ УРОВЕНЬ №1');
            $sheet->setCellValue('H1', 'КАТЕГОРИЙНЫЙ УРОВЕНЬ №2');
            $sheet->setCellValue('I1', 'КАТЕГОРИЙНЫЙ УРОВЕНЬ №3');
            $sheet->setCellValue('J1', 'КАТЕГОРИЙНЫЙ УРОВЕНЬ №4');
            $sheet->setCellValue('K1', 'ТИП МАРКИРУЕМОГО');

            // Save the file
            $writer = new Xlsx($spreadsheet);
            $writer->save($filePath);
        }

        return Yii::$app->response->sendFile($filePath, 'shablon_postavki.xlsx');
    }

    /**
     * @throws Exception
     */
    public function actionUploadFile()
    {
        $model = new UploadForm();
        if (Yii::$app->request->isPost) {
            $model->file = UploadedFile::getInstance($model, 'file');
            if ($model->validate()) {
                $filePath = Yii::getAlias('@app/bolt/uploads/table_delivery/') . $model->file->baseName . '_status1.' . $model->file->extension;
                FileHelper::createDirectory(dirname($filePath));
                $model->file->saveAs($filePath);
                Yii::$app->session->setFlash('success', 'File uploaded successfully with status1.');
            } else {
                Yii::$app->session->setFlash('error', 'Failed to upload the file.');
            }
        }

        return $this->redirect(['index']);
    }

    public function actionDownload($file)
    {
        $filePath = Yii::getAlias('@app/bolt/uploads/table_delivery/') . $file;

        if (file_exists($filePath)) {
            return Yii::$app->response->sendFile($filePath, $file);
        } else {
            throw new \yii\web\NotFoundHttpException('Fayl topilmadi.');
        }
    }

}
