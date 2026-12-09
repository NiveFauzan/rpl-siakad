<?php

/** @var yii\web\View $this */
/** @var common\models\Mahasiswa $model */

$this->title = 'Ubah Mahasiswa: ' . $model->nama;
$this->params['breadcrumbs'][] = ['label' => 'Mahasiswa', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

echo $this->render('_form', ['model' => $model]);
