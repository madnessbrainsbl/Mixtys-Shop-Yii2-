<?php
namespace yii\bolt\controllers;

use Yii;
use yii\bolt\behaviors\SortableController;
use yii\bolt\models\ModuleGroup;
use yii\data\ActiveDataProvider;
use yii\widgets\ActiveForm;

class ModulesgroupsController extends \yii\bolt\components\Controller
{
    public $rootActions = 'all';

    public function behaviors()
    {
        return [
            [
                'class' => SortableController::className(),
                'model' => ModuleGroup::className()
            ]
        ];
    }

    public function actionIndex()
    {
        $data = new ActiveDataProvider([
            'query' => ModuleGroup::find()->sort(),
        ]);
        Yii::$app->user->setReturnUrl('/admin/modulesgroups');

        return $this->render('index', [
            'data' => $data
        ]);
    }

    public function actionCreate()
    {
        $model = new ModuleGroup;

        if ($model->load(Yii::$app->request->post())) {
            if(Yii::$app->request->isAjax){
                Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                return true;
            }
            else{
                if($model->save()){
                    $this->flash('success', Yii::t('bolt', 'Module group created'));
                    return $this->redirect(['/admin/modulesgroups']);
                }
                else{
                    $this->flash('error', Yii::t('Create error. {0}', $model->formatErrors()));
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
        $model = ModuleGroup::findOne($id);

        if($model === null){
            $this->flash('error', Yii::t('bolt', 'Not found'));
            return $this->redirect(['/admin/modulesgroups']);
        }

        if ($model->load(Yii::$app->request->post())) {
            if(Yii::$app->request->isAjax){
                Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                return ActiveForm::validate($model);
            }
            else{
                if($model->save()){
                    $this->flash('success', Yii::t('bolt', 'Module group updated'));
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
        if(($model = Module::findOne($id))){
            $model->delete();
        } else {
            $this->error = Yii::t('bolt', 'Not found');
        }
        return $this->formatResponse(Yii::t('bolt', 'Module deleted'));
    }

    public function actionUp($id)
    {
        return $this->move($id, 'up');
    }

    public function actionDown($id)
    {
        return $this->move($id, 'down');
    }

    public function actionOn($id)
    {
        return $this->changeStatus($id, Module::STATUS_ON);
    }

    public function actionOff($id)
    {
        return $this->changeStatus($id, Module::STATUS_OFF);
    }
}