<?php
namespace yii\bolt\controllers;

use Yii;
use yii\bolt\models\Admin;
use yii\data\ActiveDataProvider;

class InventorsController extends \yii\bolt\components\Controller
{
    //public $rootActions = 'all';

    public function actionIndex()
    {
        $data = new ActiveDataProvider([
            'query' => Admin::find()
            	->where('type=4')
            	->orderBy('admin_id desc'),
            'pagination' => [
		        'pageSize' => 50,
		    ],
        ]);
        Yii::$app->user->setReturnUrl(['/admin/brokers']);

        return $this->render('index', [
            'data' => $data
        ]);
    }

    public function actionCreate()
    {
        $model = new Admin;
        $model->scenario = 'create';

        if ($model->load(Yii::$app->request->post())) {
			$passwd = substr(md5(time()), 0, 6);
			$model->password = $passwd;
            
            $model->type=3;
            
            $model->company = (string)$_POST['Admin']['company'];
			$model->region = (string)$_POST['Admin']['region'];
			$model->city = (string)$_POST['Admin']['city'];
			$model->scale = (string)$_POST['Admin']['scale'];
			$model->product = (string)$_POST['Admin']['product'];
			$model->contacts = (string)$_POST['Admin']['contacts'];
			$model->facebook = (string)$_POST['Admin']['facebook'];
			$model->technologies = (string)$_POST['Admin']['technologies'];

			$model->publications = (string)$_POST['Admin']['publications'];
			$model->patents = (string)$_POST['Admin']['patents'];
			$model->hirsh = (string)$_POST['Admin']['hirsh'];
			$model->patents_links = (string)$_POST['Admin']['patents_links'];
			$model->publications_links = (string)$_POST['Admin']['publications_links'];
        
			if (Yii::$app->request->post('spheres')){
				$model->spheres = "#".implode("#", Yii::$app->request->post('spheres'))."#";
			} else{
				$model->spheres = '';
			}
			
			if (Yii::$app->request->post('problem')){
				$model->problem = "#".implode("#", Yii::$app->request->post('problem'))."#";
			} else{
				$model->problem = '';
			}
            
            if($model->save()){
	            
                $params = [
					'login' => $model->username,
					'password' => $passwd
				];
				
				\Yii::$app->mailer->compose(['html'=>'register'], $params)
					->setTo($model->username)
					->setFrom(['no-reply@t2mt.ru' => 'T2MT'])
					->setSubject('Регистрация в сервисе Time 2 Make Techno')
					->send();
                
                $this->flash('success', Yii::t('bolt', 'Admin created'));
                return $this->redirect(['/admin/brokers']);
            }
            else{
                $this->flash('error', Yii::t('bolt', 'Create error. {0}', $model->formatErrors()));
                return $this->refresh();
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
            return $this->redirect(['/admin/brokers']);
        }
		
        if ($model->load(Yii::$app->request->post())) {
			$model->company = (string)$_POST['Admin']['company'];
			$model->region = (string)$_POST['Admin']['region'];
			$model->city = (string)$_POST['Admin']['city'];
			$model->scale = (string)$_POST['Admin']['scale'];
			$model->product = (string)$_POST['Admin']['product'];
			$model->contacts = (string)$_POST['Admin']['contacts'];
			$model->facebook = (string)$_POST['Admin']['facebook'];
			$model->technologies = (string)$_POST['Admin']['technologies'];
			$model->additional = (string)$_POST['Admin']['additional'];
			
			$model->publications = (string)$_POST['Admin']['publications'];
			$model->patents = (string)$_POST['Admin']['patents'];
			$model->hirsh = (string)$_POST['Admin']['hirsh'];
			$model->patents_links = (string)$_POST['Admin']['patents_links'];
			$model->publications_links = (string)$_POST['Admin']['publications_links'];
        
			if (Yii::$app->request->post('spheres')){
				$model->spheres = "#".implode("#", Yii::$app->request->post('spheres'))."#";
			} else{
				$model->spheres = '';
			}
			
			if (Yii::$app->request->post('problem')){
				$model->problem = "#".implode("#", Yii::$app->request->post('problem'))."#";
			} else{
				$model->problem = '';
			}
            
            if($model->save()){
                $this->flash('success', Yii::t('bolt', 'Admin updated'));
            }
            else{
                $this->flash('error', Yii::t('bolt', 'Update error. {0}', $model->formatErrors()));
            }
            return $this->refresh();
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
		    \Yii::$app->db->createCommand()
				->delete('users_spheres', [
					'id_user' => $model['admin_id']
				])
				->execute();
				
			\Yii::$app->db->createCommand()
				->delete('requests', [
					'id_inventor' => $model['admin_id']
				])
				->execute();
	            
            $model->delete();
        } else {
            $this->error = Yii::t('bolt', 'Not found');
        }
        return $this->formatResponse(Yii::t('bolt', 'Admin deleted'));
    }
}