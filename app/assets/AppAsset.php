<?php

namespace app\assets;

class AppAsset extends \yii\web\AssetBundle
{
    public $sourcePath = '@app/media';
    public $css = [
	    
    	'css/drift-basic.min.css',
    	'css/photoswipe.css',
    	'css/font-icon.min.css',
    	'css/bootstrap.min.css',
    	'css/reset.css',
    	'css/defined.css',
    	'css/base.css',
    	'css/style.css',
    	'css/home-default.css',
    	'css/single-masonry-theme.css',
    	'css/single-product.css',
    	'css/home-fashion-vertical.css',
    	
/*
// 	    'css/pre_theme.css',
		'css/font-icon.min.css',
		'css/line-awesome.css',
		'css/colors.css',
		'css/custom.css',
		'css/style.css',
		'css/theme.css',
		'css/mixtys.css',
*/
       
       'https://fonts.googleapis.com/css?family=Roboto:400,500,700&subset=latin-ext',
       'https://fonts.googleapis.com/css?family=Montserrat:300,300i,400,400i,500,500i,600,600i,700,700i,800,800i&display=swap',
       'https://fonts.googleapis.com/css?family=Roboto&display=swap&subset=cyrillic',
       'https://fonts.googleapis.com/css?family=Roboto&display=swap&subset=cyrillic,cyrillic-ext,latin-ext',
    ];
    public $cssOptions = ['rel'=>"stylesheet preload",'as'=>'style'];
    public $js = [
       'js/jquery-3.5.1.min.js',
       'js/jarallax.min.js',
       'js/packery.pkgd.min.js',
       'js/jquery.hoverIntent.min.js',
       'js/magnific-popup.min.js',
       'js/flickity.pkgd.min.js',
       'js/lazysizes.min.js',
       'js/js-cookie.min.js',
       'js/jquery.countdown.min.js',
       'js/photoswipe.min.js',
       'js/photoswipe-ui-default.min.js',
       'js/drift.min.js',
       'js/isotope.pkgd.min.js',
       'js/resize-sensor.min.js',
       'js/theia-sticky-sidebar.min.js',
       'js/interface.js',
    ];
    public $jsOptions = ['position' => \yii\web\View::POS_END];
}
