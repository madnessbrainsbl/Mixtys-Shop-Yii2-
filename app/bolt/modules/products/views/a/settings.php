<?php

use yii\bolt\helpers\Image;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$asset = \yii\bolt\assets\RedactorAsset::register($this);

$module = $this->context->module->id;
$this->title = Yii::t('bolt/'.$module, $this->context->module->module->activeModules[$module]->title);

//Yii::$app->formatter->locale = 'ru-RU';
?>

<div class="section" style="position: relative">
<?php if(isset($config['langs']) && sizeof($config['langs'])>0):?>
	<div class="row" style="margin-bottom: 30px">
		<div class="col text-right">
			<select name="lang" class="custom-select" style="max-width:200px;margin-left: auto;">
			<?foreach($config['langs'] as $url=>$name):?>
				<option value="/admin/<?=$url?>"<?=($url==$module)?' selected':''?>><?=$name?></option>
			<?php endforeach; ?>
			</select>
		</div>
	</div>
<?php endif;?>
	
	<?php 
		$form = ActiveForm::begin([
    	'options' => ['class' => 'model-form', 'enctype' => 'multipart/form-data']
		]);
	?>
	
	<?foreach($config['blocks'] as $b):?>
	<div class="panel">
		<h2><?=$b['title']?></h2>
<?php
foreach($b['fields'] as $f=>$field){
	if(isset($field['grid']) && $field['grid']){
		$field['size']=12;
		
		if(!$grid_start){
			echo'<div class="row">';
		}
		echo'<div class="col-sm">';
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
		

		$id=$f;
		$value="";
		$name=$f;
		if(isset($data[$f])) $value=$data[$f];
		
		echo'
			<div class="form-group">
				<label class="control-label" for="'.$id.'">'.$field['title'].'</label>
				<div class="input-group">
					<input type="text" id="'.$id.'" class="form-control size12" name="'.$name.'" value="'.$value.'" />
				</div>
			</div>
		';
	}
	if($field['type']=="textarea"){
		$class="size12";
		if(isset($field['size'])) $class="size".$field['size'];
		$hint="";
		if(isset($field['hint'])) $hint=$field['hint'];
		
		$id=$f;
		$value="";
		$name=$f;
		if(isset($data[$f])) $value=$data[$f];
		
		echo'
			<div class="form-group">
				<label class="control-label" for="'.$id.'">'.$field['title'].'</label>
				<div class="input-group">
					<textarea id="'.$id.'" class="form-control size12" name="'.$name.'">'.$value.'</textarea>
				</div>
			</div>
		';
	}
	if($field['type']=="redactor"){
		$class="size12";
		if(isset($field['size'])) $class="size".$field['size'];
		$hint="";
		if(isset($field['hint'])) $hint=$field['hint'];
		
		$id=$f;
		$value="";
		$name=$f;
		if(isset($data[$f])) $value=$data[$f];
		
		echo'
			<div class="form-group">
				<label class="control-label" for="'.$id.'">'.$field['title'].'</label>
				<div class="input-group">
					<textarea id="'.$id.'" class="form-control size12 redactor" name="'.$name.'">'.$value.'</textarea>
				</div>
			</div>
		';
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
		
		$id=$f;
		$value="";
		$name=$f;
		if(isset($data[$f])) $value=$data[$f];
		
		echo'
			<div class="form-group">
				<label class="control-label" for="'.$id.'">'.$field['title'].'</label>
				<div class="input-group custom-file">
					<input type="file" id="'.$id.'" class="form-control size12 custom-file-input" name="'.$name.'" value="'.$value.'" />
					<label class="custom-file-label" for="'.$id.'">Выбрать файл</label>
				</div>
			</div>
		';
		
		if($value!=''){
	   	echo '
	      <div class="form-group '.$class.'">
	       	<img src='.Image::thumb($value, 600).' />
	      </div>
		    <div class="form-group">
	        <div class="custom-control custom-checkbox">
            <input class="custom-control-input" name="'.$f.'_delete" type="checkbox" id="image_'.$f.'" value="1" />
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
		
		$id=$f;
		$value="";
		$name=$f;
		if(isset($data[$f])) $value=$data[$f];
		
		echo'
			<div class="form-group">
				<label class="control-label" for="'.$id.'_">'.$field['title'].'</label>
				<div class="input-group custom-file">
					<input type="file" id="'.$id.'" class="form-control size12 custom-file-input" name="'.$name.'" value="'.$value.'" />
					<label class="custom-file-label" for="'.$id.'">Выбрать файл</label>
				</div>
			</div>
		';
		
		if($value!=''){
	        echo '
	        <div class="form-group">
	        	<a href="'.$value.'" target="_blank">'.$value.'</a>
	        </div>
		    <div class="form-group">
		        <div class="custom-control custom-checkbox">
	                <input class="custom-control-input" name="'.$f.'_delete" type="checkbox" id="image_'.$f.'" value="1" />
	                <label class="custom-control-label" for="image_'.$f.'">Удалить файл</label>
	            </div>
            </div>';
	    }
	}

	if($field['type']=="date"){
		echo $form->field($model, $f)->textInput(['data-toggle'=>'datepicker']);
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
	<?endforeach;?>
	<div class="btn-group">
	<?= Html::submitButton(Yii::t('bolt','Save'), ['class' => 'btn btn-primary']) ?>
	</div>
	<?php
		ActiveForm::end();
	?>
</div>