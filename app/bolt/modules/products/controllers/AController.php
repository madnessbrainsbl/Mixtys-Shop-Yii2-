<?php
namespace yii\bolt\modules\products\controllers;

use Yii;
use yii\bolt\behaviors\SortableController;
use yii\bolt\behaviors\StatusController;
use yii\bolt\components\actions\Sortable;
use yii\bolt\components\Controller;
use yii\bolt\helpers\Image;
use yii\bolt\helpers\Upload;
use yii\bolt\models\Categories;
use yii\bolt\models\Colors;
use yii\bolt\models\Sizes;
use yii\bolt\models\Types;
use yii\bolt\models\UploadImage;
use yii\bolt\modules\products\models\products;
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
				'modelClass' => products::className(),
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
				'model' => products::className()
			],
			[
				'class' => StatusController::className(),
				'model' => products::className()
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

		$config = products::getConfig();
		foreach($config['list'] as $f=>$field){
			if($field['type']=="select" && isset($field['table']) && $field['table']!=""){
				$data = (new \yii\db\Query())
				->select('id, name')
				->from($field['table'])
				->orderBy('name, id desc')
				->all();

				$config['list'][$f]['options']=array();
				if(isset($field['empty']) && $field['empty'])
					$config['list'][$f]['options'][0]="&mdash;";
				foreach($data as $d){
					$config['list'][$f]['options'][$d['id']]=$d['name'];
				}
			}
		}
		
		$query = products::find()->where(['is_new' => 0]);
		if (isset($_GET['search']) && $_GET['search'] != "") {
			$words = explode(" ", $_GET['search']);
			foreach ($words as $w) {
				$query = $query->andWhere([
					'OR',
					['like', 'name', $w],
					['like', 'article', $w],
				]);
			}
		}

		$onpage=1000;
		if($config['onpage']>0) $onpage=$config['onpage'];

		$data = new ActiveDataProvider([
			'query' => $query
				->orderBy('order_num'),
			'pagination' => [
				'pageSize' => $onpage,
			],
		]);
		
		return $this->render('list', [
			'config' => $config,
			'data' => $data,
			'sort' => $sort
		]);
	}
	
	public function actionSort()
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

		$config = products::getConfig();
		foreach($config['list'] as $f=>$field){
			if($field['type']=="select" && isset($field['table']) && $field['table']!=""){
				$data = (new \yii\db\Query())
				->select('id, name')
				->from($field['table'])
				->orderBy('name, id desc')
				->all();

				$config['list'][$f]['options']=array();
				if(isset($field['empty']) && $field['empty'])
					$config['list'][$f]['options'][0]="&mdash;";
				foreach($data as $d){
					$config['list'][$f]['options'][$d['id']]=$d['name'];
				}
			}
		}
		
		$query = products::find()->where(['is_new' => 0]);
		if (isset($_GET['search']) && $_GET['search'] != "") {
			$words = explode(" ", $_GET['search']);
			foreach ($words as $w) {
				$query = $query->andWhere([
					'OR',
					['like', 'name', $w],
					['like', 'article', $w]
				]);
			}
		}

		$onpage=1000;
		if($config['onpage']>0) $onpage=$config['onpage'];

		$data = new ActiveDataProvider([
			'query' => $query
				->orderBy('order_num'),
			'pagination' => [
				'pageSize' => $onpage,
			],
		]);
		
		return $this->render('sort', [
			'config' => $config,
			'data' => $data,
			'sort' => $sort
		]);
	}
	
	public function actionNew()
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

		$config = products::getConfig();
		foreach($config['list'] as $f=>$field){
			if($field['type']=="select" && isset($field['table']) && $field['table']!=""){
				$data = (new \yii\db\Query())
				->select('id, name')
				->from($field['table'])
				->orderBy('name, id desc')
				->all();

				$config['list'][$f]['options']=array();
				if(isset($field['empty']) && $field['empty'])
					$config['list'][$f]['options'][0]="&mdash;";
				foreach($data as $d){
					$config['list'][$f]['options'][$d['id']]=$d['name'];
				}
			}
		}
		
		$query = products::find();

		if (isset($_GET['search']) && $_GET['search'] != "") {
			$words = explode(" ", $_GET['search']);
			foreach ($words as $w) {
				$query = $query->andWhere([
					'OR',
					['like', 'name', $w],
					['like', 'article', $w],
				]);
			}
		}

		$onpage=500;
		if($config['onpage']>0) $onpage=$config['onpage'];

		$data = new ActiveDataProvider([
			'query' => $query
				->andWhere(['is_new' => 1])
				->orderBy('name'),
			'pagination' => [
				'pageSize' => $onpage,
			],
		]);
		
		return $this->render('list', [
			'config' => $config,
			'data' => $data,
			'sort' => $sort
		]);
	}

	public function actionCreate($slug = null)
	{
		$model = new products;
		$config = products::getConfig();
		
		// Load data for select/checkbox
		foreach($config['fields'] as $f=>$field){
			if($field['type']=="select" && isset($field['table']) && $field['table']!=""){
				$data = (new \yii\db\Query())
				->select('*')
				->from($field['table'])
				->orderBy('name, id desc')
				->all();

				$config['fields'][$f]['options']=array();
				if(isset($field['empty']) && $field['empty'])
					$config['fields'][$f]['options'][0]="&mdash;";
				foreach($data as $d){
					$config['fields'][$f]['options'][$d['id']] = $d['name'];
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
		$model = products::findOne($id);
		$config = products::getConfig();
		
		$product = Products::find()->where(['id'=>$model['id']])->one();
        $images = UploadImage::find()->where(['product_id'=>$model['id']])->orderBy('order_num')->all();
        $product->image = '';
        $product->image_hover = '';
        
        $x=0;
        foreach ($images as $img) {
            $img->order_num = $x;
            $img->save();
            if ($x==0) {
	            $product->image = $img->image;
            }
            if ($x==1) {
	            $product->image_hover = $img->image;
            }
            $x++;
        }
        $product->save();
		
		if($model === null){
			$this->flash('error', Yii::t('bolt', 'Not found'));
			return $this->redirect(['/admin/'.$this->module->id]);
		}

		// Load data for select/checkbox
		foreach($config['fields'] as $f=>$field){
			if($field['type']=="select" && isset($field['table']) && $field['table']!=""){
				if ($field['table'] == "sizes") {
					$data = (new \yii\db\Query())
						->select('name, name as id')
						->from('sizes')
						->where(['product_id' => $product['id']])
						->orderBy('id')
						->all();
				} else {
					$data = (new \yii\db\Query())
						->select('*')
						->from($field['table'])
						->orderBy('name, id desc')
						->all();
				}

				$config['fields'][$f]['options']=array();
				if(isset($field['empty']) && $field['empty'])
					$config['fields'][$f]['options'][0]="&mdash;";
				foreach($data as $d){
					$config['fields'][$f]['options'][$d['id']] = $d['name'];
				}
			}
			if($field['type']=="checkbox" && isset($field['options_table']) && $field['options_table']!=""){
				$data = (new \yii\db\Query())
				->select('id, name')
				->from($field['options_table'])
				->where([/* 'category_id' => $model['category_id'],  */'hidden'=>0])
				->andWhere(['!=', 'id', $model['id']])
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
				
				$model->is_new = 0;
				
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
	
	public function actionImageSort() 
    {
		$from = $_POST['from'];
		$to = $_POST['to'];
		$product = $_POST['product'];
		
		$image = UploadImage::find()->where(['product_id'=>$product, 'order_num'=>$from])->one();
		
		if ($from > $to) {
			\Yii::$app->db->createCommand()
			    ->update(UploadImage::tableName(), ['order_num' => new \yii\db\Expression('order_num + 1')], 'order_num >= '.$to)
			    ->execute();
		} else {
			\Yii::$app->db->createCommand()
			    ->update(UploadImage::tableName(), ['order_num' => new \yii\db\Expression('order_num - 1')], 'order_num <= '.$to)
			    ->execute();
		}
		
		$image->order_num = $to;
		$image->save();
		

		// Product image
        $product = Products::find()->where(['id'=>$product])->one();
        $images = UploadImage::find()->where(['product_id' => $product])->orderBy('order_num')->all();
        $product->image = '';
        $product->image_hover = '';
        
        $x=0;
        foreach ($images as $img) {
            $img->order_num = $x;
            $img->save();
            if ($x==0) {
	            $product->image = $img->image;
            }
            if ($x==1) {
	            $product->image_hover = $img->image;
            }
            $x++;
        }
        $product->save();
		
		return 'success';
	}
	
	public function actionImageDelete()
    {
		$file = $_POST['file'];
		
		$model = UploadImage::find()->where(['image'=>$file])->one();
		@unlink($_SERVER['DOCUMENT_ROOT'].$file);
		$model->delete();
		
		// Product image
        $product = Products::find()->where(['id'=>$_GET['product']])->one();
        $images = UploadImage::find()->where(['product_id'=>$_GET['product']])->orderBy('order_num')->all();
        $product->image = '';
        $product->image_hover = '';
        
        $x=0;
        foreach ($images as $img) {
            $img->order_num = $x;
            $img->save();
            if ($x==0) {
	            $product->image = $img->image;
            }
            if ($x==1) {
	            $product->image_hover = $img->image;
            }
            $x++;
        }
        $product->save();
		
		return 'success';
	}
	
	public function actionImageUpload()
    {
	    $module=str_replace("_", "", $this->module->id);
        $model = new UploadImage();

        if (Yii::$app->request->isPost) {
	        $model->image = Image::upload(UploadedFile::getInstanceByName('file'), 'catalog', 2000);
	        $model->order_num = UploadImage::find()->where(['product_id'=>$_GET['product']])->orderBy('order_num')->count();
            $model->product_id = (int)$_GET['product'];
            $model->save();
            
            // Product image
            $product = Products::find()->where(['id'=>$_GET['product']])->one();
            $images = UploadImage::find()->where(['product_id'=>$_GET['product']])->orderBy('order_num')->all();
            $product->image = '';
            $product->image_hover = '';
            
            $x=0;
            foreach ($images as $img) {
	            $img->order_num = $x;
	            $img->save();
	            if ($x==0) {
		            $product->image = $img->image;
	            }
	            if ($x==1) {
		            $product->image_hover = $img->image;
	            }
	            $x++;
            }
            $product->save();
            
            return json_encode(array( 'success' => 200,
				'path' => $model->image,
			));
        }

        Yii::$app->response->setStatusCode(400);
        return 'error';
    }

	public function actionDelete($id)
	{
		if(($model = products::findOne($id))){
			$model->delete();
		} else {
			$this->error = Yii::t('bolt', 'Not found');
		}
		return $this->formatResponse(Yii::t('bolt', 'Entry deleted'));
	}

	public function actionUp($id)
	{
		return $this->move($id, 'up', ['category_id' => $_GET['category']]);
	}

	public function actionDown($id)
	{
		return $this->move($id, 'down', ['category_id' => $_GET['category']]);
	}

	public function actionOn($id)
	{
		return $this->changeHidden($id, products::STATUS_ON);
	}

	public function actionOff($id)
	{
		return $this->changeHidden($id, products::STATUS_OFF);
	}
}