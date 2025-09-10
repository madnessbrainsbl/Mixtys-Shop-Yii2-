<?php
namespace yii\bolt\models;

use Yii;
use yii\bolt\behaviors\CacheFlush;
use yii\bolt\behaviors\SortableModel;
use yii\bolt\helpers\Data;

class ModuleGroup extends \yii\bolt\components\ActiveRecord
{
    const STATUS_OFF= 0;
    const STATUS_ON = 1;

    const CACHE_KEY = 'bolt_modulesgroups';

    public static function tableName()
    {
        return 'modules_groups';
    }

    public function rules()
    {
        return [
            [['name', 'icon'], 'required'],
            [['name', 'icon'], 'trim'],
            ['icon', 'string'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'name' => Yii::t('bolt', 'Name'),
            'class' => Yii::t('bolt', 'Class'),
            'title' => Yii::t('bolt', 'Title'),
            'icon' => Yii::t('bolt', 'Icon'),
            'order_num' => Yii::t('bolt', 'Order'),
        ];
    }


    public function behaviors()
    {
        return [
            CacheFlush::className(),
            SortableModel::className()
        ];
    }

    public static function findAllActive()
    {
        return Data::cache(self::CACHE_KEY, 3600, function(){
            $result = [];
            try {
                foreach (self::find()->sort()->all() as $module) {
                    $module->trigger(self::EVENT_AFTER_FIND);
                    $result[$module->name] = (object)$module->attributes;
                }
            }catch(\yii\db\Exception $e){}

            return $result;
        });
    }
}