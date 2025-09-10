<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use app\models\Review;

class ReviewController extends Controller
{
    public function actionSave()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $data = json_decode(Yii::$app->request->getRawBody(), true);
        $model = new Review();

        if ($data) {
            $model->product_id = $data['product_id'] ?? null;
            $model->user_id = Yii::$app->user->id;
            $model->rating = $data['rating'] ?? null;
            $model->review_text = $data['review_text'] ?? '';
            $model->status = 1;

            if ($model->save()) {
                return ['success' => true, 'message' => 'Sharh muvaffaqiyatli qo‘shildi'];
            }

            return ['success' => false, 'errors' => $model->getErrors()];
        }

        return ['success' => false, 'message' => 'No data received'];
    }
    public $enableCsrfValidation = false;


}


