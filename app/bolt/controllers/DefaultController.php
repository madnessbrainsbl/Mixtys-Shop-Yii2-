<?php
namespace yii\bolt\controllers;

class DefaultController extends \yii\bolt\components\Controller
{
    public function actionIndex()
    {
        return $this->render('index');
    }
}