<?php

declare(strict_types=1);

$config = [];

// Gii is a dev-only dependency; production images are built with `composer install --no-dev`.
if (class_exists(\yii\gii\Module::class)) {
    $config['bootstrap'] = ['gii'];
    $config['modules']['gii'] = \yii\gii\Module::class;
}

return $config;
