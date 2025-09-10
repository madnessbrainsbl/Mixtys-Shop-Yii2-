<?php
namespace yii\bolt\modules\pages\controllers;

use Yii;
use yii\bolt\behaviors\SortableController;
use yii\bolt\behaviors\StatusController;
use yii\bolt\components\actions\Sortable;
use yii\bolt\components\Controller;
use yii\bolt\helpers\Image;
use yii\bolt\helpers\Upload;
use yii\bolt\modules\pages\models\pages;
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
				'modelClass' => pages::className(),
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
				'model' => pages::className()
			],
			[
				'class' => StatusController::className(),
				'model' => pages::className()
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

		$config = pages::getConfig();

		$onpage=0;
		if($config['onpage']>0) $onpage=$config['onpage'];

		$data = new ActiveDataProvider([
			'query' => pages::find()->orderBy($sort->orders),
			'pagination' => [
				'pageSize' => $onpage,
			],
		]);
		
		return $this->render('@yii/bolt/views/module/list', [
			'config' => pages::getConfig(),
			'data' => $data,
			'sort' => $sort
		]);
	}

	public function actionCreate($slug = null)
	{
		$model = new pages;
		$config = pages::getConfig();
		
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
		
		if ($model->load(Yii::$app->request->post())){
			$module=str_replace("_", "", $this->module->id);
			if(Yii::$app->request->isAjax){
				Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
				return ActiveForm::validate($model);
			} else {				
				if($model->save()){
					$id = $model->getPrimaryKey();
					
					foreach($config['fields'] as $f=>$field){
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
									if($num!='000' && $num!='999'){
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
											if($field2['type']=="file"){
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
											if($field2['type']=="blocks"){
												foreach($field2['fields'] as $f3=>$field3){
													if($field3['type']=="image"){
														if (isset($_FILES['blocks']['name'][$num][$f2])) {
															foreach ($_FILES['blocks']['name'][$num][$f2] as $x3=>$ff) {
															
																if(isset($_FILES[$f]) && $_FILES[$f]['error'][$num][$f2][$x3][$f3]==0){
																	$b[$f2][$x3][$f3] = UploadedFile::getInstanceByName($f.'['.$num.']['.$f2.']['.$x3.']['.$f3.']');
																	if(isset($b[$f2][$x3][$f3])){
																		$b[$f2][$x3][$f3] = Image::upload($b[$f2][$x3][$f3], $module);
																	}
																}
						
																if(isset($_POST['blocks'][$num][$f2][$x3][$f3."_delete"]) && $_POST['blocks'][$num][$f2][$x3][$f3."_delete"]==1){
																	unset($b[$f2][$x3][$f3."_delete"]);
																	$b[$f2][$x3][$f3] = '';
																}
																
															}
														}
													}										
													if($field3['type']=="file"){
														foreach($_FILES['blocks']['name'][$num][$f2] as $x4=>$field4){
															if(isset($_FILES[$f]) && $_FILES['blocks']['error'][$num][$f2][$x3][$f3]==0){
																$b[$f2][$x4][$f3] = UploadedFile::getInstanceByName($f.'['.$num.']['.$f2.']['.$x4.']['.$f3.']');
																if(isset($b[$f2][$x4][$f3])){
																	$b[$f2][$x4][$f3] = Image::upload($b[$f2][$x4][$f3], $module);
																}
															}
															if(isset($_POST['blocks'][$num][$f2][$x4][$f3."_delete"]) && $_POST['blocks'][$num][$f2][$x4][$f3."_delete"]==1){
																unset($b[$f2][$x4][$f3."_delete"]);
																$b[$f2][$x4][$f3] = '';
															}
															
														}
													}
													
													if($field3['type']=="blocks"){
														foreach($field3['fields'] as $f4=>$field4){
															if($field4['type']=="image"){
																if (isset($_FILES['blocks']['name'][$num][$f2])) {
																	
																	foreach ($_FILES['blocks']['name'][$num][$f2] as $x3=>$ff) {
																		if (isset($_FILES['blocks']['name'][$num][$f2][$x3][$f3])) {
																			foreach($_FILES['blocks']['name'][$num][$f2][$x3][$f3] as $x4=>$field5){
																				if(isset($_FILES[$f]) && $_FILES['blocks']['error'][$num][$f2][$x3][$f3][$x4][$f4]==0){
																					
																					$b[$f2][$x3][$f3][$x4][$f4] = UploadedFile::getInstanceByName($f.'['.$num.']['.$f2.']['.$x3.']['.$f3.']['.$x4.']['.$f4.']');
																					if(isset($b[$f2][$x3][$f3][$x4][$f4])){
																						$b[$f2][$x3][$f3][$x4][$f4] = Image::upload($b[$f2][$x3][$f3][$x4][$f4], $module);
																					}
																				}
																				if(isset($_POST['blocks'][$num][$f2][$x3][$f3][$x4][$f4."_delete"]) && $_POST['blocks'][$num][$f2][$x3][$f3][$x4][$f4."_delete"]==1){
																					unset($b[$f2][$x3][$f3][$x4][$f4."_delete"]);
																					$b[$f2][$x3][$f3][$x4][$f4] = '';
																				}
																				
																			}
																		}
																	}
																}
															}
														}
													}
													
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

			return $this->render('@yii/bolt/views/module/create', [
				'config' => $config,
				'model' => $model,
			]);
		}
	}

	public function actionEdit($id)
	{
		$model = pages::findOne($id);
		$config = pages::getConfig();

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
					->orderBy('mobile_num, order_num')
					->all();
					
				$x=0;
				foreach($data as $d){					
					\Yii::$app->db->createCommand()->update('pages_blocks', ['mobile_num' => $x], 'id = '.$d['id'])->execute();
					
					$x++;
				}
				
				$data = (new \yii\db\Query())
					->select('*')
					->from($field['table'])
					->where(['id_item' => $id])
					->orderBy('order_num')
					->all();

				foreach($data as $d){
					$config['fields'][$f]['actual'][$d['id']]=$d;
				}
				
				foreach ($field['blocks'] as $v2=>$var2) {
					foreach ($var2['fields'] as $f2=>$field2) {
						if($field2['type']=="select" && isset($field2['table']) && $field2['table']!=""){
							$data = (new \yii\db\Query())
								->select('id, name')
								->from($field2['table'])
								->orderBy('name, id desc')
								->all();
			
							$config['fields'][$f]['blocks'][$v2]['fields'][$f2]['options'] = array();
							if(isset($field2['empty']) && $field2['empty'])
								$config['fields'][$f]['blocks'][$v2]['fields'][$f2]['options'][0]="&mdash;";
							foreach($data as $d){
								$config['fields'][$f]['blocks'][$v2]['fields'][$f2]['options'][$d['id']]=$d['name'];
							}
							
						}
					}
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
								if($num!='000' && $num!='999'){
									$type=$b['type'];
									unset($b['type']);
									
									$hidden=$b['hidden'];
									unset($b['hidden']);
									
									$mobile_num = $x;
									if (isset($b['mobile_num'])) {
										$mobile_num=$b['mobile_num'];
										unset($b['mobile_num']);
									}
									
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
										if($field2['type']=="file"){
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
										if($field2['type']=="blocks"){
											foreach($field2['fields'] as $f3=>$field3){
												if($field3['type']=="image"){
													if (isset($_FILES['blocks']['name'][$num][$f2])) {
														foreach ($_FILES['blocks']['name'][$num][$f2] as $x3=>$ff) {
														
															if(isset($_FILES[$f]) && $_FILES[$f]['error'][$num][$f2][$x3][$f3]==0){
																$b[$f2][$x3][$f3] = UploadedFile::getInstanceByName($f.'['.$num.']['.$f2.']['.$x3.']['.$f3.']');
																if(isset($b[$f2][$x3][$f3])){
																	$b[$f2][$x3][$f3] = Image::upload($b[$f2][$x3][$f3], $module);
																}
															}
					
															if(isset($_POST['blocks'][$num][$f2][$x3][$f3."_delete"]) && $_POST['blocks'][$num][$f2][$x3][$f3."_delete"]==1){
																unset($b[$f2][$x3][$f3."_delete"]);
																$b[$f2][$x3][$f3] = '';
															}
															
														}
													}
												}										
												if($field3['type']=="file"){
													if (isset($_FILES['blocks']['name'][$num][$f2])) {
														foreach ($_FILES['blocks']['name'][$num][$f2] as $x3=>$ff) {
														
															if(isset($_FILES[$f]) && $_FILES[$f]['error'][$num][$f2][$x3][$f3]==0){
																$b[$f2][$x3][$f3] = UploadedFile::getInstanceByName($f.'['.$num.']['.$f2.']['.$x3.']['.$f3.']');
																if(isset($b[$f2][$x3][$f3])){
																	$b[$f2][$x3][$f3] = Image::upload($b[$f2][$x3][$f3], $module);
																}
															}
					
															if(isset($_POST['blocks'][$num][$f2][$x3][$f3."_delete"]) && $_POST['blocks'][$num][$f2][$x3][$f3."_delete"]==1){
																unset($b[$f2][$x3][$f3."_delete"]);
																$b[$f2][$x3][$f3] = '';
															}
															
														}
													}
												}
												
												if($field3['type']=="blocks"){
													foreach($field3['fields'] as $f4=>$field4){
														if($field4['type']=="image"){
															if (isset($_FILES['blocks']['name'][$num][$f2])) {
																
																foreach ($_FILES['blocks']['name'][$num][$f2] as $x3=>$ff) {
																	if (isset($_FILES['blocks']['name'][$num][$f2][$x3][$f3])) {
																		foreach($_FILES['blocks']['name'][$num][$f2][$x3][$f3] as $x4=>$field5){
																			if(isset($_FILES[$f]) && $_FILES['blocks']['error'][$num][$f2][$x3][$f3][$x4][$f4]==0){
																				
																				$b[$f2][$x3][$f3][$x4][$f4] = UploadedFile::getInstanceByName($f.'['.$num.']['.$f2.']['.$x3.']['.$f3.']['.$x4.']['.$f4.']');
																				if(isset($b[$f2][$x3][$f3][$x4][$f4])){
																					$b[$f2][$x3][$f3][$x4][$f4] = Image::upload($b[$f2][$x3][$f3][$x4][$f4], $module);
																				}
																			}
																			if(isset($_POST['blocks'][$num][$f2][$x3][$f3][$x4][$f4."_delete"]) && $_POST['blocks'][$num][$f2][$x3][$f3][$x4][$f4."_delete"]==1){
																				unset($b[$f2][$x3][$f3][$x4][$f4."_delete"]);
																				$b[$f2][$x3][$f3][$x4][$f4] = '';
																			}
																			
																		}
																	}
																}
															}
														}
													}
												}
												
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
										'mobile_num' => $mobile_num,
										'order_num' => $x
										])->execute();
	
									$x++;
								}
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

	public function actionDelete($id)
	{
		if(($model = pages::findOne($id))){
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
		return $this->changeHidden($id, pages::STATUS_ON);
	}

	public function actionOff($id)
	{
		return $this->changeHidden($id, pages::STATUS_OFF);
	}
}