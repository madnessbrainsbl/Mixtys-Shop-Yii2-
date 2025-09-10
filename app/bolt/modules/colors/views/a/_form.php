<?php

use yii\bolt\helpers\Image;
use yii\bolt\models\UploadImage;
use yii\bolt\modules\colors\models\colors;
use yii\bolt\modules\colors\models\colorsref;
use yii\bolt\widgets\Redactor;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

$asset = \yii\bolt\assets\RedactorAsset::register($this);

$action = $this->context->action->id;
$module = str_replace("_","",$this->context->module->id);

if ($module =="products"){
$images = UploadImage::find()->where(['product_id'=>$model->id])->orderBy('order_num')->all();	
?>
<div style="display: none;" id="imagesList">
<?foreach ($images as $img){?>
	<div class="imageItem" data-image="<?=$img['image']?>" data-id="<?=$img['id']?>" data-thumb="<?=Image::thumb($img['image'], 120, 120)?>"></div>
<?}?>
</div>
<form action="/admin/products/a/image-upload?product=<?=$model->id?>" enctype="multipart/form-data" method="post" id="dropzone" data-product="<?=$model->id?>">
	<div class="fallback">
		<input type="file" name="file" multiple />
	</div>
</form>
<?}?>
<?php $form = ActiveForm::begin([
    'options' => ['class' => 'model-form', 'enctype' => 'multipart/form-data']
]); ?>
<div class="panel">
<?
$grid_start=false;

foreach($config['fields'] as $f=>$field){
	if(isset($field['grid']) && $field['grid']){
		$field['size']=12;
		
		if(!$grid_start){
			echo'<div class="row">';
		}
		echo'<div class="col-sm">';
	}

	if($field['type']=="slug" && $config['slug']=="manual"){
		$class="size12";
		if(isset($field['size'])) $class="size".$field['size'];
		$prepend="";
		if(isset($field['prepend'])) $prepend='<div class="input-group-prepend"><span class="input-group-text">'.$field['prepend'].'</span></div>';
		$append="";
		if(isset($field['append'])) $append='<div class="input-group-append"><span class="input-group-text">'.$field['append'].'</span></div>';
		$hint="";
		if(isset($field['hint'])) $hint=$field['hint'];
		
		echo $form->field($model, $f, ['template'=>'{label}<div class="input-group">'.$prepend.'{input}'.$append.'</div>{hint}{error}'])->textInput(['class'=>'form-control '.$class])->hint($hint);
	}

	if($field['type']=="title"){
		
		echo '</div><h2>'.$field['title'].'</h2><div class="panel">';
	}

	if($field['type']=="colors"){
		echo '
		<div class="form-group field-categories-name_content">
			<label class="control-label" for="'.$f.'">'.$field['title'].'</label>
			<div class="input-group">
		';
		
		$refs = [];
		if ($action == "edit") {
			foreach (colorsref::find()
				->where([
					'OR', 
					'color_id' => $model->id,
					'ref_id' => $model->id,
				])
				->all() as $r) {
				if ($r['color_id'] == $model->id) {
					$refs[] = $r['ref_id'];
				} else {
					$refs[] = $r['color_id'];
				}
			}
		}
		
		foreach (colors::find()->orderBy('name')->all() as $c) {
			echo '<label style="width:200px;display:inline-block;">';
			echo '<div style="width:10px;height:10px;border-radius:50%;border:1px solid #ccc;display:inline-block;margin-right:5px;background:#'.$c['color'].'"></div>';
			echo '<input type="checkbox" name="ref[]"'.((in_array($c['id'], $refs))?' checked':'').' value="'.$c['id'].'" /> ';
			echo $c['name']."<br/>";
			echo '</label>';
		}
		
		echo '
			</div>
		</div>
		';	
	}

	if($field['type']=="text"){
		$class="size12";
		if(isset($field['size'])) $class="size".$field['size'];
		$prepend="";
		if(isset($field['prepend'])) $prepend='<div class="input-group-prepend"><span class="input-group-text">'.$field['prepend'].'</span></div>';
		$append="";
		if(isset($field['append'])) $append='<div class="input-group-append"><span class="input-group-text">'.$field['append'].'</span></div>';
		$hint="";
		if(isset($field['hint'])) $hint=$field['hint'];
		
		if (@$field['languages']) {
			$values = unserialize($model->$f);
			foreach (Yii::$app->urlManager->languages as $language) {
				echo '
				<div class="form-group field-categories-name_content">
					<label class="control-label" for="'.$f.'-'.$language.'">'.$field['title'].' ('.$language.')</label>
					<div class="input-group">
						<input type="text" id="'.$f.'-'.$language.'" value="'.$values[$language].'" class="form-control size12" name="'.$f.'['.$language.']">
					</div>
				</div>
				';
			}
		} else {
			echo $form->field($model, $f, ['template'=>'{label}<div class="input-group">'.$prepend.'{input}'.$append.'</div>{hint}{error}'])->textInput(['class'=>'form-control '.$class])->hint($hint);
		}
	}
	if($field['type']=="textarea"){
		$class="size12";
		if(isset($field['size'])) $class="size".$field['size'];
		$hint="";
		if(isset($field['hint'])) $hint=$field['hint'];
		
		if (@$field['languages']) {
			$values = unserialize($model->$f);
			foreach (Yii::$app->urlManager->languages as $language) {
				echo '
				<div class="form-group field-categories-name_content">
					<label class="control-label" for="'.$f.'-'.$language.'">'.$field['title'].' ('.$language.')</label>
					<div class="input-group">
						<textarea type="text" id="'.$f.'-'.$language.'" class="form-control size12" name="'.$f.'['.$language.']">'.$values[$language].'</textarea>
					</div>
				</div>
				';
			}
		} else {
			echo $form->field($model, $f)->textarea(['class'=>'form-control '.$class])->hint($hint);
		}
	}
	if($field['type']=="redactor"){
		echo $form->field($model, $f)->widget(Redactor::className(),[
		    'options' => [
		        'imageUpload' => Url::to(['/admin/redactor/upload', 'dir' => 'pages']),
		        'fileUpload' => Url::to(['/admin/redactor/upload', 'dir' => 'pages']),
		        'plugins' => ['fullscreen'],
		        'linebreaks' => true
		    ]
		]);
	}
	if($field['type']=="select"){
		$class="size12";
		if(isset($field['size'])) $class="size".$field['size'];
		
		echo'
			<div class="form-group">
				<label for="exampleInputEmail1">'.$field['title'].'</label>
				<select class="custom-select '.$class.'" name="'.$module.'['.$f.']">
		';
		if(sizeof($field['options'])>0){
			foreach($field['options'] as $opt_id=>$opt_name){
				$selected=false;
				if(isset($model->$f) && $model->$f==$opt_id) $selected=true;
				echo'<option value="'.$opt_id.'"'.(($selected)?' selected="selected"':'').'>'.$opt_name.'</option>';
			}
		}
		echo'
				</select>
			</div>
		';
	}
	if($field['type']=="checkbox"){
		echo'
			<div class="form-group">
				<label for="exampleInputEmail1">'.$field['title'].'</label>
				<div class="row labels-list">
		';
		if(sizeof($field['options'])>0){
			$x=0;
			foreach($field['options'] as $opt_id=>$opt_name){
				$checked=false;
				if(isset($field['options_active']) && in_array($opt_id, $field['options_active'])) $checked=true;
				
				echo'<div class="col-3">';
				echo'<div class="custom-control custom-checkbox">';
				echo'<input class="custom-control-input" name="'.$module.'['.$f.'][]" value="'.$opt_id.'" type="checkbox"'.(($checked)?' checked="checked"':'').' id="'.$f.$opt_id.'">';
				echo'<label class="custom-control-label" for="'.$f.$opt_id.'">'.$opt_name.'</label>';
				echo'</div>';
				echo'</div>';
				$x++;
				if($x==4){$x=0;echo'</div><div class="row labels-list">';}
			}
		}
		echo'
				</div>
			</div>
		';
	}
	if($field['type']=="image"){
		$class="size6";
		if(isset($field['size'])) $class="size".$field['size'];
		$hint="";
		if(isset($field['hint'])) $hint=$field['hint'];
		
		echo $form->field($model, $f, ['template'=>'{label}<div class="custom-file '.$class.'">{input}<label class="custom-file-label" for="customFile">Choose file</label>{hint}</div>'])->fileInput($options = [
			'class'=>'custom-file-input'
		])->hint($hint);
		
		if($model->$f){
	   	echo '
	      <div class="form-group '.$class.'">
	       	<img src='.Image::thumb($model->$f, 600).' />
	      </div>
		    <div class="form-group">
	        <div class="custom-control custom-checkbox">
            <input class="custom-control-input" name="'.$module.'['.$f.'_delete]" type="checkbox" id="image_'.$f.'" value="1" />
            <label class="custom-control-label" for="image_'.$f.'">Удалить изображение</label>
          </div>
        </div>';
	  }
	}
	
	if($field['type']=="file"){
		$class="size6";
		if(isset($field['size'])) $class="size".$field['size'];
		$hint="";
		if(isset($field['hint'])) $hint=$field['hint'];
		
		echo $form->field($model, $f, ['template'=>'{label}<div class="custom-file '.$class.'">{input}<label class="custom-file-label" for="customFile">Choose file</label>{hint}</div>'])->fileInput($options = [
			'class'=>'custom-file-input'
		])->hint($hint);
		if($model->$f){
	        echo '
	        <div class="form-group">
	        	<a href="'.$model->$f.'" target="_blank">'.$model->$f.'</a>
	        </div>
		    <div class="form-group">
		        <div class="custom-control custom-checkbox">
	                <input class="custom-control-input" name="'.$module.'['.$f.'_delete]" type="checkbox" id="image_'.$f.'" value="1" />
	                <label class="custom-control-label" for="image_'.$f.'">Удалить файл</label>
	            </div>
            </div>';
	    }
	}

/*
	if($field['type']=="image"){
		if($model->image){
			echo $form->field($model, $f, ['template'=>'{label}<div class="slim"><img src="'.$model->image.'" />{input}</div>'])->fileInput();
		}else{
			echo $form->field($model, $f, ['template'=>'{label}<div class="slim">{input}</div>'])->fileInput();
		}
	}
*/
	if($field['type']=="date"){
		echo $form->field($model, $f)->textInput(['data-toggle'=>'datepicker']);
	}
	if($field['type']=="blocks"){
		echo'</div>';
		echo'<h2>'.$field['title'].'</h2>';
		
		// Add blocks template
		$addblock='
		<div class="row addblock-openmodal" role="group">
			<div class="col-5"><hr/></div>
		    <div class="col dropup text-center">
			    <button type="button" class="btn btn-round btn-success addmodal" data-toggle="modal" data-target="#'.$f.'modal">
			    	<i class="fas fa-plus"></i>
			    </button>
			</div>
		    <div class="col-5"><hr/></div>
		</div>
		';
		
		// Add blocks button
		echo $addblock;
		
		// Add blocks modal
		echo '
		<div class="modal fade" id="'.$f.'modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
		  <div class="modal-dialog modal-dialog-centered" role="document">
		    <div class="modal-content">
		      <div class="modal-header">
		        <h5 class="modal-title" id="exampleModalLongTitle">Add block</h5>
		        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
		          <span aria-hidden="true">&times;</span>
		        </button>
		      </div>
		      <div class="modal-body">
			  	<div class="row">
			  	';
		foreach($field['blocks'] as $b=>$block){
			echo'<div class="col-sm-3"><div class="block-icon"><a href="#" class="addblock" data-area="blocks_'.$f.'" data-template="'.$f.'_'.$b.'"><span class="icon"><i class="fa fa-'.$block['icon'].'"></i></span><span class="name">'.$block['title'].'</span></a></div></div>';
		}     
		echo'
				</div>
		      </div>
		    </div>
		  </div>
		</div>';
		
		// Sort blocks modal
		echo '
		<div class="modal fade" id="'.$f.'modal-sort" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
		  <div class="modal-dialog modal-dialog-centered" role="document">
		    <div class="modal-content">
		      <div class="modal-header">
		        <h5 class="modal-title" id="exampleModalLongTitle">Сортировка блоков</h5>
		        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
		          <span aria-hidden="true">&times;</span>
		        </button>
		      </div>
		      <div class="modal-body"></div>
		      <div class="modal-footer">
		      	<button type="button" class="btn btn-primary save-sort">Сортировать</button>
			  	<button type="button" class="btn btn-secondary" data-dismiss="modal">Отменить</button>
		      </div>
		    </div>
		  </div>
		</div>';
		
		// Mobile sort blocks modal
		echo '
		<div class="modal fade" id="'.$f.'modal-sort-mobile" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
		  <div class="modal-dialog modal-dialog-centered" role="document">
		    <div class="modal-content">
		      <div class="modal-header">
		        <h5 class="modal-title" id="exampleModalLongTitle">Сортировка моб. блоков</h5>
		        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
		          <span aria-hidden="true">&times;</span>
		        </button>
		      </div>
		      <div class="modal-body"></div>
		      <div class="modal-footer">
		      	<button type="button" class="btn btn-primary save-sort-mobile">Сортировать</button>
			  	<button type="button" class="btn btn-secondary" data-dismiss="modal">Отменить</button>
		      </div>
		    </div>
		  </div>
		</div>';
		
		// Actual blocks
		echo'<div id="blocks_'.$f.'" class="blocks">';
		
		if(isset($field['actual']) && sizeof($field['actual'])>0){
			foreach($field['actual'] as $b=>$block){
				$grid_start=false;
				
				echo'<div id="'.$f.'_'.$block['type'].'_'.$b.'" class="block" data-icon="'.$field['blocks'][$block['type']]['icon'].'" data-title="'.$field['blocks'][$block['type']]['title'].'">';
				echo'<div class="panel">';
				echo'<input type="hidden" name="'.$f.'['.$b.'][type]" value="'.$block['type'].'">';
				echo'<input type="hidden" class="mobile_num" name="'.$f.'['.$b.'][mobile_num]" value="'.$block['mobile_num'].'">';
				echo'<input type="hidden" class="hidden_input" name="'.$f.'['.$b.'][hidden]" value="'.$block['hidden'].'">';
				echo'<div class="panel-header">';
				echo'<h3>'.$field['blocks'][$block['type']]['title'].'</h3>';
				echo'<div class="actions">';
				echo'<a href="#" class="sort_block_mobile btn btn-round btn-light" data-toggle="modal" data-target="#'.$f.'modal-sort-mobile"><i class="fa fa-mobile"></i></a>';
				echo'<a href="#" class="sort_block btn btn-round btn-light" data-toggle="modal" data-target="#'.$f.'modal-sort"><i class="fa fa-desktop"></i></a>';
				echo'<a href="#" class="on_block btn btn-round btn-light"'.(($block['hidden']==0)?' style="display:none;"':'').'><i class="fa fa-eye-slash"></i></a>';
				echo'<a href="#" class="off_block btn btn-round btn-light"'.(($block['hidden']==1)?' style="display:none;"':'').'><i class="fa fa-eye"></i></a>';
				echo'<a href="#" class="del_block btn btn-round btn-light"><i class="fa fa-times"></i></a>';
				echo'</div>';
				echo'</div>';
				
				foreach($field['blocks'][$block['type']]['fields'] as $f2=>$field2){
					$id=$f.'_'.$block['type'].'_'.$f2.'_'.$b;
					$name=$f.'['.$b.']['.$f2.']';
					$name_delete=$f.'['.$b.']['.$f2.'_delete]';
					$data=unserialize($block['content']);
					
					if(isset($field2['grid']) && $field2['grid']){
						$field2['size']=12;
						
						if(!$grid_start){
							echo'<div class="row">';
						}
						echo'<div class="col-sm">';
					}
					
					if($field2['type']=="text"){
						$value="";
						if(isset($data[$f2])) $value=$data[$f2];
						
						echo'
							<div class="form-group">
								<label class="control-label" for="'.$id.'">'.$field2['title'].'</label>
								<div class="input-group">
									<input type="text" id="'.$id.'" class="form-control size12" name="'.$name.'" value="'.$value.'" />
								</div>
							</div>
						';
					}
					if($field2['type']=="textarea"){
						$value="";
						if(isset($data[$f2])) $value=$data[$f2];
						
						echo'
							<div class="form-group">
								<label class="control-label" for="'.$id.'">'.$field2['title'].'</label>
								<div class="input-group">
									<textarea id="'.$id.'" class="form-control size12" name="'.$name.'">'.$value.'</textarea>
								</div>
							</div>
						';
					}
					if($field2['type']=="select"){
						$class="size12";
						if(isset($field2['size'])) $class="size".$field2['size'];
						
						$value="";
						if(isset($data[$f2])) $value=$data[$f2];
						
						echo'
							<div class="form-group">
								<label for="exampleInputEmail1">'.$field2['title'].'</label>
								<select class="custom-select '.$class.'" name="'.$name.'">
						';
						if(sizeof($field2['options'])>0){
							foreach($field2['options'] as $opt_id=>$opt_name){
								$selected=false;
								if($value==$opt_id) $selected=true;
								echo'<option value="'.$opt_id.'"'.(($selected)?' selected="selected"':'').'>'.$opt_name.'</option>';
							}
						}
						echo'
								</select>
							</div>
						';
					}
					if($field2['type']=="blocks"){
						// Add sub blocks template
						$addsubblock='
						<div class="row addblock-openmodal" role="group">
							<div class="col-5"><hr/></div>
						    <div class="col dropup text-center">
							    <button type="button" class="btn btn-round btn-primary addsubblock" data-template="'.$f.'_'.$block['type'].'_'.$f2.'" data-area="">
							    	<i class="fas fa-plus"></i>
							    </button>
							</div>
						    <div class="col-5"><hr/></div>
						</div>
						';
		
						$value="";
						if(isset($data[$f2])) $value=$data[$f2];
						echo'
							<div class="form-group">
								<label class="control-label" for="'.$id.'">'.$field2['title'].'</label>
								<div class="subblocks">
									<div class="subblock">
						';
						echo $addsubblock;
						echo'
									</div>
						';
						if($value!=''){
							$x2=0;
							foreach($value as $v){
								echo'<div class="subblock subblock2">';
								echo'<div class="subpanel">';
								echo'<div class="actions">';
								echo'<a href="#" class="sort_subblock btn btn-round btn-light"><i class="fa fa-sort"></i></a>';
								echo'<a href="#" class="del_subblock btn btn-round btn-light"><i class="fa fa-times"></i></a>';
								echo'</div>';
								
								foreach($field2['fields'] as $f3=>$field3){
									$id=$f.'_'.$b.'-'.$f2.'-'.$f3;
									$name=$f.'['.$b.']['.$f2.']['.$x2.']['.$f3.']';
									$delete=$f.'['.$b.']['.$f2.']['.$x2.']['.$f3.'_delete]';
									$value=@$v[$f3];
									
									if($field3['type']=="text"){
										echo'<div class="form-group"><label class="control-label" for="'.$id.'">'.$field3['title'].'</label><div class="input-group"><input type="text" id="'.$id.'" class="form-control size12" name="'.$name.'" value="'.$value.'"></div></div>';
									}
									if($field3['type']=="textarea"){
										echo'<div class="form-group"><label class="control-label" for="'.$id.'">'.$field3['title'].'</label><div class="input-group"><textarea id="'.$id.'" class="form-control size12" name="'.$name.'" value="">'.$value.'</textarea></div></div>';
									}
									if($field3['type']=="redactor"){
										echo'<div class="form-group"><label class="control-label" for="'.$id.'">'.$field3['title'].'</label><div class="input-group"><textarea id="'.$id.'" class="form-control size12 redactor" name="'.$name.'" value="">'.$value.'</textarea></div></div>';
									}
									if($field3['type']=="image"){
										echo'<div class="form-group"><label class="control-label" for="works-image">'.$field3['title'].'</label><div class="custom-file"><input type="hidden" name="'.$name.'" value="'.$value.'"><input type="file" id="'.$id.'" class="custom-file-input" name="'.$name.'" value=""><label class="custom-file-label" for="customFile">Choose file</label><div class="hint-block">'.$hint.'</div></div></div>';
										if($value!=""){
											echo '<div class="form-group"><a href="'.$value.'" target="_blank">'.$value.'</a></div><div class="form-group"><div class="custom-control custom-checkbox"><input class="custom-control-input" name="'.$delete.'" type="checkbox" id="image_'.$f.'" value="1" /><label class="custom-control-label" for="image_'.$f.'">Удалить файл</label></div></div>';
										}
									}
									if($field3['type']=="file"){
										echo'<div class="form-group"><label class="control-label" for="works-image">'.$field3['title'].'</label><div class="custom-file"><input type="hidden" name="'.$name.'" value="'.$value.'"><input type="file" id="'.$id.'" class="custom-file-input" name="'.$name.'" value=""><label class="custom-file-label" for="customFile">Choose file</label><div class="hint-block">'.$hint.'</div></div></div>';
										if($value!=""){
											echo '<div class="form-group"><a href="'.$value.'" target="_blank">'.$value.'</a></div><div class="form-group"><div class="custom-control custom-checkbox"><input class="custom-control-input" name="'.$delete.'" type="checkbox" id="image_'.$f.'" value="1" /><label class="custom-control-label" for="image_'.$f.'">Удалить файл</label></div></div>';
										}
									}
								}		
								echo'</div>';
								echo $addsubblock;
								echo'</div>';
								$x2++;
							}
						}
						echo'</div>';
						echo'</div>';
					}
					if($field2['type']=="redactor"){
                		$value="";
						if(isset($data[$f2])) $value=$data[$f2];
						
                		echo'<div class="form-group"><label class="control-label" for="'.$id.'">'.$field2['title'].'</label><div class="input-group"><textarea id="'.$id.'" class="form-control size12 redactor" name="'.$name.'" value="">'.$value.'</textarea></div></div>';
                	}
					if($field2['type']=="image"){
						$value="";
						if(isset($data[$f2])) $value=$data[$f2];
						$class="size6";
						if(isset($field2['size'])) $class="size".$field2['size'];
						$hint="";
						if(isset($field2['hint'])) $hint=$field2['hint'];
						
						echo'
							<div class="form-group">
								<label class="control-label" for="works-image">'.$field2['title'].'</label>
								<div class="custom-file '.$class.'">
									<input type="hidden" name="'.$name.'" value="'.$value.'">
									<input type="file" id="'.$id.'" class="custom-file-input" name="'.$name.'" value="">
									<label class="custom-file-label" for="customFile">Choose file</label>
									<div class="hint-block">'.$hint.'</div>
								</div>
							</div>
						';
						
						if($value!=""){
					    echo '
				        <div class="form-group '.$class.'">
				        	<img src='.Image::thumb($value, 600).' />
				        </div>
						    <div class="form-group">
				        	<div class="custom-control custom-checkbox">
		                <input class="custom-control-input" name="'.$name_delete.'" type="checkbox" id="'.$id.'_del" value="1" />
		                <label class="custom-control-label" for="'.$id.'_del">Удалить изображение</label>
			            </div>
		            </div>';
					  }
					}
					
					if(isset($field2['grid']) && $field2['grid']){
						if(!$grid_start) $grid_start=true;
						echo'</div>';
					}
					if(isset($field2['grid_end']) && $field2['grid_end']){
						if($grid_start){
							$grid_start=false;
						}
						echo'</div>';
					}
				}
				echo'</div>';
				echo $addblock;
				echo'</div>';
			}
		}
		
		echo'</div>';
		// Add blocks templates
		
		echo'<div>';
	}
	if(isset($field['grid']) && $field['grid']){
		if(!$grid_start) $grid_start=true;
		echo'</div>';
	}
	if(isset($field['grid_end']) && $field['grid_end']){
		if($grid_start){
			$grid_start=false;
		}
		echo'</div>';
	}
}
?>
</div>
<div class="btn-group">
<?= Html::submitButton(Yii::t('bolt','Save'), ['class' => 'btn btn-primary']) ?>
<?=($action=="edit")?Html::submitButton(Yii::t('bolt','Apply'), ['class' => 'btn btn-success', 'name'=>'apply']):'' ?>
</div>
<?php ActiveForm::end(); ?>
<?
foreach($config['fields'] as $f=>$field){
	if($field['type']=="blocks"){
		echo'
		<div class="blocks_template">';
		
		foreach($field['blocks'] as $b=>$block){
			foreach($block['fields'] as $f2=>$field2){
				if($field2['type']=="blocks"){
					// Add sub blocks template
					$addsubblock='
					<div class="row addblock-openmodal" role="group">
						<div class="col-5"><hr/></div>
					    <div class="col dropup text-center">
						    <button type="button" class="btn btn-round btn-primary addsubblock" data-template="'.$f.'_'.$b.'_'.$f2.'" data-area="">
						    	<i class="fas fa-plus"></i>
						    </button>
						</div>
					    <div class="col-5"><hr/></div>
					</div>
					';
					echo'<div id="'.$f.'_'.$b.'_'.$f2.'">';
					echo'<div class="newsubblock subblock2">';
					echo'<div class="subpanel">';
					echo'<div class="actions">';
					echo'<a href="#" class="sort_subblock btn btn-round btn-light"><i class="fa fa-sort"></i></a>';
					echo'<a href="#" class="del_subblock btn btn-round btn-light"><i class="fa fa-times"></i></a>';
					echo'</div>';
					
					foreach($field2['fields'] as $f3=>$field3){
						$id=$f.'_'.$b.'-'.$f2;
						$name=$f.'[999]['.$f2.'][000]['.$f3.']';
						$value="";
						
						if($field3['type']=="text"){
							echo'<div class="form-group"><label class="control-label" for="'.$id.'">'.$field3['title'].'</label><div class="input-group"><input type="text" id="'.$id.'" class="form-control size12" name="'.$name.'" value=""></div></div>';
						}
						if($field3['type']=="textarea"){
							echo'<div class="form-group"><label class="control-label" for="'.$id.'">'.$field3['title'].'</label><div class="input-group"><textarea id="'.$id.'" class="form-control size12" name="'.$name.'" value=""></textarea></div></div>';
						}
						if($field3['type']=="redactor"){
							echo'<div class="form-group"><label class="control-label" for="'.$id.'">'.$field3['title'].'</label><div class="input-group"><textarea id="'.$id.'" class="form-control redactor size12" name="'.$name.'" value=""></textarea></div></div>';
						}
						if($field3['type']=="image"){
							echo'<div class="form-group"><label class="control-label" for="works-image">'.$field3['title'].'</label><div class="custom-file"><input type="hidden" name="'.$name.'" value="'.$value.'"><input type="file" id="'.$id.'" class="custom-file-input" name="'.$name.'" value=""><label class="custom-file-label" for="customFile">Choose file</label><div class="hint-block">'.$hint.'</div></div></div>';
						}
						if($field3['type']=="file"){
							echo'<div class="form-group"><label class="control-label" for="works-image">'.$field3['title'].'</label><div class="custom-file"><input type="hidden" name="'.$name.'" value="'.$value.'"><input type="file" id="'.$id.'" class="custom-file-input" name="'.$name.'" value=""><label class="custom-file-label" for="customFile">Choose file</label><div class="hint-block">'.$hint.'</div></div></div>';
						}
					}		
					echo'</div>';
					echo $addsubblock;
					echo'</div>';
					echo'</div>';
				}
			}
		}
		
		foreach($field['blocks'] as $b=>$block){
			echo'<div id="'.$f.'_'.$b.'">';
			echo'<div id="'.$f.'_'.$b.'_000" class="newblock">';
			echo'<div class="panel">';
			echo'<input type="hidden" name="'.$f.'[000][type]" value="'.$b.'">';
			echo'<input type="hidden" class="hidden_input" name="'.$f.'[000][hidden]" value="0">';            
            echo'<div class="panel-header">';
			echo'<h3>'.$block['title'].'</h3>';
			echo'<div class="actions">';
			echo'<a href="#" class="sort_block_mobile btn btn-round btn-light" data-toggle="modal" data-target="#'.$f.'modal-sort-mobile"><i class="fa fa-mobile"></i></a>';
			echo'<a href="#" class="sort_block btn btn-round btn-light" data-toggle="modal" data-target="#'.$f.'modal-sort"><i class="fa fa-desktop"></i></a>';
			echo'<a href="#" class="on_block btn btn-round btn-light style="display:none;"><i class="fa fa-eye-slash"></i></a>';
			echo'<a href="#" class="off_block btn btn-round btn-light"><i class="fa fa-eye"></i></a>';
			echo'<a href="#" class="del_block btn btn-round btn-light"><i class="fa fa-times"></i></a>';
			echo'</div>';
			echo'</div>';
			
			foreach($block['fields'] as $f2=>$field2){
				$id=$f.'_'.$b.'-'.$f2;
				$name=$f.'[000]['.$f2.']';
				
				if($field2['type']=="text"){
					echo'<div class="form-group"><label class="control-label" for="'.$id.'">'.$field2['title'].'</label><div class="input-group"><input type="text" id="'.$id.'" class="form-control size12" name="'.$name.'" value=""></div></div>';
				}
				if($field2['type']=="textarea"){
					echo'<div class="form-group"><label class="control-label" for="'.$id.'">'.$field2['title'].'</label><div class="input-group"><textarea id="'.$id.'" class="form-control size12" name="'.$name.'" value=""></textarea></div></div>';
				}
				if($field2['type']=="select"){
					$class="size12";
					if(isset($field2['size'])) $class="size".$field2['size'];
					$value="";
					
					echo'
						<div class="form-group">
							<label for="'.$id.'">'.$field2['title'].'</label>
							<select id="'.$id.'" class="custom-select '.$class.'" name="'.$name.'">
					';
					if(sizeof($field2['options'])>0){
						foreach($field2['options'] as $opt_id=>$opt_name){
							$selected=false;
							if($value==$opt_id) $selected=true;
							echo'<option value="'.$opt_id.'"'.(($selected)?' selected="selected"':'').'>'.$opt_name.'</option>';
						}
					}
					echo'
							</select>
						</div>
					';
				}
				if($field2['type']=="redactor"){
          echo'<div class="form-group"><label class="control-label" for="'.$id.'">'.$field2['title'].'</label><div class="input-group"><textarea id="'.$id.'" class="form-control size12 redactor" name="'.$name.'" value=""></textarea></div></div>';
        }
				if($field2['type']=="blocks"){
						$addsubblock='
						<div class="row addblock-openmodal" role="group">
							<div class="col-5"><hr/></div>
						    <div class="col dropup text-center">
							    <button type="button" class="btn btn-round btn-primary addsubblock" data-template="'.$f.'_'.$b.'_'.$f2.'" data-area="">
							    	<i class="fas fa-plus"></i>
							    </button>
							</div>
						    <div class="col-5"><hr/></div>
						</div>
						';
		
						echo'
							<div class="form-group">
								<label class="control-label" for="'.$id.'">'.$field2['title'].'</label>
								<div class="subblocks">
									<div class="subblock">
						';
						echo $addsubblock;
						echo'
									</div>
								</div>
							</div>
						';
				}
				if($field2['type']=="image"){
					$value="";
					$class="size6";
					if(isset($field2['size'])) $class="size".$field2['size'];
					$hint="";
					if(isset($field2['hint'])) $hint=$field2['hint'];
					
					echo'
						<div class="form-group">
							<label class="control-label" for="works-image">'.$field2['title'].'</label>
							<div class="custom-file '.$class.'">
								<input type="hidden" name="'.$name.'" value="'.$value.'">
								<input type="file" id="'.$id.'" class="custom-file-input" name="'.$name.'" value="">
								<label class="custom-file-label" for="customFile">Choose file</label>
								<div class="hint-block">'.$hint.'</div>
							</div>
						</div>
					';
				}
			}
			echo'</div>';
			echo $addblock;
			echo'</div>';
			echo'</div>';
		}
		echo'</div>';
	}
}
?>
	