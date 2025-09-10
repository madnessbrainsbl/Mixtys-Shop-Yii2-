<?php
namespace yii\bolt\behaviors;

use Yii;

/**
 * Status behavior. Adds statuses to models
 * @package yii\bolt\behaviors
 */
class StatusController extends \yii\base\Behavior
{
    public $model;

    public function changeHidden($id, $hidden)
    {
        $modelClass = $this->model;

        if(($model = $modelClass::findOne($id))){
            $model->hidden = $hidden;
            $model->update();
        }
        else{
            $this->error = Yii::t('bolt', 'Not found');
        }

        return $this->owner->formatResponse(Yii::t('bolt', 'Status successfully changed'));
    }
}