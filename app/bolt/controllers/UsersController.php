<?php
namespace yii\bolt\controllers;

use Yii;
use yii\bolt\models\Admin;
use yii\data\ActiveDataProvider;
use yii\widgets\ActiveForm;

class UsersController extends \yii\bolt\components\Controller
{
    //public $rootActions = 'all';

    public function actionIndex()
    {
        $data = new ActiveDataProvider([
            'query' => Admin::find()->orderBy('admin_id desc'),
            'pagination' => [
		        'pageSize' => 50,
		    ],
        ]);
        Yii::$app->user->setReturnUrl(['/admin/users']);

        return $this->render('index', [
            'data' => $data
        ]);
    }

    public function actionCreate()
    {
        $model = new Admin;
        $model->scenario = 'create';

        if ($model->load(Yii::$app->request->post())) {
            if(Yii::$app->request->isAjax){
                Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                return ActiveForm::validate($model);
            }
            else{
                if($model->save()){
                    $this->flash('success', Yii::t('bolt', 'Admin created'));
                    return $this->redirect(['/admin/users']);
                }
                else{
                    $this->flash('error', Yii::t('bolt', 'Create error. {0}', $model->formatErrors()));
                    return $this->refresh();
                }
            }
        }
        else {
            return $this->render('create', [
                'model' => $model
            ]);
        }
    }

    public function actionEdit($id)
    {
        $model = Admin::findOne($id);

        if($model === null){
            $this->flash('error', Yii::t('bolt', 'Not found'));
            return $this->redirect(['/admin/users']);
        }

        if ($model->load(Yii::$app->request->post())) {
            if(Yii::$app->request->isAjax){
                Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                return ActiveForm::validate($model);
            }
            else{
                if($model->save()){
                    $this->flash('success', Yii::t('bolt', 'Admin updated'));
                }
                else{
                    $this->flash('error', Yii::t('bolt', 'Update error. {0}', $model->formatErrors()));
                }
                return $this->refresh();
            }
        }
        else {
            return $this->render('edit', [
                'model' => $model
            ]);
        }
    }

    public function actionDelete($id)
    {
        if(($model = Admin::findOne($id))){
            $model->delete();
        } else {
            $this->error = Yii::t('bolt', 'Not found');
        }
        return $this->formatResponse(Yii::t('bolt', 'Admin deleted'));
    }
}