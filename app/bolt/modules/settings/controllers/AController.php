<?php
namespace yii\bolt\modules\settings\controllers;

use Yii;
use yii\bolt\components\Controller;
use yii\bolt\helpers\Image;
use yii\bolt\helpers\Upload;
use yii\bolt\models\Setting;
use yii\data\Sort;
use yii\db\Query;
use yii\web\UploadedFile;
use yii\widgets\ActiveForm;

class AController extends Controller
{
	public function sendJSONResponse($data, $httpStatus=200, $isError=null)
	{
		Yii::$app->response->format = 'json';
		return $data;
	}

	public function actionIndex()
	{
		$sort = new sort([
			'defaultOrder'=>[
				'order_num' => SORT_ASC
			],
			'attributes' => [
				'order_num' => [
					'default' => SORT_ASC,
				],
				'answer' => [
				'default' => SORT_DESC,
				'label' => 'Answer',
				],
			],
		]);
		
		$config = require(__DIR__.'/../config/config.php');
		
		if(!IS_ROOT) {
			unset($config['blocks'][0]);
		}
		
		if (Yii::$app->request->post()) {
			foreach($config['blocks'] as $b){
				foreach($b['fields'] as $f=>$field){
					$data = (new \yii\db\Query())
						->select('value')
						->from("settings")
						->where(['name'=>$f])
						->one();
					
					if($field['type']=="file"){
/*
						if(isset($_POST[$f."_delete"]) && $_POST[$f."_delete"]==1){
							@unlink(Yii::getAlias('@webroot').$model->$f);
							$model->$f = '';
						}
*/
						if(isset($_FILES[$f]['error']) && $_FILES[$f]['error']==0){

							$value = UploadedFile::getInstance($model, $f);
							if($model->$f && $model->validate(['file'])){
								$model->$f = Upload::file($model->$f, $module, false);
							}
						}
					}else{
						$value=$_POST[$f];
					}
					
					if ($f == "root_password") {
						if ($value != "") {
							$item = [];
							$item['value'] = sha1($value . Setting::get('root_auth_key') . Setting::get('password_salt'));
							
							$command = (new Query)
								->createCommand()
								->update("settings", $item, "name='".$f."'")
								->execute();
								
							Yii::$app->cache->flush();
						}
					} else {					
						$item=[];
						$item['module'] = $config['module'];
						$item['name'] = $f;
						$item['title'] = $field['title'];
						$item['value'] = htmlspecialchars($value);
						$item['visibility'] = 0;
						
						if(!$data){
							$command = (new Query)
								->createCommand()
								->insert("settings", $item)
								->execute();
						}else{
							$command = (new Query)
								->createCommand()
								->update("settings", $item, "name='".$f."'")
								->execute();
						}
					}
				}
			}
			Yii::$app->cache->flush();
			$this->flash('success', Yii::t('bolt', 'Entry updated'));
					
			return $this->redirect(['/admin/'.$this->module->id]);
		}
		
		$data=array();
		
		$settings = (new \yii\db\Query())
			->select('name, value')
			->from("settings")
			->where(['module'=>$config['module']])
			->all();
			
		foreach($settings as $s){
			$data[$s['name']]=$s['value'];
		}
		
		return $this->render('@yii/bolt/views/module/settings', [
			'config' => $config,
			'data' => $data
		]);
	}

	public function actionEdit($id)
	{
		$model = contacts::findOne($id);
		$config = contacts::getConfig();

		if($model === null){
			$this->flash('error', Yii::t('bolt', 'Not found'));
			return $this->redirect(['/admin/'.$this->module->id]);
		}

		// Load data for select/checkbox
		foreach($config['fields'] as $f=>$field){
			if($field['type']=="select" && isset($field['table']) && $field['table']!=""){
				$data = (new \yii\db\Query())
				->select('id, name')
				->from($field['table'])
				->orderBy('name, id desc')
				->all();

				$config['fields'][$f]['options']=array();
				if(isset($field['empty']) && $field['empty'])
					$config['fields'][$f]['options'][0]="&mdash;";
				foreach($data as $d){
					$config['fields'][$f]['options'][$d['id']]=$d['name'];
				}
			}
			if($field['type']=="checkbox" && isset($field['options_table']) && $field['options_table']!=""){
				$data = (new \yii\db\Query())
				->select('id, name')
				->from($field['options_table'])
				->orderBy('name, id desc')
				->all();

				$config['fields'][$f]['options']=array();
				foreach($data as $d){
					$config['fields'][$f]['options'][$d['id']]=$d['name'];
				}

				if(isset($field['table']) && $field['table']!=""){
					$data = (new \yii\db\Query())
					->select('id, '.$field['field'])
					->from($field['table'])
					->where(['id_item' => $id])
					->all();

					foreach($data as $d){
						$config['fields'][$f]['options_active'][]=$d[$field['field']];
					}
				}
			}
			if($field['type']=="blocks" && isset($field['table']) && $field['table']!=""){
				$data = (new \yii\db\Query())
				->select('*')
				->from($field['table'])
				->where(['id_item' => $id])
				->orderBy('order_num')
				->all();

				foreach($data as $d){
					$config['fields'][$f]['actual'][$d['id']]=$d;
				}
			}
		}
		
		if ($model->load(Yii::$app->request->post())) {
			$module=str_replace("_", "", $this->module->id);
			
			if(Yii::$app->request->isAjax){
				Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
				return ActiveForm::validate($model);
			} else{	
				foreach($config['fields'] as $f=>$field){
					if($field['type']=="select"){
						$model->$f=$_POST[$module][$f];
					}
					if($field['textarea']=="textarea"){
						$model->$f=$_POST[$module][$f];
					}
					if($field['type']=="redactor"){
						$model->$f=$_POST[$module][$f];
					}
					if($field['type']=="checkbox"){
						if(isset($field['table']) && $field['table']!=""){
							$command = (new Query)
							->createCommand()
							->delete($field['table'], ['id_item' => $id])
							->execute();

							if(isset($_POST[$module][$f]) && sizeof($_POST[$module][$f])>0){
								foreach($_POST[$module][$f] as $opt){
									$command = (new Query)
									->createCommand()
									->insert($field['table'], [
										'id_item' => $id,
										$field['field'] => $opt
										])
									->execute();
									//$opt
								}
							}
						}
					}
					if($field['type']=="image"){
						if(isset($_POST[$module][$f."_delete"]) && $_POST[$module][$f."_delete"]==1){
							@unlink(Yii::getAlias('@webroot').$model->$f);
							$model->$f = '';
						}
						if(isset($_FILES[$module]['error'][$f]) && $_FILES[$module]['error'][$f]==0){
							if($model->$f!=''){
								//@unlink(Yii::getAlias('@webroot').$model->$f);
							}

							$model->$f = UploadedFile::getInstance($model, $f);
							if($model->$f && $model->validate(['image'])){
								$model->$f = Image::upload($model->$f, $module);
							}
							else{
								$model->$f = '';
							}
						}
					}
					if($field['type']=="file"){
						if(isset($_POST[$module][$f."_delete"]) && $_POST[$module][$f."_delete"]==1){
							@unlink(Yii::getAlias('@webroot').$model->$f);
							$model->$f = '';
						}
						if(isset($_FILES[$module]['error'][$f]) && $_FILES[$module]['error'][$f]==0){
							if($model->$f!=''){
								//@unlink(Yii::getAlias('@webroot').$model->$f);
							}
							$model->$f = UploadedFile::getInstance($model, $f);
							if($model->$f && $model->validate(['file'])){
								$model->$f = Upload::file($model->$f, $module, false);
							}
						}
					}
					if($field['type']=="blocks"){						
						$command = (new Query)
							->createCommand()
							->delete($field['table'], ['id_item' => $id])
							->execute();
							
						if(isset($_POST[$f]) && sizeof($_POST[$f])>0){
							$x=0;
							foreach($_POST[$f] as $num=>$b){
								$type=$b['type'];
								unset($b['type']);
								$hidden=$b['hidden'];
								unset($b['hidden']);
								
								foreach($field['blocks'][$type]['fields'] as $f2=>$field2){
									if($field2['type']=="image"){
										if(isset($_FILES[$f]) && $_FILES[$f]['error'][$num][$f2]==0){
											$b[$f2] = UploadedFile::getInstanceByName($f.'['.$num.']['.$f2.']');
											if(isset($b[$f2])){
												$b[$f2] = Image::upload($b[$f2], $module);
											}
										}

										if(isset($_POST[$f][$num][$f2."_delete"]) && $_POST[$f][$num][$f2."_delete"]==1){
											unset($b[$f2."_delete"]);
											$b[$f2] = '';
										}
									}

								}

								$content=serialize($b);

								$command = (new Query)
								->createCommand()
								->insert($field['table'], [
									'id_item' => $id,
									'type' => $type,
									'content' => $content,
									'hidden' => $hidden,
									'order_num' => $x
									])->execute();

								$x++;
							}
						}
					}
				}

				if($model->save()){
					$this->flash('success', Yii::t('bolt', 'Entry updated'));
				}
				else{
					$this->flash('error', Yii::t('bolt', 'Update error. {0}', $model->formatErrors()));
				}
				if(isset($_POST['apply'])) return $this->refresh();
				return $this->redirect(['/admin/'.$this->module->id]);
			}
		}
		else {
			return $this->render('@yii/bolt/views/module/edit', [
				'config' => $config,
				'model' => $model,
				]);
		}
	}
}