<?php
namespace yii\bolt\modules\colors\controllers;

use Yii;
use yii\bolt\behaviors\SortableController;
use yii\bolt\behaviors\StatusController;
use yii\bolt\components\actions\Sortable;
use yii\bolt\components\Controller;
use yii\bolt\helpers\Image;
use yii\bolt\helpers\Upload;
use yii\bolt\modules\colors\models\colors;
use yii\bolt\modules\colors\models\colorsref;
use yii\data\ActiveDataProvider;
use yii\data\Sort;
use yii\db\Query;
use yii\helpers\ArrayHelper;
use yii\web\UploadedFile;
use yii\widgets\ActiveForm;

class AController extends Controller
{
	public function actions()
	{
		return ArrayHelper::merge(parent::actions(), [
			'sorting' => [
				'class' => Sortable::className(),
				'modelClass' => colors::className(),
			],
		]);
	}

	public function sendJSONResponse($data, $httpStatus=200, $isError=null)
	{
		Yii::$app->response->format = 'json';
		return $data;
	}

	public function behaviors()
	{
		return [
			[
				'class' => SortableController::className(),
				'model' => colors::className()
			],
			[
				'class' => StatusController::className(),
				'model' => colors::className()
			]
		];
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

		$config = colors::getConfig();

		$onpage=0;
		if($config['onpage']>0) $onpage=$config['onpage'];

		$data = new ActiveDataProvider([
			'query' => colors::find()->orderBy('order_num asc'),
			'pagination' => [
				'pageSize' => $onpage,
			],
		]);
		
		return $this->render('list', [
			'config' => colors::getConfig(),
			'data' => $data,
			'sort' => $sort
		]);
	}

	public function actionCreate($slug = null)
	{
		$model = new colors;
		$config = colors::getConfig();
		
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

			}
		}
		
		if (Yii::$app->request->post()){
			$module=str_replace("_", "", $this->module->id);
			if(Yii::$app->request->isAjax){
				Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
				return ActiveForm::validate($model);
			} else {				
				if ($model->load(Yii::$app->request->post())){
					$id = $model->getPrimaryKey();
					
					foreach($config['fields'] as $f=>$field){
						if($field['type']=="text" || $field['type']=="textarea"){
							if (@$field['languages']){
								$model->$f = serialize($_POST[$f]);
							} else {
								$model->$f = $_POST[$module][$f];
							}
						}
						if($field['type']=="redactor"){
							$model->$f=$_POST[$module][$f];
						}
						if($field['type']=="select"){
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
					$model->save();
					$this->flash('success', Yii::t('bolt', 'Entry created'));
					return $this->redirect(['/admin/'.$this->module->id]);
				} else {
					$this->flash('error', Yii::t('bolt', 'Create error. {0}', $model->formatErrors()));
					return $this->refresh();
				}
			}
		} else {
			if($slug) $model->slug = $slug;

			return $this->render('create', [
				'config' => $config,
				'model' => $model,
			]);
		}
	}

	public function actionEdit($id)
	{
		$model = colors::findOne($id);
		$config = colors::getConfig();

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
		
		if ($model->load(Yii::$app->request->post())){
			$module=str_replace("_", "", $this->module->id);
			
			if(Yii::$app->request->isAjax){
				Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
				return ActiveForm::validate($model);
			} else{					
				foreach($config['fields'] as $f=>$field){
					if($field['type']=="text" && @$field['languages']){
						$model->$f = serialize($_POST[$f]);
					}
					if($field['type']=="textarea" && @$field['languages']){
						$model->$f = serialize($_POST[$f]);
					}
					if($field['type']=="select"){
						$model->$f=$_POST[$module][$f];
					}
					if($field['type']=="redactor"){
						$model->$f=$_POST[$module][$f];
					}
					if($field['type']=="colors"){
						$command = (new Query)
							->createCommand()
							->delete('colors_ref', [
								'OR',
								['=', 'color_id', $id],
								['=', 'ref_id', $id]
							])
							->execute();
						
						if (sizeof($_POST['ref']) > 0){
							foreach ($_POST['ref'] as $p) {
								$ref = new colorsref();
								$ref->color_id = $id;
								$ref->ref_id = $p;
								$ref->save();
							}
						}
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
			return $this->render('edit', [
				'config' => $config,
				'model' => $model,
				]);
		}
	}

	public function actionDelete($id)
	{
		if(($model = colors::findOne($id))){
			$model->delete();
		} else {
			$this->error = Yii::t('bolt', 'Not found');
		}
		return $this->formatResponse(Yii::t('bolt', 'Entry deleted'));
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
		return $this->changeHidden($id, colors::STATUS_ON);
	}

	public function actionOff($id)
	{
		return $this->changeHidden($id, colors::STATUS_OFF);
	}
}