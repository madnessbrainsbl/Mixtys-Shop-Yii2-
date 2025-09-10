<?php
namespace yii\bolt\models;

use yii\web\UploadedFile;

class UploadImage extends \yii\bolt\components\ActiveRecord
{
    /**
     * @var UploadedFile
     */
    public $imageFile;
    
    public static function tableName()
	{
		return 'products_images';
	}

    public function rules()
    {
        return [
	        [['image'], 'file', 'extensions' => 'png, jpg'],
        ];
    }
}
?>