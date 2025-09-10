<?php
namespace yii\bolt;

use Yii;
use yii\base\Application;
use yii\base\BootstrapInterface;
use yii\bolt\assets\LiveAsset;
use yii\bolt\models\Module;
use yii\bolt\models\ModuleGroup;
use yii\web\View;

class AdminModule extends \yii\base\Module implements BootstrapInterface
{
    const VERSION = 0.9;

    public $settings;
    public $activeModules;
    public $activeModulesGroups;

    private $_installed;

    public function init()
    {
        parent::init();

        if(Yii::$app->cache === null){
            throw new \yii\web\ServerErrorHttpException('Please configure Cache component.');
        }

        $this->activeModules = Module::findAllActive();
        $this->activeModulesGroups = ModuleGroup::findAllActive();

        $modules = [];
        foreach($this->activeModules as $name => $module){
            $modules[$name]['class'] = $module->class;
            if(is_array($module->settings)){
                $modules[$name]['settings'] = $module->settings;
            }
        }
        $this->setModules($modules);

		if(!\Yii::$app->user->isGuest && strpos(\Yii::$app->request->pathInfo, 'admin') !== false) {
			$user = \Yii::$app->user->identity;

			if ($user->username != "root") {
				echo 'Access Denied';
				header('Location: /');
				exit();
			}
		}

        define('IS_ROOT',  !Yii::$app->user->isGuest && Yii::$app->user->identity->isRoot());
        define('LIVE_EDIT', !Yii::$app->user->isGuest && Yii::$app->session->get('bolt_live_edit'));
        
    }
	
    public function bootstrap($app)
    {
        Yii::setAlias('bolt', __DIR__);
        Yii::setAlias('@yii/bolt', __DIR__);

        if(!$app->user->isGuest && strpos($app->request->pathInfo, 'admin') === false) {
            $app->on(Application::EVENT_BEFORE_REQUEST, function () use ($app) {
                $app->getView()->on(View::EVENT_BEGIN_BODY, [$this, 'renderToolbar']);
            });
        }
    }

    public function renderToolbar()
    {
        $view = Yii::$app->getView();
        echo $view->render('@bolt/views/layouts/frontend-toolbar.php');
    }

    public function getInstalled()
    {
        if($this->_installed === null) {
            try {
                $this->_installed = Yii::$app->db->createCommand("SHOW TABLES LIKE 'bolt_%'")->query()->count() > 0 ? true : false;
            } catch (\Exception $e) {
                $this->_installed = false;
            }
        }
        return $this->_installed;
    }
}