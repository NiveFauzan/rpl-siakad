<?php

declare(strict_types=1);

namespace frontend\assets;

use hail812\adminlte3\assets\AdminLteAsset;
use hail812\adminlte3\assets\FontAwesomeAsset;
use yii\web\AssetBundle;

/**
 * Desain SIAKAD.
 *
 * Memuat AdminLTE (Bootstrap 4 + plugin) kemudian stylesheet desain SIAKAD
 * sebagai lapisan terakhir agar seluruh override tampil konsisten.
 */
class DesignAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'css/site.css',
    ];
    public $depends = [
        AdminLteAsset::class,
        FontAwesomeAsset::class,
    ];
}
