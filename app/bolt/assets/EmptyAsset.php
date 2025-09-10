<?php

namespace yii\bolt\assets;

class EmptyAsset extends \yii\web\AssetBundle
{
    public $sourcePath = '@bolt/media';
    public $css = [
        'css/admin.min.css',
    ];
}
