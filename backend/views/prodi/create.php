<?php

/** @var yii\web\View $this */
/** @var common\models\Prodi $model */

$this->title = 'Tambah Program Studi';
$this->params['breadcrumbs'][] = ['label' => 'Program Studi', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

echo $this->render('_form', ['model' => $model]);
