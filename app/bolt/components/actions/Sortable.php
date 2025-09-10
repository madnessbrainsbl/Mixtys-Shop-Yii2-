<?php
namespace yii\bolt\components\actions;

use Yii;
use yii\base\Action;


class Sortable extends Action
{
    public $modelClass;

    public $sortField = 'order_num';

    /**
     * @return mixed
     * @throws \yii\db\Exception
     */
    public function run() {
	    	$isAjax=Yii::$app->request->isAjax;
	    	$post_order=Yii::$app->request->post('order');
	    	$post_table=Yii::$app->request->post('table');
	    	
        if (!$isAjax || empty($post)) {
            return $this->controller->sendJSONResponse(['error' => true]);
        }

        $class = $this->modelClass;
        if (!$class && empty($post_table)) {
            return $this->controller->sendJSONResponse(['error' => true]);
        }

        $table = !empty($post_table) ? Yii::$app->request->post('table')
            : $class::tableName();
        $order = Yii::$app->request->post('order');
        if ($order) {
            $i = 1;
            foreach ($order as $id) {
                Yii::$app->db->createCommand()
                    ->update($table, [$this->sortField => $i], ['id' => $id])
                    ->execute();
                $i++;
            }
            return $this->controller->sendJSONResponse(['error' => false]);
        }
        return $this->controller->sendJSONResponse(['error' => true]);
    }
}