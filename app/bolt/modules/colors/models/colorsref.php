<?php
namespace yii\bolt\modules\colors\models;

class colorsref extends \yii\bolt\components\ActiveRecord
{
  const STATUS_OFF = 1;
  const STATUS_ON = 0;

  const CACHE_KEY = 'bolt_colors_ref';

  public static function tableName()
  {
      return 'colors_ref';
  }
}