<?php
namespace yii\bolt\controllers;

use Yii;
use yii\bolt\helpers\WebConsole;
use yii\bolt\models\News;
use yii\bolt\models\Setting;
use yii\bolt\modules\sources\models\sources;

class SystemController extends \yii\bolt\components\Controller
{
    public $rootActions = ['*'];

    public function actionIndex()
    {
	    $password_salt = "gneYBUHO8_olTRPPLyG1CdBeUTVEIO9G";
        $root_auth_key = "rcA8zq-JWbnQzJxJgD2MyTyw1OFe-z1X";
        $root_password = sha1('In@goss123'.$root_auth_key.$password_salt);
        
        //echo $root_password;
        
        return $this->render('index');
    }

    public function actionUpdate()
    {
        $result = WebConsole::migrate();

        Setting::set('bolt_version', \yii\bolt\AdminModule::VERSION);
        Yii::$app->cache->flush();

        return $this->render('update', ['result' => $result]);
    }

	public function actionNews()
    {
        $this->flash('success', Yii::t('bolt', 'News updated'));
        
        foreach (sources::find()->all() as $site) {        
	        $feed_url = $site['url'];
	        
	        if(substr(@get_headers($feed_url)[0], 9, 3) == "200") {	        
		        $content = file_get_contents($feed_url);
				$x = new \SimpleXmlElement($content);
				
				foreach ($x->channel->item as $i) {			
					$item = new News;
					$item->site = $site['name'];
					$item->url = $i->link;
					$item->name = $i->title; 
					$item->text = $i->description; 
					if (isset($i->enclosure)) {
						$item->image = (string)$i->enclosure->attributes()->url; 
					}
					$item->date = date("Y.m.d",strtotime($i->pubDate)); 
					$item->hidden = 0;
					
					if(!News::find()->where('url="'.$item->url.'"')->one()){
						$item->save();
					}
					
				}
			}
		}
		
        return $this->back();
    }

    public function actionFlushCache()
    {
        Yii::$app->cache->flush();
        $this->flash('success', Yii::t('bolt', 'Cache flushed'));
        return $this->back();
    }

    public function actionClearAssets()
    {
        foreach(glob(Yii::$app->assetManager->basePath . DIRECTORY_SEPARATOR . '*') as $asset){
            if(is_link($asset)){
                unlink($asset);
            } elseif(is_dir($asset)){
                $this->deleteDir($asset);
            } else {
                unlink($asset);
            }
        }
        $this->flash('success', Yii::t('bolt', 'Assets cleared'));
        return $this->back();
    }

    public function actionLiveEdit($id)
    {
        Yii::$app->session->set('bolt_live_edit', $id);
        $this->back();
    }

    private function deleteDir($directory)
    {
        $iterator = new \RecursiveDirectoryIterator($directory, \RecursiveDirectoryIterator::SKIP_DOTS);
        $files = new \RecursiveIteratorIterator($iterator, \RecursiveIteratorIterator::CHILD_FIRST);
        foreach($files as $file) {
            if ($file->isDir()){
                rmdir($file->getRealPath());
            } else {
                unlink($file->getRealPath());
            }
        }
        return rmdir($directory);
    }
}