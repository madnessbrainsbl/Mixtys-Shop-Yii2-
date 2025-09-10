<?php

namespace yii\bolt\assets;

class AdminAsset extends \yii\web\AssetBundle
{
    public $sourcePath = '@bolt/media';
    public $depends = ['yii\web\JqueryAsset'];
    public $css = [
        'css/jquery-ui.min.css',
        'css/fontawesome-all.min.css',
        'css/library.css',
    ];
    public $js = [
        'js/jquery-ui.min.js',
        'js/bootstrap.bundle.min.js',
/*
        'js/library.js',
        'js/admin.js',
*/
    ];
    public $jsOptions = [
        'position' => \yii\web\View::POS_HEAD,
    ];
}
