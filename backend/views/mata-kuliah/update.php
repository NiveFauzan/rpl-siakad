<?php

/** @var yii\web\View $this */
/** @var common\models\MataKuliah $model */

$this->title = 'Ubah Mata Kuliah: ' . $model->nama;
$this->params['breadcrumbs'][] = ['label' => 'Mata Kuliah', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

echo $this->render('_form', ['model' => $model]);
